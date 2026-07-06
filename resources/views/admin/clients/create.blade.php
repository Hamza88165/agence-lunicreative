@extends('layouts.admin')
@section('title','Nouveau client')
@section('page_title','Nouveau client')
@section('content')
<div class="page-header">
    <div>
        <h1>Nouveau client</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
            <a href="{{ route('admin.clients.index') }}">Clients</a> / Nouveau
        </div>
    </div>
</div>
<form method="POST" action="{{ route('admin.clients.store') }}"
      enctype="multipart/form-data">
    @csrf
    @include('admin.clients._form')
</form>
@endsection