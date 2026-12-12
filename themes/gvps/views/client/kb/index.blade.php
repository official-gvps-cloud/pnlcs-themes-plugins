@extends("client.layouts.app")
@section("title", __("client.kb.title"))
@section("content")

<div class="pn-page-header gvps-kb-page-header">
    <div>
        <h1 class="pn-page-title">{{ __('client.kb.page_title') }}</h1>
        <p class="pn-page-subtitle">{{ __('client.kb.page_subtitle') }}</p>
    </div>
</div>

<div class="pn-card kb-search-card">
    <form method="GET" action="{{ route('client.kb.index') }}" class="kb-search-form">
        <div class="kb-search-input-wrap">
            <svg class="kb-search-icon" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            <input type="text" name="q" value="{{ $searchQuery ?? '' }}" class="form-control kb-search-input" aria-label="{{ __('client.kb.search_placeholder') }}" placeholder="{{ __('client.kb.search_placeholder') }}">
        </div>
        <button type="submit" class="btn btn-primary kb-search-submit">{{ __('common.actions.search') }}</button>
    </form>
    @if(isset($searchQuery) && $searchQuery)
    <div class="text-muted text-sm kb-results-note">
        {{ __('client.kb.results_for') }} <strong>{{ $searchQuery }}</strong>
    </div>
    @endif
</div>

<div class="kb-category-grid">
@forelse($categories as $cat)
    <div class="pn-card kb-category-card">
        <div class="kb-category-header">
            <div class="kb-category-icon">
                <svg width="18" height="18" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div>
                <h2 class="kb-category-title">{{ $cat->name }}</h2>
                @if($cat->description)<p class="kb-category-description">{{ $cat->description }}</p>@endif
            </div>
            <span class="kb-category-count">{{ $cat->articles->count() }}</span>
        </div>
        @if($cat->articles->isNotEmpty())
        <div class="kb-article-list">
            @foreach($cat->articles->sortBy('sort_order') as $article)
            <a href="{{ route('client.kb.show', $article) }}" class="kb-article-link">
                <svg class="kb-article-icon" width="13" height="13" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="kb-article-title">{{ $article->title }}</span>
            </a>
            @endforeach
        </div>
        @else
        <div class="kb-category-empty">
            <p class="text-muted text-sm">{{ __('client.kb.no_articles') }}</p>
        </div>
        @endif
    </div>
@empty
    <div class="pn-card kb-empty">
        <p class="text-muted">{{ ($searchQuery ?? '') !== '' ? __('client.kb.no_results') : __('client.kb.no_articles_available') }}</p>
    </div>
@endforelse
</div>

@endsection
