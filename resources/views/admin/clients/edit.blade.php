@extends('layouts.admin')
@section('title','Modifier client')
@section('page_title','Modifier le client')
@section('content')
<div class="page-header">
    <div>
        <h1>{{ $client->nom }}</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
            <a href="{{ route('admin.clients.index') }}">Clients</a> / Modifier
        </div>
    </div>
</div>
<form method="POST" action="{{ route('admin.clients.update', $client) }}"
      enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.clients._form')
</form>
@endsection