@extends('dashboard')

@section('sidebar')
    <h3>User Panel</h3>
    <ul>
        <li><a href="{{ route('donation.index') }}"><span>📜</span> My Donations</a></li>
        <li><span>📄</span><a href="{{ route('user.requests') }}"> My Requests</a></li>
        <li><a href="{{ route('blood.request') }}"><span>🩸</span> Blood Request</a></li>
        <li><span>👤</span> Profile</a></li>
        <li><span>⚙️</span> Settings</a></li>
        <li><span>🚪</span> Logout</a></li>
    </ul>
@endsection

@section('content-dashboard')
<div class="content-dashboard">
<h2>My Blood Requests</h2>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table>
    <thead>
        <tr>
            <th>Patient</th>
            <th>Hospital</th>
            <th>Group</th>
            <th>Urgency</th>
            <th>Status</th>
            <th>Needed Date</th>
            <th>Note</th>
        </tr>
    </thead>
    <tbody>
        @forelse($requests as $req)
            <tr>
                <td>{{ $req->patient_name }}</td>
                <td>{{ $req->hospital }}</td>
                <td>{{ $req->blood_group }}</td>
                <td>{{ ucfirst($req->urgency) }}</td>
                <td>{{ ucfirst($req->status) }}</td>
                <td>{{ $req->needed_date }}</td>
                <td></td>
            </tr>
        @empty
            <tr><td colspan="6">No requests found.</td></tr>
        @endforelse
    </tbody>
</table>
</div>
@endsection
