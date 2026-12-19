@extends('layout.admin')
@section('title', 'Admin dashboard · AvianEdu')
@section('content')
<section class="section-block"><div class="container">
<div style="display:flex;justify-content:space-between;gap:16px;align-items:center"><div><span class="eyebrow">Admin controls</span><h1>Homepage content</h1><p>Publish versioned homepage HTML for the study-material and mock-paper storefront.</p></div><form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-outline">Sign out</button></form></div>
@if(session('success'))<p role="status">{{ session('success') }}</p>@endif
<div class="grid-4" style="margin-bottom:32px">
    <div class="card subtle"><strong>{{ number_format($usersCount) }}</strong><span>Users</span>
        @if($siteSettings)
            <div style="margin-top: 8px; font-size: .75rem; color: var(--muted)">
                Theme: {{ $siteSettings->theme_mode ?? 'light' }}
            </div>
        @endif
    </div>
    <div class="card subtle"><strong>{{ number_format($contentCount) }}</strong><span>Content records</span></div>
    <div class="card subtle"><strong>{{ number_format($purchaseCount) }}</strong><span>Total paid</span></div>
    <div class="card subtle"><strong>{{ number_format($purchaseMonth) }}</strong><span>Paid this month</span></div>
    <div class="card subtle"><strong>{{ number_format($purchaseYear) }}</strong><span>Paid this year</span></div>
</div>
<p><a href="{{ route('admin.users') }}">Users</a> · <a href="{{ route('admin.tracking') }}">Tracking</a></p>

<!-- Bargraph Section -->
<div style="margin-bottom:32px">
    <canvas id="dashboardBarChart" height="40"></canvas>
</div>
<details style="margin:24px 0; border: 1px solid var(--border); border-radius: 12px">
    <summary><strong style="color: var(--heading)">Recommended homepage content structure</strong></summary>
    <div class="p-4" style="padding: 20px 0">
        <ol class="list-disc pl-6" style="color: var(--muted); font-size: .94rem; line-height: 1.6">
            <li><strong>Hero:</strong> clear promise, search/discovery message, and primary Study Material / Mock Papers actions.</li>
            <li><strong>Browse:</strong> class and subject entry points for Classes 1–12 and relevant subjects.</li>
            <li><strong>Featured Study Materials:</strong> title, class, subject, board, resource type, pages, price, preview and purchase action.</li>
            <li><strong>Featured Mock Papers:</strong> title, class, subject, exam type, paper count, marks, duration, price and preview action.</li>
            <li><strong>Trust and process:</strong> quality, affordable pricing, instant access, class-wise learning, and the four purchase steps.</li>
            <li><strong>FAQ:</strong> account, preview, purchase, download, supported boards and payment questions.</li>
        </ol>
        <p class="muted mt-3" style="margin-top: 10px; font-size: .85rem">Store an HTML fragment only. Do not paste Blade/PHP code or payment-success logic into this field. Product prices and ownership must later come from backend product/order data.</p>
    </div>
</details>
<form method="post" action="{{ route('admin.home-pages.store') }}" style="margin:32px 0">@csrf
<label>Version title<input name="title" required placeholder="Homepage v2"></label>
<label>Homepage HTML fragment<textarea name="html_content" rows="18" required placeholder="Paste the approved homepage HTML fragment here"></textarea></label>
<label><input type="checkbox" name="activate" value="1"> Activate immediately</label>
<button class="btn btn-primary" type="submit">Save homepage version</button>
</form>
<h2>Saved versions</h2><ul>@forelse($homePages as $page)<li style="margin:16px 0"><strong>{{ $page->title }}</strong> · v{{ $page->version }} · {{ $page->is_active ? 'Active' : 'Draft' }} @unless($page->is_active)<form method="post" action="{{ route('admin.home-pages.activate', $page) }}" style="display:inline">@csrf<button class="btn btn-outline" type="submit">Activate</button></form>@endunless</li>@empty<li>No homepage versions yet.</li>@endforelse</ul>
<div style="margin: 32px 0; padding: 24px; background: var(--surface); border: 1px solid var(--border); border-radius: 12px">
    <h2 style="margin: 0 0 16px 0; color: var(--heading); font-size: 1.1rem">Study materials and mock papers</h2>
    <a class="btn btn-primary" href="{{ route('admin.contents.create') }}" style="margin-bottom: 16px; width: auto">Add content</a>
    
    <form method="get" style="margin: 0 0 20px 0">
        <select name="status" style="margin-right: 8px; padding: 8px 12px; border-radius: 8px; border: 1px solid var(--border); background: var(--surface); color: var(--text); font-family: inherit">
            <option value="">All statuses</option>
            @foreach(['active','development','hold','deleted'] as $value)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ ucfirst($value) }}</option>
            @endforeach
        </select>
        <select name="type" style="padding: 8px 12px; border-radius: 8px; border: 1px solid var(--border); background: var(--surface); color: var(--text); font-family: inherit">
            <option value="">All types</option>
            <option value="material" @selected(request('type') === 'material')>Material</option>
            <option value="mock" @selected(request('type') === 'mock')>Mock</option>
        </select>
        <button class="btn btn-outline small" style="padding: 8px 16px; font-size: .85rem">Filter content</button>
    </form>

    @if($contents->count())
        <ul class="list-disc pl-6" style="margin: 0; color: var(--muted); font-size: .88rem">
            @forelse($contents as $content)
                <li style="margin: 8px 0; display: grid; grid-template-columns: auto 1fr auto; gap: 12px; align-items: center; border-bottom: 1px solid var(--border); padding: 8px 0; grid-column: 1 / -1">
                    <strong style="color: var(--heading)">{{ $content->title ?: $content->content_id }}</strong>
                    <span class="small" style="color: var(--muted)">{{ ucfirst($content->type) }} · {{ $content->class_name }} · {{ $content->subject_name }}</span>
                    <span class="small" style="color: {{ $content->status === 'active' ? 'var(--success)' : ($content->status === 'hold' ? 'var(--warning)' : 'var(--danger)' ) }}">{{ ucfirst($content->status) }}</span>
                    <a class="link-subtle small" href="{{ route('admin.contents.edit', $content) }}">Edit</a>
                </li>
            @empty
                <li style="color: var(--muted); padding: 16px 0">No content records yet.</li>
            @endforelse
        </ul>
    @endif
