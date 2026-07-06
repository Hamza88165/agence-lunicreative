@extends('layouts.admin')
@section('title','Candidature — '.$candidature->nom)
@section('page_title','Détail candidature')
@section('content')

<div class="page-header">
    <div>
        <h1>{{ $candidature->nom }}</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.candidatures.index') }}">Candidatures</a> / Détail
        </div>
    </div>
    <a href="{{ route('admin.candidatures.index') }}" class="btn-admin-ghost">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row g-4">

    {{-- Lettre --}}
    <div class="col-lg-8">
        <div class="admin-card mb-4">
            <div class="admin-card-title">
                <i class="bi bi-file-text text-danger"></i>Lettre de motivation
            </div>
            <p style="line-height:1.85; color:var(--texte-doux); white-space:pre-line;">
                {{ $candidature->lettre ?? 'Aucune lettre fournie.' }}
            </p>
        </div>

        @if($candidature->cv_path)
            <div class="admin-card">
                <div class="admin-card-title">
                    <i class="bi bi-file-earmark-pdf text-danger"></i>CV
                </div>
                <a href="{{ asset('storage/'.$candidature->cv_path) }}"
                   target="_blank"
                   class="btn-admin-rouge">
                    <i class="bi bi-download"></i> Télécharger le CV (PDF)
                </a>
            </div>
        @endif
    </div>

    {{-- Infos + statut --}}
    <div class="col-lg-4">
        <div class="admin-card mb-4">
            <div class="admin-card-title">
                <i class="bi bi-person text-danger"></i>Profil
            </div>
            <div class="d-flex flex-column gap-3">
                @foreach([
                    ['label'=>'Civilité',  'valeur'=>$candidature->civilite],
                    ['label'=>'Objectif',  'valeur'=>$candidature->objectif === 'stage' ? 'Stage' : 'Emploi'],
                    ['label'=>'Email',     'valeur'=>$candidature->email, 'lien'=>'mailto:'.$candidature->email],
                    ['label'=>'Téléphone', 'valeur'=>$candidature->telephone, 'lien'=>'tel:'.$candidature->telephone],
                    ['label'=>'École',     'valeur'=>$candidature->ecole],
                    ['label'=>'Niveau',    'valeur'=>$candidature->niveau_scolaire],
                    ['label'=>'Spécialité','valeur'=>$candidature->specialite],
                    ['label'=>'Offre',     'valeur'=>$candidature->offre?->titre ?? 'Candidature spontanée'],
                    ['label'=>'Date',      'valeur'=>$candidature->created_at->format('d/m/Y H:i')],
                ] as $info)
                    @if($info['valeur'])
                        <div>
                            <div style="font-size:.72rem; font-weight:700;
                                        text-transform:uppercase; color:var(--texte-doux);
                                        margin-bottom:.2rem;">
                                {{ $info['label'] }}
                            </div>
                            @if(isset($info['lien']))
                                <a href="{{ $info['lien'] }}"
                                   style="color:var(--texte); font-size:.9rem;">
                                    {{ $info['valeur'] }}
                                </a>
                            @else
                                <div style="color:var(--texte); font-size:.9rem;">
                                    {{ $info['valeur'] }}
                                </div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        </div>

        {{-- Changer statut --}}
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-arrow-repeat text-danger"></i>Statut RH
            </div>
            <form method="POST"
                  action="{{ route('admin.candidatures.statut', $candidature) }}">
                @csrf @method('PATCH')
                <select name="statut" class="admin-form-control mb-3">
                    @foreach(\App\Models\Candidature::statutLabels() as $val => $label)
                        <option value="{{ $val }}"
                            {{ $candidature->statut === $val ? 'selected' : '' }}>
                            {{ $label }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn-admin-rouge w-100">
                    <i class="bi bi-check-lg"></i> Mettre à jour
                </button>
            </form>
        </div>
    </div>

</div>
@endsection