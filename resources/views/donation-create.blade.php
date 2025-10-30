@extends('app')

@section('content')
<div class="form-container">
    <h2>Donate Blood</h2>
    <form action="{{ route('donation.store') }}" method="POST">
        @csrf
        <input type="text" name="donor_name" placeholder="Your Name" required>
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
        <input type="text" name="hospital" placeholder="Hospital/Location" required>
        <input type="date" name="donation_date" required>
        <textarea name="notes" placeholder="Additional Notes"></textarea>
        <button type="submit">Submit Donation</button>
    </form>
</div>
@endsection
