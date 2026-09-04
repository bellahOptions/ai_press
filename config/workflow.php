<?php

use App\Models\Expense;
use App\Models\PurchaseOrder;
use App\Models\Quotation;

return [
    /*
    |--------------------------------------------------------------------
    | Approval chains
    |--------------------------------------------------------------------
    | Each entry is an ordered list of permission names. A record of that
    | model class must be approved by a user holding each permission, in
    | order, before it is considered fully approved.
    */
    'approval_chains' => [
        Quotation::class     => ['quotations.approve'],
        PurchaseOrder::class => ['purchase_orders.approve'],
        Expense::class       => ['expenses.approve'],
    ],
];
