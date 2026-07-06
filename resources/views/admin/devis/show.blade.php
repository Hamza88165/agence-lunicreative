@extends('layouts.admin')
@section('title','Devis — '.$devis->nom)
@section('page_title','Détail devis')
@section('content')

<div class="page-header">
    <div>
        <h1>Devis de {{ $devis->nom }}</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.devis.index') }}">Devis</a> / Détail
        </div>
    </div>
    <a href="{{ route('admin.devis.index') }}" class="btn-admin-ghost">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-file-text text-danger"></i>Description du projet
            </div>
            <p style="line-height:1.85; color:var(--texte-doux); white-space:pre-line;">
                {{ $devis->description }}
            </p>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card mb-4">
            <div class="admin-card-title">
                <i class="bi bi-person text-danger"></i>Informations
            </div>
            <div class="d-flex flex-column gap-3">
                @foreach([
                    ['label'=>'Nom',      'valeur'=>$devis->nom],
                    ['label'=>'Email',    'valeur'=>$devis->email,     'lien'=>'mailto:'.$devis->email],
                    ['label'=>'Tél',      'valeur'=>$devis->telephone, 'lien'=>'tel:'.$devis->telephone],
                    ['label'=>'Service',  'valeur'=>$devis->service_souhaite],
                    ['label'=>'Date',     'valeur'=>$devis->created_at->format('d/m/Y H:i')],
                ] as $info)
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
                @endforeach
            </div>
        </div>

        {{-- Changer statut --}}
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-arrow-repeat text-danger"></i>Statut
            </div>
            <form method="POST"
                  action="{{ route('admin.devis.statut', $devis) }}">
                @csrf @method('PATCH')
                <select name="statut" class="admin-form-control mb-3">
                    @foreach(\App\Models\Devis::statutLabels() as $val => $label)
                        <option value="{{ $val }}"
                            {{ $devis->statut === $val ? 'selected' : '' }}>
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