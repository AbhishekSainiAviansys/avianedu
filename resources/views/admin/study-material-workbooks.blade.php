@extends('layout.admin')

@section('title', 'Study Material & Workbooks · AvianEdu')

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Content setting</span><h1>Study Material & Workbooks</h1><p>Edit the study material and workbooks text shown across the public website.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" action="{{ route('admin.update-study-material-workbooks') }}" class="admin-settings-form">@csrf @method('PUT')
        <div class="admin-settings-grid">
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Study Material</span><h2>Study material information</h2></div></div>
                <label>Title<input name="title" value="{{ old('title', $studyMaterialWorkbooks->title) }}"></label>
                <label>Description<textarea name="description" rows="5">{{ old('description', $studyMaterialWorkbooks->description) }}</textarea></label>
            </section>
        </div>
        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Save study material</button>
    </form>
</div></section>
@endsection