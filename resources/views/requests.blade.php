@extends('dashboard')

@section('sidebar')
    <h3>Dashboard</h3>
    <ul>
        <li><a href="{{ route('user.dashboard') }}"><span>🏠</span> Dashboard</a></li>
        <li><a href="{{ route('blood.request') }}"><span>🩸</span> New Request</a></li>
        <li><a href="{{ route('blood.requests') }}"><span>📄</span> All Requests</a></li>
        <li><a href="#"><span>👤</span> Profile</a></li>
        <li><a href="#"><span>⚙️</span> Settings</a></li>
        <li><a href="#"><span>🚪</span> Logout</a></li>
    </ul>
@endsection

@section('content')
    <h2>Blood Requests</h2>

    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Patient</th>
                    <th>Hospital</th>
                    <th>Blood Group</th>
                    <th>Urgency</th>
                    <th>Date Needed</th>
                    <th>Status</th>
                    <th>Requested By</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($requests as $request)
                    <tr>
                        <td>{{ $request->id }}</td>
                        <td>{{ $request->patient_name }}</td>
                        <td>{{ $request->hospital }}</td>
                        <td>{{ $request->blood_group }}</td>
                        <td>{{ ucfirst($request->urgency) }}</td>
                        <td>{{ $request->needed_date }}</td>
                        <td>{{ ucfirst($request->status) }}</td>
                        <td>{{ $request->user->name }}</td>
                        <td>
                            {{-- User Actions --}}
                            @if(auth()->user()->role === 'user')
                                @if($request->status === 'approved' && auth()->user()->blood_group === $request->blood_group)
                                    <a href="{{ route('blood.respond', $request->id) }}" class="btn-respond">Respond</a>
                                @endif
                            @endif

                            {{-- Admin Actions --}}
                            @if(auth()->user()->role === 'admin')
                                @if($request->status === 'pending')
                                    <a href="{{ route('blood.approve', $request->id) }}" class="btn-approve">Approve</a>
                                    <a href="{{ route('blood.reject', $request->id) }}" class="btn-reject">Reject</a>
                                @elseif($request->status === 'approved')
                                    <a href="{{ route('blood.fulfill', $request->id) }}" class="btn-fulfill">Mark Fulfilled</a>
                                @endif
                                <a href="{{ route('blood.delete', $request->id) }}" class="btn-delete">Delete</a>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
