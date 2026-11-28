<?php

namespace App\Http\Controllers\FamilyAdmin;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\Relationship;

class DashboardController extends Controller
{
    public function index()
    {
        $family       = auth()->user()->family;
        $totalPersons = Person::where('family_id', $family->id)->count();
        $totalRelasi  = Relationship::where('family_id', $family->id)->count();
        $recentPersons = Person::where('family_id', $family->id)->latest()->take(5)->get();
        return view('family-admin.dashboard', compact('family', 'totalPersons', 'totalRelasi', 'recentPersons'));
    }
}
