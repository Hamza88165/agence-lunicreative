@extends('layouts.admin')
@section('title', 'Modifier — '.$service->nom)
@section('page_title', 'Modifier le service')

@section('content')
<div class="page-header">
    <div>
        <h1>{{ $service->nom }}</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
            <a href="{{ route('admin.services.index') }}">Services</a> /
            Modifier
        </div>
    </div>
</div>

<form method="POST"
      action="{{ route('admin.services.update', $service) }}"
      enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.services._form')
</form>
@endsection