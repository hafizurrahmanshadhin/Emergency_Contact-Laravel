<?php

namespace App\Http\Controllers\Web\Backend;

use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\SystemSetting;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller {
    /**
     * Display the dashboard page with dynamic data.
     *
     * @return View
     */
    public function index(): View {
        // Fetch key metrics
        $totalUsers     = User::where('role', "user")->count();
        $activeUsers    = User::where('status', 'active')->where('role', "user")->count();
        $totalContacts  = Contact::count();
        $activeContacts = Contact::where('status', 'active')->count();
        $settingsCount  = SystemSetting::count();

        // Latest 5 contacts
        $recentContacts = Contact::latest('created_at')->take(5)->get();

        return view('backend.layouts.dashboard.index', compact(
            'totalUsers',
            'activeUsers',
            'totalContacts',
            'activeContacts',
            'settingsCount',
            'recentContacts'
        ));
    }
}
