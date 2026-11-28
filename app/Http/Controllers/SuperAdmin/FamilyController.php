<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Family;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class FamilyController extends Controller
{
    public function index()
    {
        $families = Family::withCount('persons')
            ->withCount(['users' => fn($q) => $q->role('family_admin')])
            ->latest()->paginate(10);
        return view('super-admin.families.index', compact('families'));
    }

    public function list()
    {
        $families = Family::withCount('persons')->get();
        return view('public.families', compact('families'));
    }

    public function create()
    {
        return view('super-admin.families.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $data['slug'] = Str::slug($data['name']) . '-' . Str::random(5);

        Family::create($data);
        return redirect()->route('super-admin.families.index')
            ->with('success', 'Keluarga berhasil dibuat.');
    }

    public function edit(Family $family)
    {
        return view('super-admin.families.edit', compact('family'));
    }

    public function update(Request $request, Family $family)
    {
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
        $family->update($data);
        return redirect()->route('super-admin.families.index')
            ->with('success', 'Keluarga berhasil diperbarui.');
    }

    public function destroy(Family $family)
    {
        $family->delete();
        return redirect()->route('super-admin.families.index')
            ->with('success', 'Keluarga berhasil dihapus.');
    }

    public function show(Family $family)
    {
        return redirect()->route('super-admin.families.index');
    }
}
