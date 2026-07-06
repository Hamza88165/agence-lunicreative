@extends('layouts.admin')
@section('title', 'Clients')
@section('page_title', 'Clients')
@section('content')

<div class="page-header">
    <div>
        <h1>Clients</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> / Clients
        </div>
    </div>
    <a href="{{ route('admin.clients.create') }}" class="btn-admin-rouge">
        <i class="bi bi-plus-lg"></i> Nouveau client
    </a>
</div>

<div class="row g-3">
    @forelse($clients as $client)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="admin-card text-center position-relative">
                <img src="{{ asset('storage/'.$client->logo) }}"
                     alt="{{ $client->nom }}"
                     style="height:60px; object-fit:contain; margin-bottom:.75rem;">
                <div style="font-weight:600; font-size:.88rem;">
                    {{ $client->nom }}
                </div>
                @if($client->site_web)
                    <div style="font-size:.75rem; color:var(--texte-doux);">
                        {{ $client->site_web }}
                    </div>
                @endif
                <div class="d-flex justify-content-center gap-2 mt-3">
                    <a href="{{ route('admin.clients.edit', $client) }}"
                       class="btn-icon edit">
                        <i class="bi bi-pencil"></i>
                    </a>
                    <form method="POST"
                          action="{{ route('admin.clients.destroy', $client) }}"
                          onsubmit="return confirm('Supprimer ?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-icon danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="admin-card text-center py-4"
                 style="color:var(--texte-doux);">
                Aucun client.
            </div>
        </div>
    @endforelse
</div>
@endsection