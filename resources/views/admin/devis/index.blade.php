@extends('layouts.admin')
@section('title','Devis')
@section('page_title','Demandes de devis')
@section('content')

<div class="page-header">
    <h1>Demandes de devis</h1>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Client</th>
                <th>Service</th>
                <th>Statut</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($devis as $d)
                <tr>
                    <td>
                        <div style="font-weight:600;">{{ $d->nom }}</div>
                        <div style="font-size:.8rem; color:var(--texte-doux);">
                            {{ $d->email }}
                        </div>
                    </td>
                    <td style="font-size:.85rem; color:var(--texte-doux);">
                        {{ $d->service_souhaite }}
                    </td>
                    <td>
                        <span class="badge-statut badge-{{ $d->statut }}">
                            {{ \App\Models\Devis::statutLabels()[$d->statut] }}
                        </span>
                    </td>
                    <td style="font-size:.8rem; color:var(--texte-doux); white-space:nowrap;">
                        {{ $d->created_at->format('d/m/Y') }}
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.devis.show', $d) }}"
                               class="btn-icon view">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST"
                                  action="{{ route('admin.devis.destroy', $d) }}"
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
                    <td colspan="5" class="text-center py-4"
                        style="color:var(--texte-doux);">
                        Aucune demande.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $devis->links() }}</div>
</div>
@endsection