@extends('layouts.admin')
@section('title','Messages')
@section('page_title','Messages')
@section('content')

<div class="page-header">
    <h1>Messages</h1>
</div>

<div class="admin-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>Expéditeur</th>
                <th>Email</th>
                <th>Message</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($messages as $msg)
                <tr style="{{ !$msg->is_read
                    ? 'background:rgba(227,30,36,.03);' : '' }}">
                    <td>
                        @if(!$msg->is_read)
                            <span class="badge-statut badge-nouveau me-1">Nouveau</span>
                        @endif
                        <span style="{{ !$msg->is_read ? 'font-weight:700;' : '' }}">
                            {{ $msg->nom }}
                        </span>
                    </td>
                    <td style="color:var(--texte-doux); font-size:.85rem;">
                        {{ $msg->email }}
                    </td>
                    <td style="color:var(--texte-doux); font-size:.85rem;">
                        {{ Str::limit($msg->message, 60) }}
                    </td>
                    <td style="color:var(--texte-doux); font-size:.8rem; white-space:nowrap;">
                        {{ $msg->created_at->format('d/m/Y H:i') }}
                    </td>
                    <td>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.messages.show', $msg) }}"
                               class="btn-icon view" title="Lire">
                                <i class="bi bi-eye"></i>
                            </a>
                            <form method="POST"
                                  action="{{ route('admin.messages.destroy', $msg) }}"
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
                        Aucun message.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-3">{{ $messages->links() }}</div>
</div>
@endsection