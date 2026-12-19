@extends('layout.admin')
@section('title', ($content->exists ? 'Edit' : 'Add').' content · AvianEdu')
@section('content')
<section class="section-block"><div class="container narrow-copy"><span class="eyebrow">Admin content control</span><h1>{{ $content->exists ? 'Edit' : 'Add' }} study material or mock paper</h1>
<form method="post" action="{{ $content->exists ? route('admin.contents.update', $content) : route('admin.contents.store') }}">@csrf @if($content->exists) @method('PUT') @endif
<label>Content ID<input name="content_id" value="{{ old('content_id', $content->content_id) }}" placeholder="MAT-001" required></label>
<label>Type<select name="type"><option value="material" @selected(old('type', $content->type) === 'material')>Study material</option><option value="mock" @selected(old('type', $content->type) === 'mock')>Mock paper</option></select></label>
<label>Class<input name="class_name" value="{{ old('class_name', $content->class_name) }}" placeholder="Class 10"></label>
<label>Subject<input name="subject_name" value="{{ old('subject_name', $content->subject_name) }}" placeholder="Mathematics"></label>
<label>Title<input name="title" value="{{ old('title', $content->title) }}" required></label>
<label>Description<textarea name="description" rows="4">{{ old('description', $content->description) }}</textarea></label>
<label>Buy status<select name="buy_status"><option value="free" @selected(old('buy_status', $content->buy_status) === 'free')>Free</option><option value="paid" @selected(old('buy_status', $content->buy_status) === 'paid')>Paid</option></select></label>
<label>Price<input type="number" step="0.01" min="0" name="price" value="{{ old('price', $content->price ?: 0) }}" required></label>
<label>Rating<input type="number" step="0.01" min="0" max="5" name="rating" value="{{ old('rating', $content->rating ?: 0) }}"></label>
<label>Status<select name="status"><option value="development" @selected(old('status', $content->status) === 'development')>Development</option><option value="active" @selected(old('status', $content->status) === 'active')>Active</option><option value="hold" @selected(old('status', $content->status) === 'hold')>Hold</option><option value="deleted" @selected(old('status', $content->status) === 'deleted')>Deleted</option></select></label>
<label>Preview HTML<textarea name="preview_page_html" rows="10">{{ old('preview_page_html', $content->preview_page_html) }}</textarea></label>
<label>Complete HTML<textarea name="complete_html" rows="16" required>{{ old('complete_html', $content->complete_html) }}</textarea></label>
<h2>Headings / details</h2>
@for($i = 0; $i < 5; $i++)
    @php($detail = $content->details->get($i))
    <div style="display:grid;grid-template-columns:1fr 2fr;gap:12px"><input name="details[{{ $i }}][heading]" value="{{ old('details.'.$i.'.heading', optional($detail)->heading) }}" placeholder="Heading"><input name="details[{{ $i }}][value]" value="{{ old('details.'.$i.'.value', optional($detail)->value) }}" placeholder="Value"></div>
@endfor
<h2>Content images</h2>
@for($i = 0; $i < 5; $i++)
    @php($image = $content->images->get($i))
    <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr;gap:12px"><input name="images[{{ $i }}][image_url]" value="{{ old('images.'.$i.'.image_url', optional($image)->image_url) }}" placeholder="Image URL"><input name="images[{{ $i }}][alt_text]" value="{{ old('images.'.$i.'.alt_text', optional($image)->alt_text) }}" placeholder="Alt text"><input name="images[{{ $i }}][width]" value="{{ old('images.'.$i.'.width', optional($image)->width) }}" placeholder="Width"><input name="images[{{ $i }}][height]" value="{{ old('images.'.$i.'.height', optional($image)->height) }}" placeholder="Height"></div>
@endfor
@if($errors->any())<p role="alert">{{ $errors->first() }}</p>@endif
<button class="btn btn-primary" type="submit">Save content</button> <a class="btn btn-outline" href="{{ route('admin.dashboard') }}">Cancel</a>
</form></div></section>
@endsection
