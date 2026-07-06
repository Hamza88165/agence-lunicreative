@extends('layouts.admin')
@section('title', 'Nouvelle réalisation')
@section('page_title', 'Nouvelle réalisation')
@section('content')
<div class="page-header">
    <div>
        <h1>Nouvelle réalisation</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> /
            <a href="{{ route('admin.realisations.index') }}">Réalisations</a> / Nouvelle
        </div>
    </div>
</div>
<form method="POST" action="{{ route('admin.realisations.store') }}"
      enctype="multipart/form-data">
    @csrf
    @include('admin.realisations._form')
</form>
@endsection