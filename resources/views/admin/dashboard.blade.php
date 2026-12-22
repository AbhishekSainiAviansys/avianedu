@extends('layout.admin')
@section('title', 'Admin dashboard · AvianEdu')
@section('content')
<style>
.adm{--r:14px;--line:var(--border,#e5e7eb);--bg:var(--surface,#fff);--bg2:var(--surface-2,#f8fafc);--ink:var(--heading,#0f172a);--soft:var(--muted,#64748b)}
.adm h1{margin:4px 0;color:var(--ink);font-size:clamp(1.6rem,3vw,2.1rem)}
.adm h2{margin:0 0 16px;color:var(--ink);font-size:1.15rem}
.adm p{margin:0 0 12px}
.adm-head{display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:16px;margin-bottom:20px}
.adm-head p{color:var(--soft);margin:0}
.adm-nav{position:sticky;top:0;z-index:5;display:flex;gap:6px;overflow-x:auto;padding:10px 0;margin-bottom:24px;background:var(--bg);border-bottom:1px solid var(--line)}
.adm-nav a{white-space:nowrap;padding:6px 14px;border-radius:999px;border:1px solid var(--line);color:var(--ink);text-decoration:none;font-size:.85rem}
.adm-nav a:hover,.adm-nav a:focus-visible{background:var(--bg2);border-color:currentColor}
.adm-flash{padding:12px 16px;border-radius:var(--r);border:1px solid var(--success,#16a34a);color:var(--success,#16a34a);background:var(--bg)}
.adm-stats{display:grid;grid-template-columns:repeat(auto-fit,minmax(170px,1fr));gap:14px;margin-bottom:24px}
.adm-stats .card{display:flex;flex-direction:column;gap:4px;margin:0;padding:18px;border:1px solid var(--line);border-radius:var(--r)}
.adm-stats strong{font-size:1.75rem;line-height:1.1;color:var(--ink);font-variant-numeric:tabular-nums}
.adm-stats span,.adm-stats div{font-size:.8rem;color:var(--soft)}
.adm-panel{background:var(--bg);border:1px solid var(--line);border-radius:var(--r);padding:clamp(16px,3vw,26px);margin-bottom:24px;scroll-margin-top:72px}
.adm details>summary{cursor:pointer;color:var(--ink)}
.adm label{display:block;margin-bottom:14px;font-weight:600;font-size:.88rem;color:var(--ink)}
.adm input:not([type=checkbox]):not([type=hidden]),.adm select,.adm textarea{box-sizing:border-box;width:100%;padding:11px 13px;border:1px solid var(--line);border-radius:10px;background:var(--bg);color:var(--text,#111827);font:inherit;font-weight:400}
.adm label input:not([type=checkbox]),.adm label textarea{margin-top:6px}
.adm input[type=checkbox]{margin-right:8px}
.adm textarea{resize:vertical}
.adm textarea[name=html_content]{font-family:ui-monospace,Menlo,Consolas,monospace;font-size:.85rem}
.adm :is(input,select,textarea):focus-visible{outline:2px solid var(--primary,#2563eb);outline-offset:1px}
.adm-stack{display:grid;gap:10px}
.adm-stack .btn{justify-self:start}
.adm-row{display:grid;grid-template-columns:repeat(auto-fit,minmax(180px,1fr));gap:10px}
.adm-list{list-style:none;margin:0;padding:0}
.adm-list>li{padding:14px 0;border-top:1px solid var(--line)}
.adm-line{display:flex;flex-wrap:wrap;align-items:center;gap:10px}
.adm-line form{margin-left:auto}
.adm-badge{display:inline-block;padding:2px 10px;border-radius:999px;border:1px solid currentColor;font-size:.75rem;font-weight:600;color:var(--soft)}
.adm-badge.ok{color:var(--success,#16a34a)}
.adm-badge.warn{color:var(--warning,#b45309)}
.adm-badge.bad{color:var(--danger,#dc2626)}
.adm-filter{display:flex;flex-wrap:wrap;gap:10px;margin:16px 0}
.adm .adm-filter select{width:auto;min-width:170px}
.adm-item{display:grid;grid-template-columns:minmax(0,2fr) minmax(0,2fr) auto auto;gap:12px;align-items:center}
.adm-item strong{color:var(--ink);overflow-wrap:anywhere}
.adm-item .small{color:var(--soft)}
.adm-cred{margin-top:14px;padding:16px;background:var(--bg2);border:1px solid var(--line);border-radius:10px;overflow-wrap:anywhere}
@media (max-width:640px){.adm-item{grid-template-columns:1fr auto}.adm .adm-filter select{width:100%}}
</style>

<section class="section-block adm"><div class="container">

<header class="adm-head">
    <div><span class="eyebrow">Admin controls</span><h1>Homepage content</h1><p>Publish versioned homepage HTML for the study-material and mock-paper storefront.</p></div>
    <!-- <form method="post" action="{{ route('admin.logout') }}">@csrf<button class="btn btn-outline">Sign out</button></form> -->
</header>

<nav class="adm-nav" aria-label="Dashboard sections">
    <a href="#overview">Overview</a>
    <a href="#homepage">Homepage</a>
    <a href="#library">Content</a>
    @if($activeHomePage)<a href="#sections">Sections</a>@endif
    <a href="#payments">Razorpay</a>
    <a href="{{ route('admin.users') }}">Users →</a>
    <a href="{{ route('admin.tracking') }}">Tracking →</a>
</nav>

@if(session('success'))<p role="status" class="adm-flash">{{ session('success') }}</p>@endif

<div id="overview" class="adm-stats">
    <div class="card subtle"><span>Users</span><strong>{{ number_format($usersCount) }}</strong>
        @if($siteSettings)
            <div>Theme: {{ $siteSettings->theme_mode ?? 'light' }}</div>
        @endif
    </div>
    <div class="card subtle"><span>Content records</span><strong>{{ number_format($contentCount) }}</strong></div>
    <div class="card subtle"><span>Total paid</span><strong>{{ number_format($purchaseCount) }}</strong></div>
    <div class="card subtle"><span>Paid this month</span><strong>{{ number_format($purchaseMonth) }}</strong></div>
    <div class="card subtle"><span>Paid this year</span><strong>{{ number_format($purchaseYear) }}</strong></div>
</div>

<!-- Bargraph Section -->
<div class="adm-panel">
    <canvas id="dashboardBarChart" height="40"></canvas>
</div>

<div id="homepage" class="adm-panel">
    <h2>New homepage version</h2>
    <details style="margin-bottom:18px">
        <summary><strong>Recommended homepage content structure</strong></summary>
        <ol style="color:var(--soft);font-size:.92rem;line-height:1.7;margin:12px 0">
            <li><strong>Hero:</strong> clear promise, search/discovery message, and primary Study Material / Mock Papers actions.</li>
            <li><strong>Browse:</strong> class and subject entry points for Classes 1–12 and relevant subjects.</li>
            <li><strong>Featured Study Materials:</strong> title, class, subject, board, resource type, pages, price, preview and purchase action.</li>
            <li><strong>Featured Mock Papers:</strong> title, class, subject, exam type, paper count, marks, duration, price and preview action.</li>
            <li><strong>Trust and process:</strong> quality, affordable pricing, instant access, class-wise learning, and the four purchase steps.</li>
            <li><strong>FAQ:</strong> account, preview, purchase, download, supported boards and payment questions.</li>
        </ol>
        <p class="muted" style="font-size:.85rem">Store an HTML fragment only. Do not paste Blade/PHP code or payment-success logic into this field. Product prices and ownership must later come from backend product/order data.</p>
    </details>
    <form method="post" action="{{ route('admin.home-pages.store') }}">@csrf
        <label>Version title<input name="title" required placeholder="Homepage v2"></label>
        <label>Homepage HTML fragment<textarea name="html_content" rows="18" required placeholder="Paste the approved homepage HTML fragment here"></textarea></label>
        <label><input type="checkbox" name="activate" value="1">Activate immediately</label>
        <button class="btn btn-primary" type="submit">Save homepage version</button>
    </form>
</div>

<div class="adm-panel">
    <h2>Saved versions</h2>
    <ul class="adm-list">
        @forelse($homePages as $page)
            <li class="adm-line">
                <strong>{{ $page->title }}</strong><span class="muted">v{{ $page->version }}</span>
                <span class="adm-badge {{ $page->is_active ? 'ok' : '' }}">{{ $page->is_active ? 'Active' : 'Draft' }}</span>
                @unless($page->is_active)
                    <form method="post" action="{{ route('admin.home-pages.activate', $page) }}">@csrf<button class="btn btn-outline" type="submit">Activate</button></form>
                @endunless
            </li>
        @empty
            <li>No homepage versions yet.</li>
        @endforelse
    </ul>
</div>

<div id="library" class="adm-panel">
    <div class="adm-line" style="justify-content:space-between">
        <h2 style="margin:0">Study materials and mock papers</h2>
        <a class="btn btn-primary" href="{{ route('admin.contents.create') }}">Add content</a>
    </div>

    <form method="get" class="adm-filter">
        <select name="status" aria-label="Status">
            <option value="">All statuses</option>
            @foreach(['active','development','hold','deleted'] as $value)
                <option value="{{ $value }}" @selected(request('status') === $value)>{{ ucfirst($value) }}</option>
            @endforeach
        </select>
        <select name="type" aria-label="Type">
            <option value="">All types</option>
            <option value="material" @selected(request('type') === 'material')>Material</option>
            <option value="mock" @selected(request('type') === 'mock')>Mock</option>
        </select>
        <button class="btn btn-outline small">Filter content</button>
    </form>

    @if($contents->count())
        <ul class="adm-list">
            @forelse($contents as $content)
                <li class="adm-item">
                    <strong>{{ $content->title ?: $content->content_id }}</strong>
                    <span class="small">{{ ucfirst($content->type) }} · {{ $content->class_name }} · {{ $content->subject_name }}</span>
                    <span class="adm-badge {{ $content->status === 'active' ? 'ok' : ($content->status === 'hold' ? 'warn' : 'bad') }}">{{ ucfirst($content->status) }}</span>
                    <a class="link-subtle small" href="{{ route('admin.contents.edit', $content) }}">Edit</a>
                </li>
            @empty
                <li class="muted">No content records yet.</li>
            @endforelse
        </ul>
    @endif
</div>

@if($activeHomePage)
<div id="sections" class="adm-panel">
    <h2>Homepage sections</h2>
    <form method="post" action="{{ route('admin.home-pages.sections.store', $activeHomePage) }}" class="adm-stack">@csrf
        <div class="adm-row">
            <input name="section_key" placeholder="hero" aria-label="Section key" required>
            <input name="title" placeholder="Section title" aria-label="Section title" required>
            <input type="number" name="sort_order" value="0" min="0" aria-label="Sort order">
        </div>
        <textarea name="html_content" rows="6" placeholder="Section HTML" aria-label="Section HTML" required></textarea>
        <button class="btn btn-primary">Add / replace section</button>
    </form>
    <ul class="adm-list" style="margin-top:18px">
        @foreach($activeHomePage->sections as $section)
            <li>
                <div class="adm-line">
                    <strong>{{ $section->title }}</strong>
                    <span class="adm-badge {{ $section->is_visible ? 'ok' : '' }}">{{ $section->is_visible ? 'Visible' : 'Hidden' }}</span>
                    <form method="post" action="{{ route('admin.home-sections.toggle', $section) }}">@csrf<button class="btn btn-outline">{{ $section->is_visible ? 'Hide' : 'Show' }}</button></form>
                </div>
                <details style="margin-top:8px">
                    <summary>Edit section</summary>
                    <form method="post" action="{{ route('admin.home-sections.update', $section) }}" class="adm-stack" style="margin-top:10px">@csrf @method('PUT')
                        <input name="title" value="{{ $section->title }}" aria-label="Section title" required>
                        <input type="number" name="sort_order" value="{{ $section->sort_order }}" min="0" aria-label="Sort order">
                        <textarea name="html_content" rows="6" aria-label="Section HTML" required>{{ $section->html_content }}</textarea>
                        <button class="btn btn-primary">Save section</button>
                    </form>
                </details>
            </li>
        @endforeach
    </ul>
</div>
@endif

<div id="payments" class="adm-panel">
    <h2>Razorpay credentials</h2>
    <p class="muted small">Active test credentials are read from the <code>credentials</code> table. Private values are not displayed.</p>
    <form method="post" action="{{ route('admin.credentials.store') }}" class="adm-stack">
        @csrf
        <input name="title" value="razorpay api test mode" aria-label="Title" required>
        <input name="public" placeholder="Public key" aria-label="Public key">
        <input type="password" name="private" placeholder="Private key" aria-label="Private key" autocomplete="new-password">
        <input name="status" value="Active" aria-label="Status" required>
        <button class="btn btn-primary">Add credential</button>
    </form>
    @foreach($credentials as $credential)
        <div class="adm-cred">
            <strong>{{ $credential->title }}</strong> · {{ $credential->public }} · <span class="adm-badge">{{ $credential->status }}</span>
            <details style="margin-top:8px">
                <summary><strong>Edit</strong></summary>
                <form method="post" action="{{ route('admin.credentials.update', $credential) }}" class="adm-stack" style="margin-top:10px">
                    @csrf @method('PUT')
                    <input name="title" value="{{ $credential->title }}" aria-label="Title" required>
                    <input name="public" value="{{ $credential->public }}" aria-label="Public key">
                    <input type="password" name="private" placeholder="Leave blank to keep current" aria-label="Private key" autocomplete="new-password">
                    <input name="status" value="{{ $credential->status }}" aria-label="Status" required>
                    <button class="btn btn-primary small">Save</button>
                </form>
            </details>
        </div>
    @endforeach
</div>

</div></section>
@endsection