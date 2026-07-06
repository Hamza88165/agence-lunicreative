@extends('layouts.admin')
@section('title','Candidatures')
@section('page_title','Candidatures')
@section('content')

<div class="page-header">
    <h1>Candidatures</h1>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Candidat</th>
                <th>Objectif</th>
                <th>Offre ciblée</th>
                <th>Statut</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($candidatures as $c)
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $c->nom }}</div>
                        <div style="font-size:.8rem; color:var(--texte-doux);">
                            {{ $c->email }}
                        </div>
                    </td>
                    <td>
                        <span class="badge-statut badge-nouveau">
                            {{ $c->objectif === 'stage' ? 'Stage' : 'Emploi' }}
                        </span>
                    </td>
                    <td style="font-size:.85rem; color:var(--texte-doux);">
                        {{ $c->offre?->titre ?? 'Spontanée' }}
                    </td>
                    <td>
                        <span class="badge-statut badge-{{ $c->statut }}">
                            {{ \App\Models\Candidature::statutLabels()[$c->statut] }}
                        </span>
                    </td>
                    <td style="font-size:.8rem; color:var(--texte-doux); white-space:nowrap;">
                        {{ $c->created_at->format('d/m/Y') }}
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.candidatures.show', $c) }}"
                               class="btn-icon view">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST"
                                  action="{{ route('admin.candidatures.destroy', $c) }}"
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
                        Aucune candidature.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $candidatures->links() }}</div>
</div>
@endsection