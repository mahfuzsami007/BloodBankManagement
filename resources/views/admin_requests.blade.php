@extends('dashboard')

@section('sidebar')
    <h3>Dashboard</h3>
    <ul>
        <li><a href="{{ route('admin.dashboard') }}"><span>🏠</span> Dashboard</a></li>
        <li><a href="{{ route('blood.request') }}"><span>🩸</span> New Request</a></li>
        <li><a href="{{ route('admin.requests') }}"><span>📄</span> All Requests</a></li>
        <li><a href="#"><span>👤</span> Profile</a></li>
        <li><a href="#"><span>⚙️</span> Settings</a></li>
        <li><a href="#"><span>🚪</span> Logout</a></li>
    </ul>
@endsection


@section('content-dashboard')
<div class="content-dashboard">
<h2>All Blood Requests (Admin)</h2>
<div style="text-align: right; margin-bottom: 10px;">
    <a href="{{ route('admin.requests.pdf') }}" class="btn btn-primary" target="_blank">
        📄 Download PDF
    </a>
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Patient</th>
            <th>Hospital</th>
            <th>Group</th>
            <th>Urgency</th>
            <th>Status</th>
            <th>Requested By</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($requests as $req)
            <tr>
                <td>{{ $req->id }}</td>
                <td>{{ $req->patient_name }}</td>
                <td>{{ $req->hospital }}</td>
                <td>{{ $req->blood_group }}</td>
                <td>{{ ucfirst($req->urgency) }}</td>
                <td>{{ ucfirst($req->status) }}</td>
                <td>{{ $req->user?->name ?? 'Unknown User' }}</td>
                <td>
                    @if($req->status === 'pending')
                        <a href="{{ route('blood.approve', $req->id) }}">Approve</a>
                        <a href="{{ route('blood.reject', $req->id) }}">Reject</a>
                    @elseif($req->status === 'approved')
                        <a href="{{ route('blood.fulfill', $req->id) }}">Mark Fulfilled</a>
                    @endif
                    <form action="{{ route('blood.delete', $req->id) }}" method="POST" style="display:inline;">
                        @csrf @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection
