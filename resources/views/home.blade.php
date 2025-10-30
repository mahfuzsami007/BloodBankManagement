@extends('app')

@section('title', 'Bloodly')

@section('content')

    <!-- Hero Banner -->
    <section class="hero">
        <div class="hero-content">
            <h1>Save Lives with Bloodly</h1>
            <p>Join our mission to connect donors and recipients quickly and effectively.</p>
            <a href="{{ route('register') }}" class="btn-register">Register Now</a>
        </div>
    </section>

    <!-- Info Cards -->
    <section class="info-section">
        <div class="card">
            <h2>Find Donors</h2>
            <p>Search and connect with blood donors in your area within seconds.</p>
        </div>
        <div class="card">
            <h2>Request Blood</h2>
            <p>Submit a request for blood instantly and get matched with available donors.</p>
        </div>
        <div class="card">
            <h2>Save Lives</h2>
            <p>Every drop counts. Be a part of the life-saving community.</p>
        </div>
    </section>

    <!-- Journey Section -->
    <section class="journey">
        <h2>Our Journey</h2>
        <p>
            Bloodly started with a simple mission: to ensure no life is lost due to the unavailability of blood. 
            Over the years, we have built a strong network of donors, hospitals, and volunteers working together 
            to make blood accessible to everyone in need.
        </p>
    </section>

@endsection
