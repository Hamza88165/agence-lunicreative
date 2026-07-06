@extends('layouts.admin')
@section('title', 'Services')
@section('page_title', 'Services')

@section('content')
<div class="page-header">
    <div>
        <h1>Services</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> / Services
        </div>
    </div>
    <a href="{{ route('admin.services.create') }}" class="btn-admin-rouge">
        <i class="bi bi-plus-lg"></i> Nouveau service
    </a>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th style="width:50px;">Ordre</th>
                <th>Service</th>
                <th>Slug</th>
                <th>Statut</th>
                <th style="width:120px;">Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($services as $service)
                <tr>
                    <td style="color:var(--texte-doux);">{{ $service->ordre }}</td>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            @if($service->image)
                                <img src="{{ asset('storage/'.$service->image) }}"
                                     style="width:42px; height:42px;
                                            object-fit:cover; border-radius:8px;
                                            border:1px solid var(--border);">
                            @endif
                            <div>
                                <div style="font-weight:600;">{{ $service->nom }}</div>
                                <div style="font-size:.78rem; color:var(--texte-doux);">
                                    {{ Str::limit($service->description_courte, 55) }}
                                </div>
                            </div>
                        </div>
                    </td>
                    <td style="color:var(--texte-doux); font-size:.82rem;">
                        {{ $service->slug }}
                    </td>
                    <td>
                        <span class="badge-statut {{ $service->is_active
                            ? 'badge-actif' : 'badge-inactif' }}">
                            {{ $service->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.services.edit', $service) }}"
                               class="btn-icon edit" title="Modifier">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST"
                                  action="{{ route('admin.services.destroy', $service) }}"
                                  onsubmit="return confirm('Supprimer ce service ?')">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="btn-icon danger" title="Supprimer">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-4"
                        style="color:var(--texte-doux);">
                        Aucun service.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection