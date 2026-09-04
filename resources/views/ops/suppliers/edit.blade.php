@extends('layouts.ops')
@section('page-title', 'Edit Supplier')
@section('content')
    <livewire:erm.supplier-form :supplier-id="$supplierId" />
@endsection
