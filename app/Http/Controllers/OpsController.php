<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

class OpsController extends Controller
{
    public function dashboard()       { return view('ops.dashboard'); }

    // CRM
    public function clients()         { return view('ops.clients.index'); }
    public function clientCreate()    { return view('ops.clients.create'); }
    public function clientEdit($id)   { return view('ops.clients.edit', ['clientId' => $id]); }
    public function leads()           { return view('ops.leads.index'); }

    // ORM
    public function quotations()      { return view('ops.quotations.index'); }
    public function quotationShow($id) { return view('ops.quotations.show', ['quotationId' => (int) $id]); }
    public function jobs()            { return view('ops.jobs.index'); }
    public function jobCreate()       { return view('ops.jobs.create'); }
    public function jobShow($id)      { return view('ops.jobs.show', ['jobId' => $id]); }
    public function production()      { return view('ops.production.index'); }

    // Dispatch
    public function dispatch()        { return view('ops.dispatch.index'); }
    public function dispatchCreate()  { return view('ops.dispatch.create'); }

    // ERM
    public function inventory()       { return view('ops.inventory.index'); }
    public function inventoryCreate() { return view('ops.inventory.create'); }
    public function inventoryEdit($id){ return view('ops.inventory.edit', ['materialId' => (int) $id]); }
    public function stockAdjust($id)  { return view('ops.inventory.adjust', ['materialId' => $id]); }
    public function suppliers()       { return view('ops.suppliers.index'); }
    public function supplierCreate()  { return view('ops.suppliers.create'); }
    public function supplierEdit($id) { return view('ops.suppliers.edit', ['supplierId' => (int) $id]); }
    public function purchaseOrders()  { return view('ops.purchase-orders.index'); }

    // Finance
    public function invoices()        { return view('ops.invoices.index'); }
    public function invoiceCreate()   { return view('ops.invoices.create'); }
    public function invoiceShow($id)  { return view('ops.invoices.show', ['invoiceId' => $id]); }
    public function invoicePdf($id)
    {
        $invoice = Invoice::with(['client', 'items', 'payments', 'jobOrder'])->findOrFail($id);
        $pdf = Pdf::loadView('pdf.invoice', compact('invoice'))->setPaper('a4');
        return $pdf->download('invoice-' . $invoice->invoice_number . '.pdf');
    }
    public function recordPayment($invoiceId) { return view('ops.invoices.payment', ['invoiceId' => $invoiceId]); }
    public function expenses()        { return view('ops.expenses.index'); }
    public function expenseCreate()   { return view('ops.expenses.create'); }
    public function expenseEdit($id)  { return view('ops.expenses.edit', ['expenseId' => (int) $id]); }
    public function payroll()         { return view('ops.payroll.index'); }
    public function payrollCreate()   { return view('ops.payroll.create'); }

    // Admin
    public function staff()           { return view('ops.staff.index'); }
    public function staffCreate()     { return view('ops.staff.create'); }
    public function staffEdit($id)    { return view('ops.staff.edit', ['userId' => (int) $id]); }
    public function reports()         { return view('ops.reports.index'); }

    // Workflow
    public function tasks()           { return view('ops.tasks.index'); }
    public function approvals()       { return view('ops.approvals.index'); }
    public function activity()        { return view('ops.activity.index'); }
}
