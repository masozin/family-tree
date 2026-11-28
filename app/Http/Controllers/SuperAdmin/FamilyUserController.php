<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Family;
use App\Models\User;
use Illuminate\Http\Request;

class FamilyUserController extends Controller
{
    public function index(Family $family)
    {
        $users = $family->users()->role('family_admin')->get();
        return view('super-admin.family-users.index', compact('family', 'users'));
    }

    public function create(Family $family)
    {
        return view('super-admin.family-users.create', compact('family'));
    }

    public function store(Request $request, Family $family)
    {
        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = User::create([
            'name'      => $data['name'],
            'email'     => $data['email'],
            'password'  => bcrypt($data['password']),
            'family_id' => $family->id,
        ]);
        $user->assignRole('family_admin');

        return redirect()->route('super-admin.families.users.index', $family)
            ->with('success', 'Admin keluarga berhasil dibuat.');
    }

    public function destroy(User $user)
    {
        $family = $user->family;
        $user->delete();
        return redirect()->route('super-admin.families.users.index', $family)
            ->with('success', 'Admin keluarga berhasil dihapus.');
    }

    // tidak dipakai tapi wajib ada karena --resource
    public function show(User $user) {}
    public function edit(User $user) {}
    public function update(Request $request, User $user) {}
}
