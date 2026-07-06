@extends('layouts.admin')
@section('title', 'Réalisations')
@section('page_title', 'Réalisations')

@section('content')
<div class="page-header">
    <div>
        <h1>Réalisations</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a> / Réalisations
        </div>
    </div>
    <a href="{{ route('admin.realisations.create') }}" class="btn-admin-rouge">
        <i class="bi bi-plus-lg"></i> Nouvelle réalisation
    </a>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Projet</th>
                <th>Catégorie</th>
                <th>URL client</th>
                <th>Ordre</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($realisations as $r)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-3">
                            <img src="{{ $r->image_url }}"
                                 alt="{{ $r->titre }}"
                                 style="width:50px; height:38px; object-fit:cover;
                                        border-radius:6px; border:1px solid var(--border);
                                        background:var(--bg-card);"
                                 onerror="this.onerror=null; this.src='{{ asset(\App\Models\Realisation::IMAGE_PLACEHOLDER) }}';">
                            <span style="font-weight:600;">{{ $r->titre }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge-statut badge-nouveau">{{ $r->categorie }}</span>
                    </td>
                    <td style="font-size:.82rem; color:var(--texte-doux);">
                        {{ $r->url_client ?? '—' }}
                    </td>
                    <td style="color:var(--texte-doux);">{{ $r->ordre }}</td>
                    <td>
                        <span class="badge-statut {{ $r->is_active
                            ? 'badge-actif' : 'badge-inactif' }}">
                            {{ $r->is_active ? 'Actif' : 'Inactif' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.realisations.edit', $r) }}"
                               class="btn-icon edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST"
                                  action="{{ route('admin.realisations.destroy', $r) }}"
                                  onsubmit="return confirm('Supprimer ?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-icon danger">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-4"
                        style="color:var(--texte-doux);">
                        Aucune réalisation.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection