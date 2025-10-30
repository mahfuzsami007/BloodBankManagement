@extends('app')

@section('title', 'Register')

@section('content')
    <div class="form-container">
        <h2>User Registration</h2>
        <form>
            <input type="text" placeholder="Full Name" required>
            <input type="email" placeholder="Email" required>
            <input type="password" placeholder="Password" required>
            <input type="password" placeholder="Confirm Password" required>
            <button type="submit">Register</button>
        </form>
        <p>Already have an account? <a href="{{ route('user.login') }}">Login here</a></p>
    </div>
@endsection
