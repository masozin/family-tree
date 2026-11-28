<?php

namespace App\Http\Controllers\FamilyAdmin;

use App\Http\Controllers\Controller;
use App\Models\Person;
use App\Models\Relationship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PersonController extends Controller
{
    private function myFamily()
    {
        return auth()->user()->family;
    }

    public function index(Request $request)
    {
        $family = $this->myFamily();

        $query = Person::where('family_id', $family->id);

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('birth_place', 'like', "%{$search}%")
                    ->orWhere('bio', 'like', "%{$search}%");
            });
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'name');
        $order  = $request->get('order', 'asc');

        $allowedSorts = ['name', 'gender', 'birth_place', 'birth_date', 'bio'];
        if (!in_array($sortBy, $allowedSorts)) {
            $sortBy = 'name';
        }
        if (!in_array($order, ['asc', 'desc'])) {
            $order = 'asc';
        }

        $persons = $query->orderBy($sortBy, $order)
            ->paginate(15)
            ->withQueryString();

        // === AJAX Handling ===
        if ($request->wantsJson() || $request->ajax()) {
            $html = view('family-admin.persons.table', compact('persons'))->render();

            return response()->json([
                'html' => $html
            ]);
        }

        return view('family-admin.persons.index', compact('family', 'persons'));
    }

    public function getData(Person $person)
    {
        $this->authorizeFamily($person);
        $family = $this->myFamily();

        $parentIds = Relationship::where('child_id', $person->id)
            ->where('type', 'parent_child')
            ->pluck('parent_id')->toArray();

        $spouseRel = Relationship::where('type', 'spouse')
            ->where(fn($q) => $q->where('person1_id', $person->id)
                ->orWhere('person2_id', $person->id))
            ->first();

        $spouseId = null;
        if ($spouseRel) {
            $spouseId = $spouseRel->person1_id == $person->id
                ? $spouseRel->person2_id
                : $spouseRel->person1_id;
        }

        return response()->json([
            'id'          => $person->id,
            'name'        => $person->name,
            'gender'      => $person->gender,
            'birth_date'  => $person->birth_date?->format('Y-m-d'),
            'birth_place' => $person->birth_place,
            'death_date'  => $person->death_date?->format('Y-m-d'),
            'bio'         => $person->bio,
            'is_root'     => $person->is_root,
            'photo'       => $person->photo ? asset('storage/' . $person->photo) : null,
            'parent_ids'  => $parentIds,
            'spouse_id'   => $spouseId,
        ]);
    }

    public function create()
    {
        $family  = $this->myFamily();
        $persons = Person::where('family_id', $family->id)->orderBy('name')->get();
        return view('family-admin.persons.create', compact('family', 'persons'));
    }

    public function store(Request $request)
    {
        $family = $this->myFamily();
        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'gender'      => 'required|in:male,female',
            'birth_date'  => 'nullable|date',
            'birth_place' => 'nullable|string|max:255',
            'death_date'  => 'nullable|date',
            'bio'         => 'nullable|string',
            'photo'       => 'nullable|image|max:2048',
            'is_root'     => 'nullable|boolean',
        ]);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $data['family_id'] = $family->id;
        $data['is_root']   = $request->boolean('is_root');

        // Hanya boleh 1 root per keluarga
        if ($data['is_root']) {
            Person::where('family_id', $family->id)->update(['is_root' => false]);
        }

        $person = Person::create($data);

        // Jika ada child_id (mode tambah ayah/ibu dari tree)
        if ($request->filled('child_id')) {
            Relationship::create([
                'family_id' => $family->id,
                'parent_id' => $person->id,
                'child_id'  => $request->child_id,
                'type'      => 'parent_child',
            ]);
        }

        // Simpan relasi jika dipilih
        if ($request->filled('parent_id')) {
            foreach ($request->parent_id as $parentId) {
                Relationship::create([
                    'family_id' => $family->id,
                    'parent_id' => $parentId,
                    'child_id'  => $person->id,
                    'type'      => 'parent_child',
                ]);
            }
        }

        if ($request->filled('spouse_id')) {
            Relationship::create([
                'family_id'   => $family->id,
                'person1_id'  => $person->id,
                'person2_id'  => $request->spouse_id,
                'type'        => 'spouse',
                'married_date' => $request->married_date ?: null,
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Anggota berhasil ditambahkan.', 'node_id' => $person->id]);
        }
        return redirect()->route('family-admin.persons.index')->with('success', 'Anggota berhasil ditambahkan.');
    }

    public function edit(Person $person)
    {
        $this->authorizeFamily($person);
        $family  = $this->myFamily();
        $persons = Person::where('family_id', $family->id)
            ->where('id', '!=', $person->id)
            ->orderBy('name')->get();

        // Ambil relasi yang sudah ada
        $parentIds = Relationship::where('child_id', $person->id)
            ->where('type', 'parent_child')
            ->pluck('parent_id')->toArray();

        $spouseRel = Relationship::where('type', 'spouse')
            ->where(fn($q) => $q->where('person1_id', $person->id)
                ->orWhere('person2_id', $person->id))
            ->first();
        $spouseId = null;
        if ($spouseRel) {
            $spouseId = $spouseRel->person1_id == $person->id
                ? $spouseRel->person2_id
                : $spouseRel->person1_id;
        }

        return view('family-admin.persons.edit', compact('person', 'family', 'persons', 'parentIds', 'spouseId'));
    }

    public function update(Request $request, Person $person)
    {
        $this->authorizeFamily($person);
        $family = $this->myFamily();

        $data = $request->validate([
            'name'        => 'required|string|max:255',
            'gender'      => 'required|in:male,female',
            'birth_date'  => 'nullable|date',
            'birth_place' => 'nullable|string|max:255',
            'death_date'  => 'nullable|date',
            'bio'         => 'nullable|string',
            'photo'       => 'nullable|image|max:2048',
            'is_root'     => 'nullable|boolean',
        ]);

        if ($request->hasFile('photo')) {
            if ($person->photo) Storage::disk('public')->delete($person->photo);
            $data['photo'] = $request->file('photo')->store('photos', 'public');
        }

        $data['is_root'] = $request->boolean('is_root');
        if ($data['is_root']) {
            Person::where('family_id', $family->id)
                ->where('id', '!=', $person->id)
                ->update(['is_root' => false]);
        }

        $person->update($data);

        if ($request->expectsJson()) {
            return response()->json(['success' => true, 'message' => 'Data berhasil diperbarui.', 'node_id' => $person->id]);
        }
        return redirect()->route('family-admin.persons.index')->with('success', 'Data anggota berhasil diperbarui.');
    }

    public function destroy(Person $person)
    {
        if ($person->family_id !== auth()->user()->family_id) {
            abort(403, 'Anda tidak memiliki akses');
        }

        $name = $person->name;

        try {
            \DB::beginTransaction();

            // Hapus relasi spouse (karena method return Collection)
            foreach ($person->spouseRelationships() as $rel) {
                $rel->delete();
            }

            // Hapus relasi sebagai parent
            foreach ($person->parentRelationships() as $rel) {
                $rel->delete();
            }

            // Hapus relasi sebagai child (ini sudah benar)
            $person->childRelationships()->delete();

            // Hapus person itu sendiri
            $person->delete();

            \DB::commit();

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => true,
                    'message' => "Anggota '{$name}' berhasil dihapus beserta semua relasinya."
                ]);
            }

            return redirect()->back()->with('success', "Anggota '{$name}' berhasil dihapus.");
        } catch (\Exception $e) {
            \DB::rollBack();

            \Log::error('Delete Person Error: ' . $e->getMessage() .
                ' | Line: ' . $e->getLine() .
                ' | Person ID: ' . $person->id);

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Terjadi kesalahan: ' . $e->getMessage()
                ], 500);
            }

            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus.');
        }
    }

    public function getSpouses(Person $person)
    {
        $this->authorizeFamily($person);
        $family = $this->myFamily();

        $spouseRels = Relationship::where('family_id', $family->id)
            ->where('type', 'spouse')
            ->where(fn($q) => $q->where('person1_id', $person->id)
                ->orWhere('person2_id', $person->id))
            ->get();

        $spouses = $spouseRels->map(function ($rel) use ($person) {
            $spouseId = $rel->person1_id == $person->id ? $rel->person2_id : $rel->person1_id;
            $spouse   = Person::find($spouseId);
            return $spouse ? ['id' => $spouse->id, 'name' => $spouse->name, 'gender' => $spouse->gender] : null;
        })->filter()->values();

        return response()->json($spouses);
    }

    public function show(Person $person)
    {
        return redirect()->route('family-admin.persons.index');
    }

    private function authorizeFamily(Person $person)
    {
        if ($person->family_id !== auth()->user()->family_id) abort(403);
    }
}
