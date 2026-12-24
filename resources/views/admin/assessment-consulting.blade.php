@extends('layout.admin')

@section('title', 'Assessment Consulting · AvianEdu')

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Content setting</span><h1>Assessment Consulting</h1><p>Edit the assessment consulting text shown across the public website.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" action="{{ route('admin.update-assessment-consulting') }}" class="admin-settings-form">@csrf @method('PUT')
        <div class="admin-settings-grid">
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Consulting</span><h2>Assessment consulting information</h2></div></div>
                <label>Consulting type<input name="consulting_type" value="{{ old('consulting_type', $assessmentConsulting->consulting_type) }}"></label>
                <label>Description<textarea name="description" rows="5">{{ old('description', $assessmentConsulting->description) }}</textarea></label>
            </section>
        </div>
        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Save assessment consulting</button>
    </form>
</div></section>
@endsection