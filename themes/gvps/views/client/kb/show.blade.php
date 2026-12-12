@extends('client.layouts.app')
@section('title', $article->title)
@section('meta_description'){{ \Illuminate\Support\Str::limit(trim(strip_tags((string) $article->article)), 300) }}@endsection
@section('og_type', 'article')
@section('content')

<div class="kb-wrap">
    <a href="{{ route('client.kb.index') }}" class="kb-back">
        <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        {{ __('client.kb.back_to_kb') }}
    </a>

    <div class="kb-header">
        <div class="kb-breadcrumb">
            <a href="{{ route('client.kb.index') }}">{{ __('client.nav.knowledge_base') }}</a>
            <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            @if($article->category)
            <span>{{ $article->category->name }}</span>
            <svg width="10" height="10" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
            @endif
            <span style="color:var(--text)">{{ Str::limit($article->title, 60) }}</span>
        </div>
        <h1 class="kb-title">{{ $article->title }}</h1>
        <div class="kb-meta">
            @if($article->category)
            <span class="kb-meta-badge">
                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                {{ $article->category->name }}
            </span>
            @endif
            <span class="kb-meta-date">
                <svg width="12" height="12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                {{ $article->updated_at->format(date_fmt()) }}
            </span>
        </div>
    </div>

    <div class="kb-content-card">
        <div class="kb-body">
            {!! nl2br(e($article->article)) !!}
        </div>
    </div>

    <div class="kb-helpful">
        <div class="kb-helpful-title">{{ __('client.kb.was_helpful') }}</div>
        <div class="kb-helpful-btns">
            <button class="kb-helpful-btn" onclick="this.classList.add('selected');this.innerHTML='&#128077; {{ __('client.kb.thanks') }}';this.disabled=true;this.nextElementSibling.disabled=true">&#128077; {{ __('client.kb.yes') }}</button>
            <button class="kb-helpful-btn" onclick="this.classList.add('selected');this.innerHTML='&#128078; {{ __('client.kb.noted') }}';this.disabled=true;this.previousElementSibling.disabled=true">&#128078; {{ __('client.kb.no') }}</button>
        </div>
    </div>

    <div class="kb-footer">
        <a href="{{ route('client.kb.index') }}">
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
            {{ __('client.kb.all_articles') }}
        </a>
        @if($article->category)
        <a href="{{ route('client.kb.index') }}">
            {{ __('client.kb.more_in') }} {{ $article->category->name }}
            <svg width="14" height="14" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
        @endif
    </div>
</div>

@endsection
