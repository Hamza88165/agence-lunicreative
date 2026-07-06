@extends('layouts.admin')
@section('title',"Offres d'emploi")
@section('page_title',"Offres d'emploi")
@section('content')

<div class="page-header">
    <div>
        <h1>Offres d'emploi</h1>
    </div>
    <a href="{{ route('admin.offres.create') }}" class="btn-admin-rouge">
        <i class="bi bi-plus-lg"></i> Nouvelle offre
    </a>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Titre</th>
                <th>Type</th>
                <th>Date limite</th>
                <th>Candidatures</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($offres as $offre)
                <tr>
                    <td style="font-weight:600;">{{ $offre->titre }}</td>
                    <td>
                        <span class="badge-statut badge-nouveau">
                            {{ \App\Models\OffreEmploi::typeLabels()[$offre->type] }}
                        </span>
                    </td>
                    <td style="font-size:.85rem; color:var(--texte-doux);">
                        {{ $offre->date_limite
                            ? $offre->date_limite->format('d/m/Y') : '—' }}
                    </td>
                    <td>
                        <a href="{{ route('admin.candidatures.index',
                                   ['offre_id'=>$offre->id]) }}"
                           style="color:var(--rouge); font-weight:600;">
                            {{ $offre->candidatures()->count() }}
                        </a>
                    </td>
                    <td>
                        <span class="badge-statut {{ $offre->is_active
                            ? 'badge-actif' : 'badge-inactif' }}">
                            {{ $offre->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.offres.edit', $offre) }}"
                               class="btn-icon edit">
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form method="POST"
                                  action="{{ route('admin.offres.destroy', $offre) }}"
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
                        Aucune offre.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection