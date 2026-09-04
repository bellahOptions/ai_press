<?php

namespace App\Console\Commands;

use App\Models\StaffProfile;
use App\Models\User;
use App\Support\Activity;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Hash;

class ImportPrintbukaStaff extends Command
{
    protected $signature = 'staff:import-from-printbuka
        {--dry-run : Fetch and map records but write nothing to the database}
        {--on-duplicate=skip : What to do when the email already exists in Alet — skip or update}';

    protected $description = 'Import staff accounts from Printbuka (via its scoped staff-export API) into Alet, including working logins.';

    public function handle(): int
    {
        $apiUrl = config('printbuka_import.api_url');
        $token  = config('printbuka_import.api_token');

        if (! $apiUrl || ! $token) {
            $this->error('PRINTBUKA_API_URL and PRINTBUKA_API_TOKEN must be set in .env.');
            return self::FAILURE;
        }

        $dryRun = (bool) $this->option('dry-run');
        $onDuplicate = $this->option('on-duplicate');

        if (! in_array($onDuplicate, ['skip', 'update'], true)) {
            $this->error('--on-duplicate must be "skip" or "update".');
            return self::FAILURE;
        }

        $records = $this->fetchAll($apiUrl, $token);

        if ($records === null) {
            return self::FAILURE;
        }

        $this->info(($dryRun ? '[DRY RUN] ' : '') . 'Fetched ' . count($records) . ' record(s) from Printbuka.');

        $roleMap = config('printbuka_import.role_map');
        $confident = config('printbuka_import.confident_roles');

        $summary = ['created' => 0, 'updated' => 0, 'skipped' => 0, 'flagged' => 0];
        $rows = [];

        foreach ($records as $record) {
            if (($record['role'] ?? null) === 'customer') {
                continue; // defense in depth — the API already excludes these
            }

            $existing = User::where('email', $record['email'])->first();
            $isDuplicate = (bool) $existing;

            if ($isDuplicate && $onDuplicate === 'skip') {
                $summary['skipped']++;
                $rows[] = [$record['email'], $record['role'], 'skipped (already exists)', ''];
                if (! $dryRun) {
                    Activity::log($existing, 'staff_import_skipped_duplicate', 'Printbuka import skipped — email already exists in Alet');
                }
                continue;
            }

            $printbukaRole = $record['role'] ?? null;
            $mappedRole = array_key_exists($printbukaRole, $roleMap) ? $roleMap[$printbukaRole] : null;
            $flagged = ! in_array($printbukaRole, $confident, true);

            $action = $isDuplicate ? 'updated' : 'created';
            $rows[] = [$record['email'], $printbukaRole, $action . ($mappedRole ? " → {$mappedRole}" : ' → (no role)'), $flagged ? 'FLAGGED' : ''];

            if ($dryRun) {
                $summary[$action]++;
                if ($flagged) {
                    $summary['flagged']++;
                }
                continue;
            }

            $status = match (true) {
                ($record['employment_status'] ?? null) === 'suspended' => 'suspended',
                ($record['employment_status'] ?? null) === 'terminated' => 'inactive',
                ! ($record['is_active'] ?? true) => 'inactive',
                $printbukaRole === 'staff_pending' => 'inactive',
                default => 'active',
            };

            $user = $existing ?: new User();
            $user->firstName = $record['first_name'] ?? '';
            $user->lastName  = $record['last_name'] ?? '';
            $user->email     = $record['email'];
            $user->phone     = $record['phone'] ?? null;
            $user->status    = $status;
            if (! $existing) {
                $user->email_verified_at = now(); // already verified on Printbuka; avoids blocking /ops access behind email verification
            }

            if (! empty($record['password'])) {
                // Already a bcrypt hash from Printbuka — assign directly.
                // Laravel's 'hashed' cast is hash-aware (Hash::isHashed()) and
                // will not re-hash an already-valid bcrypt string.
                $user->password = $record['password'];
            } elseif (! $existing) {
                // Should not happen (Printbuka always has a password), but
                // never leave a new user without a usable password.
                $user->password = Hash::make(str()->random(32));
            }

            $user->save();

            StaffProfile::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'department'  => $record['department'] ?? null,
                    'employee_id' => 'PB-' . $record['id'],
                    'hire_date'   => $record['date_of_employment'] ?? null,
                    'notes'       => $record['designation'] ?? null,
                ]
            );

            if ($mappedRole) {
                $user->syncRoles([$mappedRole]);
            } else {
                $user->syncRoles([]);
            }

            Activity::log(
                $user,
                $flagged ? 'staff_import_needs_role' : 'staff_imported',
                ($isDuplicate ? 'Updated' : 'Imported') . " from Printbuka (role: {$printbukaRole}" . ($mappedRole ? ", mapped to {$mappedRole}" : ', no role mapped') . ')',
                ['printbuka_id' => $record['id'], 'printbuka_role' => $printbukaRole, 'mapped_role' => $mappedRole]
            );

            $summary[$action]++;
            if ($flagged) {
                $summary['flagged']++;
            }
        }

        $this->newLine();
        $this->table(['Email', 'Printbuka Role', 'Action', 'Flag'], $rows);
        $this->newLine();
        $this->info("Created: {$summary['created']}  Updated: {$summary['updated']}  Skipped: {$summary['skipped']}  Flagged for manual role review: {$summary['flagged']}");

        if ($dryRun) {
            $this->warn('Dry run — no database changes were made.');
        }

        return self::SUCCESS;
    }

    /** @return array<int, array>|null */
    private function fetchAll(string $apiUrl, string $token): ?array
    {
        $all = [];
        $page = 1;

        do {
            $response = Http::withToken($token)
                ->acceptJson()
                ->get(rtrim($apiUrl, '/') . '/api/admin/staff-export', ['page' => $page, 'per_page' => 100]);

            if ($response->failed()) {
                $this->error('Printbuka API request failed: HTTP ' . $response->status() . ' — ' . $response->body());
                return null;
            }

            $body = $response->json();
            $all = array_merge($all, $body['data'] ?? []);
            $lastPage = $body['meta']['last_page'] ?? 1;
            $page++;
        } while ($page <= $lastPage);

        return $all;
    }
}