</div>
@if($activeHomePage)
<h2>Homepage sections</h2><form method="post" action="{{ route('admin.home-pages.sections.store', $activeHomePage) }}">@csrf<div style="display:grid;grid-template-columns:1fr 1fr 1fr;gap:12px"><input name="section_key" placeholder="hero" required><input name="title" placeholder="Section title" required><input type="number" name="sort_order" value="0" min="0"></div><textarea name="html_content" rows="6" placeholder="Section HTML" required></textarea><button class="btn btn-primary">Add / replace section</button></form>
<ul>@foreach($activeHomePage->sections as $section)<li style="margin:16px 0"><strong>{{ $section->title }}</strong> · {{ $section->is_visible ? 'Visible' : 'Hidden' }} <form method="post" action="{{ route('admin.home-sections.toggle', $section) }}" style="display:inline">@csrf<button class="btn btn-outline">{{ $section->is_visible ? 'Hide' : 'Show' }}</button></form><details style="margin-top:8px"><summary>Edit section</summary><form method="post" action="{{ route('admin.home-sections.update', $section) }}">@csrf @method('PUT')<input name="title" value="{{ $section->title }}" required><input type="number" name="sort_order" value="{{ $section->sort_order }}" min="0"><textarea name="html_content" rows="6" required>{{ $section->html_content }}</textarea><button class="btn btn-primary">Save section</button></form></details></li>@endforeach</ul>
@endif
<h2 style="margin: 0 0 16px 0; color: var(--heading); font-size: 1.1">Razorpay credentials</h2>
<p class="muted small" style="font-size: .85rem; margin-bottom: 16px">Active test credentials are read from the <code>credentials</code> table. Private values are not displayed.</p>
<form method="post" action="{{ route('admin.credentials.store') }}">
    @csrf
    <input name="title" value="razorpay api test mode" required style="width: 100%; padding: 12px 14px; border-radius: 12px; border: 1px solid var(--border); background: var(--surface); color: var(--text); font-family: inherit; margin-bottom: 8px">
    <input name="public" placeholder="Public key" style="width: 100%; padding: 12px 14px; border-radius: 12px; border: 1px solid var(--border); background: var(--surface); color: var(--text); font-family: inherit; margin-bottom: 8px">
    <input name="private" placeholder="Private key" style="width: 100%; padding: 12px 14px; border-radius: 12px; border: 1px solid var(--border); background: var(--surface); color: var(--text); font-family: inherit; margin-bottom: 8px">
    <input name="status" value="Active" required style="width: 100%; padding: 12px 14px; border-radius: 12px; border: 1px solid var(--border); background: var(--surface); color: var(--text); font-family: inherit">
    <button class="btn btn-primary" style="width: 100%; padding: 12px 24px; font-size: .95rem">Add credential</button>
</form>
@foreach($credentials as $credential)
    <div style="margin: 16px 0; padding: 14px; background: var(--surface-2); border: 1px solid var(--border); border-radius: 10px">
        <strong style="color: var(--heading)">{{ $credential->title }}</strong> · {{ $credential->public }} · {{ $credential->status }}
        <details style="margin-top: 8px">
            <summary><strong>Edit</strong></summary>
            <form method="post" action="{{ route('admin.credentials.update', $credential) }}">
                @csrf @method('PUT')
                <input name="title" value="{{ $credential->title }}" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); background: var(--surface); color: var(--text); font-family: inherit; margin-bottom: 6px">
                <input name="public" value="{{ $credential->public }}" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); background: var(--surface); color: var(--text); font-family: inherit; margin-bottom: 6px>
                <input name="private" placeholder="Leave blank to keep current" style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); background: var(--surface); color: var(--text); font-family: inherit; margin-bottom: 6px>
                <input name="status" value="{{ $credential->status }}" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid var(--border); background: var(--surface); color: var(--text); font-family: inherit">
                <button class="btn btn-primary small" style="padding: 6px 12px; font-size: .85rem; width: auto">Save</button>
            </form>
        </details>
    </div>
@endforeach
</div></section>
@endsection
