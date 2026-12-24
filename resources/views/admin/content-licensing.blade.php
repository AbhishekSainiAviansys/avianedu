@extends('layout.admin')

@section('title', 'Content Licensing · AvianEdu')

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Content setting</span><h1>Content Licensing</h1><p>Edit the content licensing text shown across the public website.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" action="{{ route('admin.update-content-licensing') }}" class="admin-settings-form">@csrf @method('PUT')
        <div class="admin-settings-grid">
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Licensing</span><h2>Content licensing information</h2></div></div>
                <label>Licensing type<input name="licensing_type" value="{{ old('licensing_type', $contentLicensing->licensing_type) }}"></label>
                <label>Terms<textarea name="terms" rows="5">{{ old('terms', $contentLicensing->terms) }}</textarea></label>
            </section>
        </div>
        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Save content licensing</button>
    </form>
</div></section>
@endsection