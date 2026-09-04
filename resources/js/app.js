import './bootstrap';

import Alpine from 'alpinejs';

// On pages that also load Livewire (@livewireScripts), Livewire's script runs
// synchronously (no defer/module) near the end of <body> — before this deferred
// module script executes — and it creates + starts its own bundled Alpine,
// assigning it to window.Alpine. Overwriting window.Alpine here afterwards would
// leave Livewire bound to a different (orphaned) instance than the one every
// later DOM morph re-hydrates against, silently breaking wire:model/wire:click
// on any content rendered after the initial page load. So only claim/start our
// own Alpine when nothing has already done so.
if (!window.Alpine) {
    window.Alpine = Alpine;
    Alpine.start();
}

if (typeof $ !== 'undefined') {
    $(document).ready(function(){
        $('.mobileLinks').hide();
        $('#mobileMenuToggle').click(function(){
            $('.mobileLinks').toggle(500);
            }
        )
    })
}