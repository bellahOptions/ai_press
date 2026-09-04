@extends('layouts.ops')
@section('page-title', 'Edit Material')
@section('content')
    <livewire:erm.material-form :material-id="$materialId" />
@endsection
