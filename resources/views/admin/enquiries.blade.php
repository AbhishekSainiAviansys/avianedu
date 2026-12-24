@extends('layout.admin')

@section('title', 'Enquiries · AvianEdu')

@push('head')
<style>
    .enquiry-table-wrap{width:100%;overflow-x:auto;border:1px solid var(--border,#e5e7eb);border-radius:14px;background:var(--surface,#fff)}
    .enquiry-table{width:100%;min-width:760px;border-collapse:collapse;text-align:left}
    .enquiry-table th,.enquiry-table td{padding:14px 16px;border-bottom:1px solid var(--border,#e5e7eb);vertical-align:middle}
    .enquiry-table th{background:var(--surface-2,#f8fafc);color:var(--heading,#0f172a);font-size:.78rem;letter-spacing:.04em;text-transform:uppercase}
    .enquiry-table tr:last-child td{border-bottom:0}
    .enquiry-table .enquiry-person strong,.enquiry-table .enquiry-person a{display:block}
    .enquiry-table .enquiry-person a{font-size:.83rem;overflow-wrap:anywhere}
    .enquiry-table .enquiry-subject{max-width:250px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
    .enquiry-actions{display:flex;gap:8px;white-space:nowrap}
    .enquiry-dialog{box-sizing:border-box;width:min(620px,calc(100vw - 28px));max-height:min(85vh,800px);padding:0;border:0;border-radius:16px;background:var(--surface,#fff);color:var(--text,#111827);box-shadow:0 24px 80px rgba(15,23,42,.28)}
    .enquiry-dialog::backdrop{background:rgba(15,23,42,.58);backdrop-filter:blur(2px)}
    .enquiry-dialog-inner{padding:clamp(18px,4vw,28px);overflow-y:auto;max-height:85vh}
    .enquiry-dialog-head{display:flex;justify-content:space-between;align-items:flex-start;gap:16px;margin-bottom:20px}
    .enquiry-dialog-head h2{margin:0;color:var(--heading,#0f172a)}
    .enquiry-dialog-close{display:grid;place-items:center;flex:none;width:36px;height:36px;border:1px solid var(--border,#e5e7eb);border-radius:10px;background:transparent;color:inherit;cursor:pointer}
    .enquiry-message{padding:16px;border-radius:12px;background:var(--surface-2,#f8fafc);white-space:pre-wrap;overflow-wrap:anywhere}
    .enquiry-meta{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px 18px;margin-bottom:18px}
    .enquiry-meta p{margin:0;overflow-wrap:anywhere}
    .enquiry-email-note{padding:12px 14px;border:1px solid #f3d89c;border-radius:10px;background:#fffaf0;color:#704b00;font-size:.86rem}
    .enquiry-signature{padding:14px 0 0;border-top:1px solid var(--border,#e5e7eb)}
    .enquiry-signature .email-logo{width:150px;height:auto;max-width:100%}
    .enquiry-pagination{margin-top:18px}
    @media(max-width:640px){.enquiry-meta{grid-template-columns:1fr}.enquiry-table th,.enquiry-table td{padding:12px}.enquiry-actions{flex-wrap:wrap}}
</style>
@endpush

@section('content')
<section class="section-block"><div class="container admin-settings-page">
    <div class="admin-page-heading"><div><span class="eyebrow">Contact inbox</span><h1>Enquiries</h1><p>Review contact requests, view their full message, and prepare a reply.</p></div></div>
    @if(session('success'))<p class="admin-alert admin-alert-success" role="status">{{ session('success') }}</p>@endif
    @if($errors->any())<div class="admin-alert admin-alert-danger" role="alert"><strong>Please correct these fields:</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    @if($enquiries->count())
        <div class="enquiry-table-wrap" role="region" aria-label="Enquiries" tabindex="0">
            <table class="enquiry-table">
                <thead><tr><th>Name / email</th><th>Subject</th><th>Interest</th><th>Received</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                @foreach($enquiries as $enquiry)
                    <tr>
                        <td class="enquiry-person"><strong>{{ $enquiry->name }}</strong><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></td>
                        <td class="enquiry-subject" title="{{ $enquiry->subject }}">{{ $enquiry->subject }}</td>
                        <td>{{ ucfirst($enquiry->interest ?: 'other') }}</td>
                        <td>{{ $enquiry->created_at->format('M j, Y') }}</td>
                        <td><span class="admin-status {{ $enquiry->status === 'closed' ? 'is-hidden' : 'is-visible' }}">{{ ucfirst($enquiry->status) }}</span></td>
                        <td><div class="enquiry-actions">
                            <button class="btn btn-outline small" type="button" data-dialog-open="enquiry-view-{{ $enquiry->id }}">View</button>
                            @if($enquiry->status !== 'closed')<button class="btn btn-primary small" type="button" data-dialog-open="enquiry-reply-{{ $enquiry->id }}">Send reply</button>@endif
                        </div></td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <div class="enquiry-pagination">{{ $enquiries->links() }}</div>

        @foreach($enquiries as $enquiry)
            <dialog class="enquiry-dialog" id="enquiry-view-{{ $enquiry->id }}" aria-labelledby="enquiry-view-title-{{ $enquiry->id }}">
                <div class="enquiry-dialog-inner">
                    <div class="enquiry-dialog-head"><div><span class="eyebrow">{{ ucfirst($enquiry->status) }} enquiry</span><h2 id="enquiry-view-title-{{ $enquiry->id }}">{{ $enquiry->subject }}</h2></div><button type="button" class="enquiry-dialog-close" data-dialog-close aria-label="Close message">×</button></div>
                    <div class="enquiry-meta">
                        <p><strong>From</strong><br>{{ $enquiry->name }}</p><p><strong>Email</strong><br><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></p>
                        @if($enquiry->organization)<p><strong>Organisation</strong><br>{{ $enquiry->organization }}</p>@endif
                        @if($enquiry->phone)<p><strong>Phone</strong><br>{{ $enquiry->phone }}</p>@endif
                        <p><strong>Interest</strong><br>{{ ucfirst($enquiry->interest ?: 'other') }}</p><p><strong>Received</strong><br>{{ $enquiry->created_at->format('M j, Y g:i a') }}</p>
                    </div>
                    <h3>Message</h3><div class="enquiry-message">{{ $enquiry->message }}</div>
                    @if($enquiry->status === 'closed')<div class="enquiry-signature"><h3>Saved reply: {{ $enquiry->response_subject }}</h3><p class="enquiry-message">{{ $enquiry->response_message }}</p></div>@endif
                </div>
            </dialog>
            @if($enquiry->status !== 'closed')
                <dialog class="enquiry-dialog" id="enquiry-reply-{{ $enquiry->id }}" aria-labelledby="enquiry-reply-title-{{ $enquiry->id }}">
                    <div class="enquiry-dialog-inner">
                        <div class="enquiry-dialog-head"><div><span class="eyebrow">Reply to {{ $enquiry->name }}</span><h2 id="enquiry-reply-title-{{ $enquiry->id }}">Send reply</h2></div><button type="button" class="enquiry-dialog-close" data-dialog-close aria-label="Close reply form">×</button></div>
                        <p class="enquiry-email-note">This saves the reply and closes the enquiry. Email delivery is not active until Brevo or SMTP is configured.</p>
                        <form method="post" action="{{ route('admin.enquiries.close', $enquiry) }}" class="admin-settings-form">@csrf @method('PUT')
                            <label>To<input value="{{ $enquiry->email }}" readonly></label>
                            <label>Subject<input name="response_subject" value="{{ old('response_subject', 'Re: '.$enquiry->subject) }}" maxlength="255" required></label>
                            <label>Message<textarea name="response_message" rows="7" maxlength="5000" required>{{ old('response_message') }}</textarea></label>
                            <div class="enquiry-signature"><p>Thanks and regards,<br><strong>Support Team</strong></p>@include('partials.logo', ['class' => 'email-logo'])</div>
                            <div class="enquiry-actions"><button class="btn btn-primary" type="submit">Save reply &amp; close</button><button class="btn btn-outline" type="button" data-dialog-close>Cancel</button></div>
                        </form>
                    </div>
                </dialog>
            @endif
        @endforeach
    @else
        <section class="card admin-settings-card"><h2>No enquiries yet</h2><p class="muted">New submissions from the public Contact page will appear here.</p></section>
    @endif
</div></section>
@endsection

@push('scripts')
<script>
(function () {
    document.querySelectorAll('[data-dialog-open]').forEach(function (button) {
        button.addEventListener('click', function () {
            var dialog = document.getElementById(button.getAttribute('data-dialog-open'));
            if (dialog && typeof dialog.showModal === 'function') dialog.showModal();
        });
    });
    document.querySelectorAll('.enquiry-dialog').forEach(function (dialog) {
        dialog.querySelectorAll('[data-dialog-close]').forEach(function (button) {
            button.addEventListener('click', function () { dialog.close(); });
        });
        dialog.addEventListener('click', function (event) {
            if (event.target === dialog) dialog.close();
        });
    });
})();
</script>
@endpush
