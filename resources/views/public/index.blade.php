{{--
    EXERCICE — Questions 1 & 7 : Vue enfant — Page d'accueil (route home)
    @extends('app') : hérite du layout public (Question 1)
    @section : injecte le titre et le contenu dans les @yield du layout
    Liens internes : route('articles.index'), route('categories.index'), route('articles.show', $slug)…
--}}
@extends('app')

@section('title', 'Le Blog — Accueil')

@section('content')
<section class="hero">
        <div>
            <p class="hero-tag">Bienvenue sur notre blog</p>
            <h1 class="hero-title">Des idées qui valent la peine d'être lues</h1>
            <p class="hero-desc">Un espace de réflexion, d'exploration et de partage. Nous publions des articles soignés
                sur des sujets qui comptent vraiment.</p>
            <div class="hero-stats">
                <div>
                    <div class="stat-num">{{ $totalPosts ?? 0 }}</div>
                    <div class="stat-label">Articles publiés</div>
                </div>
                <div>
                    <div class="stat-num">{{ $totalCategories ?? 0 }}</div>
                    <div class="stat-label">Catégories</div>
                </div>
                <div>
                    <div class="stat-num">{{ $totalComments ?? 0 }}</div>
                    <div class="stat-label">Commentaires</div>
                </div>
            </div>
        </div>
        <div class="hero-visual">
            <div class="stack-card">
                <div class="card-label">Vitae</div>
                <div class="card-title-sm">Sed molestiae omnis ratione ea enim</div>
                <div class="card-excerpt-sm">Un article fascinant sur les mystères de la vie quotidienne...</div>
            </div>
            <div class="stack-card">
                <div class="card-label">Dignissimos</div>
                <div class="card-title-sm">Veniam maxime autem enim</div>
                <div class="card-excerpt-sm">Explorer les chemins inattendus de la connaissance...</div>
            </div>
            <div class="stack-card">
                <div class="card-label" style="color:var(--accent)">À la une</div>
                <div class="card-title-sm" style="color:#F5F0E8">Excepturi eligendi aliquid iste laboriosam</div>
                <div class="card-excerpt-sm" style="color:#8C7B6B">Le dernier article qui fait parler tout le monde...
                </div>
            </div>
        </div>
    </section>

    <section class="section" style="padding-bottom:0">
        <div class="section-header">
            <h2 class="section-title">Catégories</h2>
            <a href="{{ route('categories.index') }}" class="section-link">Voir toutes →</a>
        </div>
        <div class="categories-row">
            <a href="{{ route('categories.index') }}" class="cat-pill active">Tout</a>
            @foreach($categories as $category)
                <a href="#" class="cat-pill">{{ $category->name }}</a>
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="section-header">
            <h2 class="section-title">Derniers articles</h2>
            <a href="{{ route('articles.index') }}" class="section-link">Voir tout →</a>
        </div>
        <div class="articles-grid">
            @foreach($featuredPosts as $index => $post)
                <a href="{{ route('articles.show', $post->slug) }}" class="article-card {{ $index == 0 ? 'featured' : '' }}">
                    <div class="article-cat">{{ $post->category->name ?? 'Non catégorisé' }}</div>
                    <h3 class="article-title">{{ $post->title }}</h3>
                    <p class="article-excerpt">{{ Str::limit($post->content, 100) }}</p>
                    <div class="article-meta">
                        <span>{{ $post->user->name ?? 'Auteur inconnu' }}</span>
                        <span>{{ $post->created_at->format('d M Y') }}</span>
                        <span>{{ $post->comments->count() }} commentaires</span>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <div class="newsletter">
        <div>
            <h2 class="newsletter-title">Ne manquez aucun <em>article</em></h2>
            <p class="newsletter-sub">Inscrivez-vous et recevez nos meilleurs articles directement dans votre boîte
                mail.</p>
        </div>
        <div>
            <div class="newsletter-form">
                <input type="email" class="newsletter-input" placeholder="votre@email.com">
                <button class="newsletter-btn">S'inscrire</button>
            </div>
            <p style="color:#5A4A38;font-size:0.72rem;margin-top:0.7rem">Pas de spam. Désabonnement en un clic.</p>
        </div>
    </div>
@endsection