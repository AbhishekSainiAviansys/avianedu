@extends('layout.admin')
@section('title', 'Purchases · AvianEdu')
@section('content')
<section class="section-block"><div class="container">
    <div class="admin-page-heading"><div><span class="eyebrow">Commerce</span><h1>All purchases</h1><p>Review every content purchase and open the buyer's activity.</p></div><a class="btn btn-outline" href="{{ route('admin.dashboard') }}">Back to dashboard</a></div>
    <table><thead><tr><th>User</th><th>Content</th><th>Amount</th><th>Status</th><th>Date</th><th>Actions</th></tr></thead><tbody>
    @forelse($purchases as $purchase)<tr><td>{{ optional($purchase->user)->name ?: 'Deleted user' }}<br><small>{{ optional($purchase->user)->email }}</small></td><td>{{ optional($purchase->content)->title ?: optional($purchase->content)->content_id ?: 'Deleted content' }}</td><td>Rs {{ $purchase->amount }}</td><td>{{ $purchase->status }}</td><td>{{ $purchase->created_at }}</td><td>@if($purchase->user)<a class="btn btn-outline small" href="{{ route('admin.users.purchases', $purchase->user) }}">User purchases</a>@endif</td></tr>@empty<tr><td colspan="6">No purchases yet.</td></tr>@endforelse
    </tbody></table>{{ $purchases->links() }}
</div></section>
@endsection
