@extends('layout.app')
@section('title', $type === 'mock' ? 'Mock Papers | AvianEdu' : 'Study Materials | AvianEdu')
@section('content')
<section class="section-block"><div class="container">
<span class="eyebrow">{{ $type === 'mock' ? 'Exam-ready practice' : 'Learn chapter by chapter' }}</span>
<h1>{{ $type === 'mock' ? 'Mock Papers' : 'Study Materials' }}</h1>

<form method="get" class="filter-form" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:14px;margin:24px 0;align-items:end;">
    <div class="field full">
        <label>Search title, subject or class<span class="req" style="font-weight:400">?</span></label>
        <input name="q" value="{{ request('q') }}" placeholder="e.g. Mathematics Class 10">
    </div>
    <div class="field">
        <label>Type</label>
        <select name="type">
            <option value="" {{ request('type') === null ? 'selected' : '' }}>All</option>
            <option value="material" {{ request('type') === 'material' ? 'selected' : '' }}>Study Material</option>
            <option value="mock" {{ request('type') === 'mock' ? 'selected' : '' }}>Mock Papers</option>
        </select>
    </div>
    <div class="field">
        <label>Class</label>
        <select name="class">
            <option value="" {{ request('class') === null ? 'selected' : '' }}>All classes</option>
            @foreach($classes as $class)
                <option value="{{ $class }}" {{ request('class') === $class ? 'selected' : '' }}>{{ $class }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label>Subject</label>
        <select name="subject">
            <option value="" {{ request('subject') === null ? 'selected' : '' }}>All subjects</option>
            @foreach($subjects as $subject)
                <option value="{{ $subject }}" {{ request('subject') === $subject ? 'selected' : '' }}>{{ $subject }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label>Buy status</label>
        <select name="buy_status">
            <option value="" {{ request('buy_status') === null ? 'selected' : '' }}>All</option>
            <option value="free" {{ request('buy_status') === 'free' ? 'selected' : '' }}>Free</option>
            <option value="paid" {{ request('buy_status') === 'paid' ? 'selected' : '' }}>Paid</option>
        </select>
    </div>
    <button class="btn btn-primary" type="submit">Apply filters</button>
    <a href="{{ request()->fullUrlWithQuery([]) }}" class="btn btn-ghost" style="margin-top:8px">Clear all</a>
</form>

<div class="grid-2">
@forelse($contents as $content)
<article class="product-card media-card">
    <div class="card-img-wrap">
        <span class="tag">{{ ucfirst($content->type) }} · {{ $content->class_name }}</span>
        @if($content->buy_status === 'free')
            <span class="tag tag--ghost" style="position:absolute;top:14px;right:14px;background:var(--surface-2);border-color:var(--border);color:var(--heading)">Free</span>
        @endif
        <img src="{{ $content->images->first()?->image_url ?? asset('img/placeholder.svg') }}" alt="{{ $content->title ?: $content->content_id }}">
    </div>
    <div class="card-body">
        <span class="eyebrow">{{ $content->subject_name }}</span>
        <h2>{{ $content->title ?: $content->content_id }}</h2>
        <p style="margin-top:8px;color:var(--muted);font-size:.95rem;">{{ $content->description }}</p>
        <div style="display:flex;justify-content:space-between;align-items:center;margin-top:16px;">
            <strong style="font-size:1.1rem;color:var(--heading)">{{ $content->buy_status === 'free' ? 'Free' : '₹'.$content->price }}</strong>
            <div style="display:flex;gap:8px;">
                <a class="btn btn-outline btn-ghost" href="{{ route('content.show', $content) }}">View</a>
                <a class="btn btn-primary btn-ghost" href="{{ route('content.buy', $content) }}">Get</a>
            </div>
        </div>
    </div>
</article>
@empty
<div class="grid-2"><div class="col-full" style="grid-column:1/-1;text-align:center;padding:60px 0;color:var(--muted)">
    <p>No content matches your filters.</p>
    <a href="{{ request()->fullUrlWithQuery([]) }}" class="btn btn-outline">Clear all filters</a>
</div></div>
@endforelse
</div>
{{ $contents->links() }}
</div></section>
@endsection
