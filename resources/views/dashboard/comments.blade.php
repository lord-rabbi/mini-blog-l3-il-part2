{{--
    EXERCICE — Questions 3, 6 & 7 : Modération des commentaires (route dashboard.comments)
    URL : /dashboard/commentaires
--}}
@extends('dashboard')

@section('title', 'Commentaires — Dashboard')
@section('page_title', 'Commentaires')

@section('content')
<div class="stats-row">
                <div class="stat-card">
                    <div class="stat-icon">◇</div>
                    <div class="stat-info">
                        <div class="stat-num">{{ $totalComments }}</div>
                        <div class="stat-lbl">Total</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color:var(--success)">◈</div>
                    <div class="stat-info">
                        <div class="stat-num">{{ $approvedCount }}</div>
                        <div class="stat-lbl">Approuvés</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color:var(--warning)">◎</div>
                    <div class="stat-info">
                        <div class="stat-num">{{ $pendingCount }}</div>
                        <div class="stat-lbl">En attente</div>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon" style="color:#E74C3C">✕</div>
                    <div class="stat-info">
                        <div class="stat-num">{{ $spamCount }}</div>
                        <div class="stat-lbl">Spam</div>
                    </div>
                </div>
            </div>

            <div class="tabs">
                <button class="tab active">Tous ({{ $totalComments }})</button>
                <button class="tab">En attente ({{ $pendingCount }})</button>
                <button class="tab">Approuvés ({{ $approvedCount }})</button>
                <button class="tab">Spam ({{ $spamCount }})</button>
            </div>

            <div class="toolbar">
                <input type="search" class="search-input" placeholder="Rechercher dans les commentaires...">
                <select class="filter">
                    <option>Tous les articles</option>
                    @foreach($articlesWithComments as $article)
                    <option value="{{ $article->id }}">{{ \Illuminate\Support\Str::limit($article->title, 50) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-ghost" style="margin-left:auto">Tout approuver</button>
            </div>

            <div class="comments-list">
                @foreach($comments as $comment)
                <div class="comment-row {{ $comment->status }}">
                    <div class="c-avatar" style="background:{{ $comment->user->avatar_color ?? '#3498DB' }};color:#fff">
                        {{ strtoupper(substr($comment->user->name ?? 'UN', 0, 2)) }}
                    </div>
                    <div>
                        <div class="c-meta">
                            <span class="c-author">{{ $comment->user->name ?? 'Anonyme' }}</span>
                            <span class="badge badge-{{ $comment->status }}">
                                @if($comment->status == 'approved') Approuvé
                                @elseif($comment->status == 'pending') En attente
                                @else Spam @endif
                            </span>
                            <span class="c-date">{{ $comment->created_at->format('d M Y à H:i') }}</span>
                        </div>
                        <div class="c-article">Sur : <a href="{{ route('articles.show', $comment->post->slug ?? '#') }}">{{ $comment->post->title ?? 'Article supprimé' }}</a></div>
                        <div class="c-text" style="margin-top:0.5rem">{{ \Illuminate\Support\Str::limit($comment->content, 120) }}</div>
                    </div>
                    <div class="c-actions">
                        <button class="btn btn-success" onclick="openView({{ $comment->id }})">Voir</button>
                        <button class="btn btn-success">✓</button>
                        <button class="btn btn-warning">Spam</button>
                        <button class="btn btn-danger">✕</button>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="pagination">
                <button class="page-btn active">1</button>
                <button class="page-btn">2</button>
                <button class="page-btn">3</button>
                <button class="page-btn">…</button>
                <button class="page-btn">13</button>
                <button class="page-btn">→</button>
            </div>
        </div>
    </div>

    <!-- VIEW MODAL -->
    <div class="modal-overlay" id="viewModal">
        <div class="modal">
            <div class="modal-header">
                <div class="modal-title">Détail du commentaire</div>
                <button class="modal-close"
                    onclick="document.getElementById('viewModal').classList.remove('open')">✕</button>
            </div>
            <div class="modal-body" id="modalContent">
                <!-- Contenu dynamique -->
            </div>
            <div class="modal-footer">
                <button class="btn btn-ghost"
                    onclick="document.getElementById('viewModal').classList.remove('open')">Fermer</button>
                <button class="btn" style="background:transparent;color:#E74C3C;border:1px solid #E74C3C">Marquer
                    spam</button>
                <button class="btn btn-primary">Approuver</button>
            </div>
        </div>
    </div>

    <script>
        function openView(id) {
            // Version simplifiée - ouverture du modal
            document.getElementById('viewModal').classList.add('open');
        }
        document.querySelectorAll('.modal-overlay').forEach(o => o.addEventListener('click', e => {
            if (e.target === o) o.classList.remove('open');
        }));
        document.querySelectorAll('.tab').forEach(t => t.addEventListener('click', function() {
            document.querySelectorAll('.tab').forEach(x => x.classList.remove('active'));
            this.classList.add('active');
        }));
    </script>
@endsection