<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DonationController extends Controller
{
    public function create()
    {
        return view('donation-create');
    }

    public function store(Request $request)
    {
         dd($request->all());
        $request->validate([
            'donor_name' => 'required|string|max:255',
            'blood_group' => 'required|string',
            'hospital' => 'required|string|max:255',
            'donation_date' => 'required|date|before_or_equal:today',
            'notes' => 'nullable|string',
        ]);

        Donation::create([
            'user_id' => Auth::id(),
            'donor_name' => $request->donor_name,
            'blood_group' => $request->blood_group,
            'hospital' => $request->hospital,
            'donation_date' => $request->donation_date,
            'notes' => $request->notes,
        ]);

        return redirect()->route('user.dashboard')->with('success', 'Donation recorded successfully!');
    }

    public function index()
    {
        $donations = Donation::where('user_id', Auth::id())->latest()->get();
        return view('donation-index', compact('donations'));
    }
}
