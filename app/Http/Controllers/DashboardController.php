<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\BloodRequest;
use App\Models\Donation;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        $userId = Auth::id();

        $totalRequests = BloodRequest::where('user_id', $userId)->count();
        $totalDonations = class_exists(Donation::class)
            ? Donation::where('user_id', $userId)->count()
            : 0;

        $lastDonation = class_exists(Donation::class)
            ? Donation::where('user_id', $userId)->latest('donation_date')->value('donation_date')
            : null;

        return view('user-dashboard', compact('totalRequests', 'totalDonations', 'lastDonation'));
    }

    public function adminDashboard()
    {
       $totalUsers = User::count();
    $totalRequests =  BloodRequest::count();
    $pendingRequests = BloodRequest::where('status','pending')->count();
    $totalDonations = Donation::count();

    return view('admin-dashboard', compact(
        'totalUsers',
        'totalRequests',
        'pendingRequests',
        'totalDonations'
    ));
}
}