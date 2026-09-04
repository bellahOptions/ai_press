@extends('layouts.ops')
@section('page-title', 'Quotation')
@section('content')
    <livewire:orm.quotation-detail :quotation-id="$quotationId" />
@endsection
