@extends('layout.admin')
@section('title', 'User purchases · AvianEdu')
@section('content')
<section class="section-block"><div class="container">
    <div class="admin-page-heading"><div><span class="eyebrow">User purchases</span><h1>{{ $user->name }} - purchases</h1><p>{{ $user->email }}</p></div><div class="admin-page-actions"><a class="btn btn-outline" href="{{ route('admin.users') }}">Back to user list</a><a class="btn btn-primary" href="{{ route('admin.users.tracking', $user) }}">View tracking</a></div></div>
    <table><thead><tr><th>Content</th><th>Amount</th><th>Status</th><th>Date</th></tr></thead><tbody>
    @forelse($purchases as $purchase)<tr><td>{{ optional($purchase->content)->title ?: optional($purchase->content)->content_id ?: 'Deleted content' }}</td><td>Rs {{ $purchase->amount }}</td><td>{{ $purchase->status }}</td><td>{{ $purchase->created_at }}</td></tr>@empty<tr><td colspan="4">No purchases.</td></tr>@endforelse
    </tbody></table>{{ $purchases->links() }}
</div></section>
@endsection
