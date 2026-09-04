@extends('layouts.ops')
@section('page-title', 'Edit Staff')
@section('content')
    <livewire:ops.staff-form :user-id="$userId" />
@endsection
