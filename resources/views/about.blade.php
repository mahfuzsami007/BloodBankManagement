@extends('app')

@section('title', 'About Us')

@section('content')

    <!-- Mission, Vision, Goals -->
    <section class="about-cards">
        <div class="card">
            <h2>Our Mission</h2>
            <p>To create a reliable and efficient platform that connects blood donors with patients in need, ensuring timely support and saving lives.</p>
        </div>
        <div class="card">
            <h2>Our Vision</h2>
            <p>To build a community where no life is lost due to blood shortages and where voluntary blood donation becomes a common practice.</p>
        </div>
        <div class="card">
            <h2>Our Goals</h2>
            <p>Expand donor networks, strengthen partnerships with hospitals, and use technology to make blood management seamless and accessible.</p>
        </div>
    </section>

    <!-- Team Section -->
    <section class="team-section">
        <h2>Meet Our Team</h2>
        <div class="team-grid">
            <div class="team-card">
                <img src="team1.jpg" alt="Team Member">
                <h3>Mahfuz Hossain Sami</h3>
                <p>Founder & Coordinator</p>
            </div>
            <div class="team-card">
                <img src="team2.png" alt="Team Member">
                <h3>Fariha Tazneen Rubaya</h3>
                <p>Operations Lead</p>
            </div>
            <div class="team-card">
                <img src="team3.jpeg" alt="Team Member">
                <h3>Nahida Alam</h3>
                <p>Technical Lead</p>
            </div>
            <div class="team-card">
                <img src="team4.png" alt="Team Member">
                <h3>Abrar Faisal</h3>
                <p>Community Manager</p>
            </div>
        </div>
    </section>

    <!-- Contact Section -->
    <section class="contact-card">
        <h2>Our Locations & Contact</h2>
        <p><strong>Head Office:</strong> Chattogram, Bangladesh</p>
        <p><strong>Branch:</strong> Dhaka & Sylhet</p>
        <p><strong>Email:</strong> support@bloodly.com</p>
        <p><strong>Phone:</strong> +880 1234 567890</p>
    </section>

@endsection
