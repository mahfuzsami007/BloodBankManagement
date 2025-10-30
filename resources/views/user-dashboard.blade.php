@extends('dashboard') 


@section('sidebar')
    <h3>User Panel</h3>
    <ul>
        <li><a href="{{ route('donation.index') }}"><span>📜</span> My Donations</a></li>
        <li><a href="{{ route('donation.create') }}"><span>❤️</span> Donate Blood</a></li>
        <li><span>📄</span><a href="{{ route('user.requests') }}"> My Requests</a></li>
        <li><a href="{{ route('blood.request') }}"><span>🩸</span> Blood Request</a></li>
        <li><span>👤</span> Profile</a></li>
        <li><span>⚙️</span> Settings</a></li>
        <li><span>🚪</span> Logout</a></li>
    </ul>
@endsection

@section('content-dashboard')
    <div class="head-card">
        <h2><span class="nav-user">Hi, {{ Auth::user()->name }}</span></h2>
    </div>
    <!-- Cards -->
    <div class="card-grid">
        <div class="info-card">
            <h3>Total Request</h3>
            <p>{{ $totalRequests }}</p>
        </div>
        <div class="info-card">
            <h3>Last Donation</h3>
            <p>{{ $lastDonation ?? 'No donation yet' }}</p>
        </div>
        <div class="info-card">
            <h3>Total Donation</h3>
            <p>{{ $totalDonations }}</p>
        </div>
    </div>

    <!-- Table -->
    <div class="table-container">
        <h3>My History</h3>
        <table>
            <thead>
                <tr>
                    <th>Type</th>
                    <th>Date</th>
                    <th>Blood Group</th>
                    <th>Status</th>
                </tr>
            </thead>
            
        </table>
    </div>
@endsection
