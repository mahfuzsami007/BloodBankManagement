@extends('dashboard')

@section('title', 'Admin Dashboard')

@section('content')
<div class="dashboard">
    
    <!-- Sidebar -->
    <aside class="sidebar">
        <h3>Admin Panel</h3>
        <ul>
            <li><span>👤</span> Manage Users</li>
            <li><a href="{{ route('admin.requests') }}"><span>🩸</span> Blood Requests</a></li>
            <li><span>📊</span> Reports</li>
            <li><a href="{{ route('blood.request') }}"><span>🩸</span> Blood Request</a></li>
            <li><span>⚙️</span> Settings</li>
            <li><span>🚪</span> Logout</li>
        </ul>
    </aside>

    <!-- Main Content -->
    <section class="main-content">
        <div class="head-card">
            <h2><span class="nav-user">Hi, {{ Auth::user()->name }}</span></h2>
        </div>
        <!-- Cards -->
        <div class="card-grid">
            <div class="info-card">
                <h3>Total Users</h3>
                <p>2</p>
            </div>
            <div class="info-card">
                <h3>Total Requests</h3>
                <p>9</p>
            </div>
            <div class="info-card">
                <h3>Pending Requests</h3>
                <p>9</p>
            </div>
        </div>

        <!-- Table -->
        <div class="table-container">
            <h3>Blood Requests</h3>
            <table>
                <thead>
                    <tr>
                        <th>Request ID</th>
                        <th>User</th>
                        <th>Blood Group</th>
                        <th>Status</th>
                    </tr>
                </thead>
               
            </table>
        </div>
    </section>
</div>
@endsection
