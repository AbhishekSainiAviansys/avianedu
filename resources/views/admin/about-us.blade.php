@extends('layout.admin')

@section('title', 'About Us · AvianEdu')

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Content setting</span><h1>About Us</h1><p>Edit the about us text and badge text shown across the public website.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" action="{{ route('admin.update-about-us') }}" class="admin-settings-form">@csrf @method('PUT')
        <div class="admin-settings-grid">
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">About</span><h2>Brand information</h2></div></div>
                <label>Footer description<textarea name="about_text" rows="5">{{ old('about_text', $aboutUs->about_text) }}</textarea></label>
                <label>Badge text<input name="badge_text" value="{{ old('badge_text', $aboutUs->badge_text) }}"></label>
            </section>
        </div>
        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Save about us</button>
    </form>
</div></section>
@endsection