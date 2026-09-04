@extends('layouts.ops')
@section('page-title', 'Edit Expense')
@section('content')
    <livewire:finance.expense-form :expense-id="$expenseId" />
@endsection
