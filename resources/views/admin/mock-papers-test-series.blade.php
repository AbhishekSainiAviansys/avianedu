@extends('layout.admin')

@section('title', 'Mock Papers & Test Series · AvianEdu')

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Content setting</span><h1>Mock Papers & Test Series</h1><p>Edit the mock papers and test series text shown across the public website.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" action="{{ route('admin.update-mock-papers-test-series') }}" class="admin-settings-form">@csrf @method('PUT')
        <div class="admin-settings-grid">
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Mock Papers</span><h2>Mock papers information</h2></div></div>
                <label>Title<input name="title" value="{{ old('title', $mockPapersTestSeries->title) }}"></label>
                <label>Description<textarea name="description" rows="5">{{ old('description', $mockPapersTestSeries->description) }}</textarea></label>
            </section>
        </div>
        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Save mock papers</button>
    </form>
</div></section>
@endsection