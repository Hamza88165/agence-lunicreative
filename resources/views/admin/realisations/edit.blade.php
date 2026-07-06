@extends('layouts.admin')
@section('title', 'Modifier réalisation')
@section('page_title', 'Modifier la réalisation')
@section('content')
<div class="page-header">
    <div>
        <h1>{{ $realisation->titre }}</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
            <a href="{{ route('admin.realisations.index') }}">Réalisations</a> / Modifier
        </div>
    </div>
</div>
<form method="POST"
      action="{{ route('admin.realisations.update', $realisation) }}"
      enctype="multipart/form-data">
    @csrf @method('PUT')
    @include('admin.realisations._form')
</form>
@endsection