@extends('layout.admin')
@section('title', 'Content tracking · AvianEdu')
@section('content')
<section class="section-block"><div class="container">
    <div class="admin-page-heading"><div><span class="eyebrow">Activity</span><h1>{{ $user ? $user->name.' - tracking' : 'Tracking events' }}</h1><p>{{ $user ? $user->email : 'Review preview, download and purchase activity.' }}</p></div><div class="admin-page-actions"><a class="btn btn-outline" href="{{ route('admin.users') }}">Back to user list</a>@if($user)<a class="btn btn-primary" href="{{ route('admin.users.purchases', $user) }}">View purchases</a>@endif</div></div>
    <form method="get" class="admin-inline-filter"><label>Last days<input type="number" name="days" min="1" max="365" value="{{ $days }}"></label><button class="btn btn-primary">Filter</button></form>
    <table><thead><tr><th>Date</th><th>Event</th><th>Content</th><th>User</th><th>IP</th></tr></thead><tbody>
    @forelse($events as $event)<tr><td>{{ $event->created_at }}</td><td>{{ $event->event }}</td><td>{{ optional($event->content)->title ?: optional($event->content)->content_id }}</td><td>{{ optional($event->user)->email ?: 'Guest' }}</td><td>{{ $event->ip_address }}</td></tr>@empty<tr><td colspan="5">No events for this period.</td></tr>@endforelse
    </tbody></table>{{ $events->links() }}
</div></section>
@endsection
