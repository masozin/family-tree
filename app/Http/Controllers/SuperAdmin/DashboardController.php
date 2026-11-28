<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFamilies = Family::count();
        $totalAdmins   = User::role('family_admin')->count();
        $families      = Family::withCount('persons')
            ->withCount(['users' => fn($q) => $q->role('family_admin')])
            ->latest()->get();
        return view('super-admin.dashboard', compact('totalFamilies', 'totalAdmins', 'families'));
    }
}
