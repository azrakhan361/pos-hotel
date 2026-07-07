@extends('layouts.app')
@section('title','Staff')
@section('page-title','Staff')
@section('content')
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:24px;">
    <div><h2 style="font-size:22px;font-weight:800;">Staff Management</h2><p style="color:#888;font-size:14px;">Manage hotel employees</p></div>
    <a href="{{ route('staff.create') }}" class="btn btn-dark"><i class="fas fa-user-plus"></i> Add Staff</a>
</div>
<div class="card"><div class="card-body" style="padding:0;">
    @if($staff->count())
    <table class="table"><thead><tr><th>#</th><th>Name</th><th>Role</th><th>Phone</th><th>Salary</th><th>Joined</th><th>Status</th><th>Actions</th></tr></thead><tbody>
        @foreach($staff as $i => $s)
        <tr><td>{{ $staff->firstItem() + $i }}</td>
        <td><strong>{{ $s->name }}</strong></td>
        <td><span class="badge badge-gray">{{ $s->role }}</span></td>
        <td>{{ $s->phone ?: '-' }}</td>
        <td>{{ $s->salary ? 'Rs '.number_format($s->salary) : '-' }}</td>
        <td style="font-size:13px;color:#888;">{{ $s->joined_date ?: '-' }}</td>
        <td><span class="badge {{ $s->status === 'active' ? 'badge-success' : 'badge-danger' }}">{{ ucfirst($s->status) }}</span></td>
        <td><a href="{{ route('staff.edit', $s) }}" class="btn btn-outline btn-sm"><i class="fas fa-edit"></i> Edit</a>
        <form method="POST" action="{{ route('staff.destroy', $s) }}" style="display:inline;" onsubmit="return confirm('Delete staff?')">@csrf @method('DELETE')<button type="submit" class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button></form></td></tr>
        @endforeach
    </tbody></table>
    <div style="padding:16px;">{{ $staff->links() }}</div>
    @else<div class="empty-state"><i class="fas fa-users"></i><p>No staff added yet.</p></div>@endif
</div></div>
@endsection
