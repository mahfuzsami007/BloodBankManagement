@extends('dashboard')

@section('sidebar')
    <h3>User Panel</h3>
    <ul>
        <li><span>💉</span> My Donations</li>
        <li><span>📄</span> My Requests</li>
        <li><a href="{{ route('blood.request') }}"><span>🩸</span> Blood Request</a></li>
        <li><span>👤</span> Profile</li>
        <li><span>⚙️</span> Settings</li>
        <li><span>🚪</span> Logout</li>
    </ul>
@endsection

@section('content')
<div class="form-container">
    <h2>Blood Request Form</h2>

    <!-- success / error messages -->
    @if(session('success'))
        <div class="alert success">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert error">
            <ul>
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Existing form but now linked to DB -->
    <form action="{{ route('user.bloodrequest.store') }}" method="POST">
        @csrf
        <label>Patient Name</label>
        <input type="text" name="patient_name" required>

        <label>Hospital</label>
        <input type="text" name="hospital" required>

        <label>Blood Group</label>
        <select name="blood_group" required>
            <option value="">Select</option>
            <option value="A+">A+</option>
            <option value="A-">A-</option>
            <option value="B+">B+</option>
            <option value="B-">B-</option>
            <option value="O+">O+</option>
            <option value="O-">O-</option>
            <option value="AB+">AB+</option>
            <option value="AB-">AB-</option>
        </select>

        <label>Urgency</label>
        <select name="urgency" required>
            <option value="low">Low</option>
            <option value="medium">Medium</option>
            <option value="high">High</option>
        </select>

        <label>Needed Date</label>
        <input type="date" name="needed_date" required>

        <button type="submit" class="btn-submit">Submit Request</button>
    </form>
</div>
@endsection
