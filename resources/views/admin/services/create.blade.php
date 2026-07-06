@extends('layouts.admin')
@section('title', 'Nouveau service')
@section('page_title', 'Nouveau service')

@section('content')
<div class="page-header">
    <div>
        <h1>Nouveau service</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
            <a href="{{ route('admin.services.index') }}">Services</a> /
            Nouveau
        </div>
    </div>
</div>

<form method="POST" action="{{ route('admin.services.store') }}"
      enctype="multipart/form-data">
    @csrf
    @include('admin.services._form')
</form>
@endsection