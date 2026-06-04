{{--
    EXERCICE — Questions 1 & 7 : Liste des articles (route articles.index)
    Contenu statique ; les liens vers le détail utilisent route('articles.show', $slug).
--}}
@extends('app')

@section('title', 'Articles — Le Blog')

@section('content')
<div class="page-header">
        <div class="page-tag">Blog</div>
        <h1 class="page-title">Tous les articles</h1>
        <p class="page-count">{{ $totalPosts }} articles publiés dans {{ $totalCategories }} catégories</p>
    </div>

    <div class="filters-bar">
        <div class="search-wrap">
            <input type="search" placeholder="Rechercher un article...">
        </div>
        <div class="filter-cats">
            <a href="#" class="cat-pill active">Tout</a>
            @foreach($categories as $category)
                <a href="#" class="cat-pill">{{ $category->name }}</a>
            @endforeach
        </div>
        <select class="sort-select">
            <option>Plus récents</option>
            <option>Plus anciens</option>
            <option>Plus commentés</option>
        </select>
    </div>

    <div class="main-layout">
        <div class="articles-col">
            <div class="articles-list">

                @foreach($articles as $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="article-item">
                    <div>
                        <div class="ai-cat">{{ $article->category->name ?? 'Non catégorisé' }}</div>
                        <div class="ai-title">{{ $article->title }}</div>
                        <div class="ai-excerpt">{{ Str::limit($article->content, 120) }}</div>
                        <div class="ai-meta">
                            <span>{{ $article->user->name ?? 'Auteur inconnu' }}</span>
                            <span>{{ $article->created_at->format('d M Y') }}</span>
                            <span>{{ $article->comments->count() }} commentaires</span>
                        </div>
                    </div>
                    <div class="ai-thumb c1">{{ substr($article->title, 0, 1) }}</div>
                </a>
                @endforeach

            </div>
            <div class="pagination">
                <a href="#" class="page-btn active">1</a>
                <a href="#" class="page-btn">2</a>
                <a href="#" class="page-btn">3</a>
                <a href="#" class="page-btn">4</a>
                <a href="#" class="page-btn">5</a>
                <a href="#" class="page-btn">→</a>
            </div>
        </div>

        <aside class="sidebar-col">
            <div class="sidebar-block">
                <div class="sidebar-label">Catégories</div>
                @foreach($categories as $category)
                <a href="#" class="cat-item">{{ $category->name }} <span class="cat-count">{{ $category->posts_count }} articles</span></a>
                @endforeach
            </div>

            <div class="sidebar-block">
                <div class="sidebar-label">Articles populaires</div>
                @foreach($articles->take(5) as $index => $article)
                <a href="{{ route('articles.show', $article->slug) }}" class="popular-item">
                    <div class="pop-num">{{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                    <div>
                        <div class="pop-title">{{ $article->title }}</div>
                        <div class="pop-cat">{{ $article->category->name ?? 'Non catégorisé' }}</div>
                    </div>
                </a>
                @endforeach
            </div>

            <div class="sidebar-block">
                <div class="sidebar-label">Tags</div>
                <div class="tag-cloud">
                    <a href="#" class="tag">Vitae</a>
                    <a href="#" class="tag">Eligendi</a>
                    <a href="#" class="tag">Laboriosam</a>
                    <a href="#" class="tag">Optio</a>
                    <a href="#" class="tag">Soluta</a>
                    <a href="#" class="tag">Repellat</a>
                    <a href="#" class="tag">Blanditiis</a>
                    <a href="#" class="tag">Veniam</a>
                </div>
            </div>
        </aside>
    </div>
@endsection