@extends('layouts.admin')
@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')

{{-- Page header --}}
<div class="page-header">
    <div>
        <h1>Tableau de bord</h1>
        <div class="breadcrumb-admin">
            Bienvenue, {{ auth()->user()->name }} —
            {{ now()->locale('fr')->isoFormat('dddd D MMMM YYYY') }}
        </div>
    </div>
    <a href="{{ route('home') }}" target="_blank"
       class="btn-admin-ghost">
        <i class="bi bi-box-arrow-up-right"></i>
        Voir le site
    </a>
</div>

{{-- ── WIDGETS STATS ── --}}
<div class="row g-3 mb-4">

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon rouge">
                <i class="bi bi-envelope-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['messages_non_lus'] }}</div>
                <div class="stat-label">Messages non lus</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon bleu">
                <i class="bi bi-file-earmark-text-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['devis_nouveaux'] }}</div>
                <div class="stat-label">Nouveaux devis</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon vert">
                <i class="bi bi-person-lines-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['candidatures_recues'] }}</div>
                <div class="stat-label">Candidatures reçues</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon violet">
                <i class="bi bi-images"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['realisations'] }}</div>
                <div class="stat-label">Réalisations</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon orange">
                <i class="bi bi-grid-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['services'] }}</div>
                <div class="stat-label">Services actifs</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon bleu">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['clients'] }}</div>
                <div class="stat-label">Clients</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon vert">
                <i class="bi bi-briefcase-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['offres_actives'] }}</div>
                <div class="stat-label">Offres d'emploi</div>
            </div>
        </div>
    </div>

    <div class="col-6 col-lg-3">
        <div class="stat-card">
            <div class="stat-icon rouge">
                <i class="bi bi-envelope-open-fill"></i>
            </div>
            <div>
                <div class="stat-value">{{ $stats['messages_total'] }}</div>
                <div class="stat-label">Messages total</div>
            </div>
        </div>
    </div>

</div>

{{-- ── TABLEAUX RÉCENTS ── --}}
<div class="row g-3">

    {{-- Derniers messages --}}
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-envelope text-danger"></i>
                Derniers messages
                <a href="{{ route('admin.messages.index') }}"
                   class="ms-auto btn-admin-ghost"
                   style="font-size:.78rem; padding:.25rem .6rem;">
                    Voir tout
                </a>
            </div>

            @if($derniersMessages->isEmpty())
                <p class="text-center py-3"
                   style="color:var(--texte-doux); font-size:.88rem;">
                    Aucun message reçu.
                </p>
            @else
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Sujet</th>
                            <th>Date</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($derniersMessages as $msg)
                            <tr>
                                <td>
                                    @if(!$msg->is_read)
                                        <span class="badge-statut badge-nouveau me-1">
                                            Nouveau
                                        </span>
                                    @endif
                                    {{ $msg->nom }}
                                </td>
                                <td style="color:var(--texte-doux);">
                                    {{ Str::limit($msg->sujet ?? $msg->message, 30) }}
                                </td>
                                <td style="color:var(--texte-doux); font-size:.8rem;">
                                    {{ $msg->created_at->diffForHumans() }}
                                </td>
                                <td>
                                    <a href="{{ route('admin.messages.show', $msg) }}"
                                       class="btn-icon view">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

    {{-- Derniers devis --}}
    <div class="col-lg-6">
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-file-earmark-text text-primary"></i>
                Dernières demandes de devis
                <a href="{{ route('admin.devis.index') }}"
                   class="ms-auto btn-admin-ghost"
                   style="font-size:.78rem; padding:.25rem .6rem;">
                    Voir tout
                </a>
            </div>

            @if($derniersDevis->isEmpty())
                <p class="text-center py-3"
                   style="color:var(--texte-doux); font-size:.88rem;">
                    Aucune demande reçue.
                </p>
            @else
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Service</th>
                            <th>Statut</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($derniersDevis as $devis)
                            <tr>
                                <td>{{ $devis->nom }}</td>
                                <td style="color:var(--texte-doux); font-size:.82rem;">
                                    {{ Str::limit($devis->service_souhaite, 22) }}
                                </td>
                                <td>
                                    <span class="badge-statut badge-{{ $devis->statut }}">
                                        {{ \App\Models\Devis::statutLabels()[$devis->statut] }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.devis.show', $devis) }}"
                                       class="btn-icon view">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </div>
    </div>

</div>

@endsection