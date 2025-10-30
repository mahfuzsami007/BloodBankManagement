{{-- resources/views/services.blade.php --}}
@extends('app')

@section('title', 'Services')

@section('content')
    <!-- Banner -->
    <section class="banner-light">
        <div class="banner-content">
            <h1>Our Services</h1>
            <p>Explore the essential services provided by our Blood Management System</p>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services-section">
        <div class="services-container">
            
            <!-- Service Card -->
            <div class="service-card">
                <h3>Blood Donation Management</h3>
                <p>Track and manage your blood donations efficiently. Users can record their donation history and check eligibility.</p>
            </div>

            <div class="service-card">
                <h3>Blood Request System</h3>
                <p>Request blood during emergencies with all necessary details. The system ensures faster matching with donors.</p>
            </div>

            <div class="service-card">
                <h3>Donor Directory</h3>
                <p>Browse a secure list of donors with matching blood groups to save lives when time is critical.</p>
            </div>

            <div class="service-card">
                <h3>Admin Monitoring</h3>
                <p>Admins can monitor donation requests, verify availability, and manage the blood bank database.</p>
            </div>

            <div class="service-card">
                <h3>Notification System</h3>
                <p>Get alerts for donation opportunities, pending requests, and reminders for your next donation date.</p>
            </div>

            <div class="service-card">
                <h3>Reports & Analytics</h3>
                <p>Admins can generate reports on total donations, requests, and blood stock availability for better planning.</p>
            </div>
        </div>
    </section>
@endsection
