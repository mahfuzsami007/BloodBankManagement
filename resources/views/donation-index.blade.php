@extends('dashboard')

@section('sidebar')
    <h3>User Panel</h3>
    <ul>
        <li><a href="{{ route('user.dashboard') }}"><span>🏠</span> Dashboard</a></li>
        <li><a href="{{ route('donation.create') }}"><span>❤️</span> Donate Blood</a></li>
        <li><span>📄</span><a href="{{ route('user.requests') }}"> My Requests</a></li>
        <li><a href="{{ route('blood.request') }}"><span>🩸</span> Blood Request</a></li>
        <li><span>👤</span> Profile</a></li>
        <li><span>⚙️</span> Settings</a></li>
        <li><span>🚪</span> Logout</a></li>
    </ul>
@endsection

@section('content-dashboard')
<div class="content-dashboard">
    <h2>My Donation History</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table>
        <thead>
            <tr>
                <th>Donor</th>
                <th>Blood Group</th>
                <th>Hospital</th>
                <th>Date</th>
                <th>Notes</th>
            </tr>
        </thead>
        <tbody>
            @forelse($donations as $donation)
                <tr>
                    <td>{{ $donation->donor_name }}</td>
                    <td>{{ $donation->blood_group }}</td>
                    <td>{{ $donation->hospital }}</td>
                    <td>{{ $donation->donation_date }}</td>
                    <td>{{ $donation->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr><td colspan="5">No donations found.</td></tr>
            @endforelse
        </tbody>
    </table>
    </div>
@endsection
