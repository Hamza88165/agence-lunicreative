@extends('layouts.admin')
@section('title',"Nouvelle offre")
@section('page_title',"Nouvelle offre d'emploi")
@section('content')
<div class="page-header">
    <div>
        <h1>Nouvelle offre</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.offres.index') }}">Offres</a> / Nouvelle
        </div>
    </div>
</div>
<form method="POST" action="{{ route('admin.offres.store') }}">
    @csrf
    @include('admin.offres._form')
</form>
@endsection