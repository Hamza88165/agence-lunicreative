@extends('layouts.admin')
@section('title','Modifier offre')
@section('page_title',"Modifier l'offre")
@section('content')
<div class="page-header">
    <div>
        <h1>{{ $offre->titre }}</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.offres.index') }}">Offres</a> / Modifier
        </div>
    </div>
</div>
<form method="POST" action="{{ route('admin.offres.update', $offre) }}">
    @csrf @method('PUT')
    @include('admin.offres._form')
</form>
@endsection