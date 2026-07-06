@extends('layouts.admin')
@section('title','Message de '.$message->nom)
@section('page_title','Détail message')
@section('content')

<div class="page-header">
    <div>
        <h1>Message de {{ $message->nom }}</h1>
        <div class="breadcrumb-admin">
            <a href="{{ route('admin.messages.index') }}">Messages</a> / Détail
        </div>
    </div>
    <a href="{{ route('admin.messages.index') }}" class="btn-admin-ghost">
        <i class="bi bi-arrow-left"></i> Retour
    </a>
</div>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-envelope text-danger"></i>Message
            </div>
            <p style="line-height:1.85; color:var(--texte-doux); white-space:pre-line;">
                {{ $message->message }}
            </p>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="admin-card">
            <div class="admin-card-title">
                <i class="bi bi-person text-danger"></i>Expéditeur
            </div>
            <div class="d-flex flex-column gap-3">
                @foreach([
                    ['label'=>'Nom',       'valeur'=>$message->nom.' '.($message->prenom ?? '')],
                    ['label'=>'Email',     'valeur'=>$message->email,     'lien'=>'mailto:'.$message->email],
                    ['label'=>'Téléphone', 'valeur'=>$message->telephone, 'lien'=>'tel:'.$message->telephone],
                    ['label'=>'Date',      'valeur'=>$message->created_at->format('d/m/Y à H:i')],
                ] as $info)
                    <div>
                        <div style="font-size:.72rem; font-weight:700;
                                    text-transform:uppercase; letter-spacing:.08em;
                                    color:var(--texte-doux); margin-bottom:.2rem;">
                            {{ $info['label'] }}
                        </div>
                        @if(isset($info['lien']) && $info['valeur'])
                            <a href="{{ $info['lien'] }}"
                               style="color:var(--texte); font-size:.9rem;">
                                {{ $info['valeur'] }}
                            </a>
                        @else
                            <div style="color:var(--texte); font-size:.9rem;">
                                {{ $info['valeur'] ?? '—' }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="d-flex flex-column gap-2 mt-4">
                <a href="mailto:{{ $message->email }}"
                   class="btn-admin-rouge">
                    <i class="bi bi-reply"></i> Répondre
                </a>
                <form method="POST"
                      action="{{ route('admin.messages.destroy', $message) }}"
                      onsubmit="return confirm('Supprimer ?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-admin-ghost w-100">
                        <i class="bi bi-trash"></i> Supprimer
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection