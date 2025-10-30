<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BloodRequest;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class BloodRequestController extends Controller
{
    public function create()
{
    // ✅ Only return the form view, no $requests
    return view('blood_request_form');
}

public function store(Request $request)
{
    $request->validate([
        'patient_name' => 'required|string|max:255',
        'hospital'     => 'required|string|max:255',
        'blood_group'  => 'required|string',
        'urgency'      => 'required|in:low,medium,high',
        'needed_date'  => 'required|date|after_or_equal:today',
    ]);

    BloodRequest::create([
        'user_id'      => Auth::id(),
        'patient_name' => $request->patient_name,
        'hospital'     => $request->hospital,
        'blood_group'  => $request->blood_group,
        'urgency'      => $request->urgency,
        'needed_date'  => $request->needed_date,
        'status'       => 'pending',
    ]);

    return redirect()->back()->with('success', 'Blood request created successfully!');
}

public function downloadRequestsPDF()
{
    $requests = BloodRequest::with('user')->latest()->get();

    $pdf = Pdf::loadView('requests-pdf', compact('requests'))
              ->setPaper('a4', 'portrait');

    return $pdf->download('requests.pdf');
}

// User dashboard list of requests
public function userRequests()
{
    $requests = BloodRequest::where('user_id', Auth::id())->orderBy('created_at', 'desc')->get();
    return view('user_requests', compact('requests'));
}

// Admin dashboard list of requests
public function index()
{
    $requests = BloodRequest::with('user')->latest()->get();
    return view('admin_requests', compact('requests'));
}

}
