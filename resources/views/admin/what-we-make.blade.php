@extends('layout.admin')

@section('title', 'What We Make · AvianEdu')

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Content setting</span><h1>What We Make</h1><p>Edit the what we make text shown across the public website.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <form method="post" action="{{ route('admin.update-what-we-make') }}" class="admin-settings-form">@csrf @method('PUT')
        <div class="admin-settings-grid">
            <section class="card admin-settings-card"><div class="admin-card-heading"><div><span class="eyebrow">Products</span><h2>Product information</h2></div></div>
                <label>Product name<input name="product_name" value="{{ old('product_name', $whatWeMake->product_name) }}"></label>
                <label>Product description<textarea name="product_description" rows="5">{{ old('product_description', $whatWeMake->product_description) }}</textarea></label>
            </section>
        </div>
        <button class="btn btn-primary" type="submit"><i data-lucide="save"></i> Save what we make</button>
    </form>
</div></section>
@endsection