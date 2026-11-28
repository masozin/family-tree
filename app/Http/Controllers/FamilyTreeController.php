<?php

namespace App\Http\Controllers;

use App\Models\Family;
use App\Models\FamilyTreeTemplate;
use App\Models\Person;
use App\Models\Relationship;
use Illuminate\Http\Request;

class FamilyTreeController extends Controller
{
    // Template hanya boleh dikelola admin dari keluarga pemilik template itu.
    private function templateBukanMilikKeluargaSaya(FamilyTreeTemplate $template): bool
    {
        return (int) $template->family_id !== (int) auth()->user()->family_id;
    }

    private function tolakTemplate()
    {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
    }

    public function show(string $slug)
    {
        $family        = Family::where('slug', $slug)->firstOrFail();
        $persons       = Person::where('family_id', $family->id)->get();
        $relationships = Relationship::where('family_id', $family->id)->get();

        $nodes = $persons->map(fn($p) => [
            'id'          => $p->id,
            'name'        => $p->name,
            'gender'      => $p->gender,
            'birth_date'  => $p->birth_date?->format('d M Y'),
            'birth_place' => $p->birth_place,
            'death_date'  => $p->death_date?->format('d M Y'),
            'photo'       => $p->photo ? asset('storage/' . $p->photo) : null,
            'bio'         => $p->bio,
            'is_root'     => $p->is_root,
        ])->values();

        $links = $relationships->map(fn($r) => [
            'id'          => $r->id,
            'type'        => $r->type,
            'parent_id'   => $r->parent_id,
            'child_id'    => $r->child_id,
            'person1_id'  => $r->person1_id,
            'person2_id'  => $r->person2_id,
            'married_date' => $r->married_date?->format('d M Y'),
            'is_divorced' => $r->is_divorced,
        ])->values();

        $treeData = ['nodes' => $nodes, 'links' => $links];

        $isAdmin = auth()->check()
            && auth()->user()->family_id == $family->id
            && auth()->user()->hasRole('family_admin');

        // Semua persons untuk dropdown relasi di form
        $allPersons = $persons->map(fn($p) => [
            'id'     => $p->id,
            'name'   => $p->name,
            'gender' => $p->gender,
        ])->values();

        return view('public.tree', compact('family', 'treeData', 'isAdmin', 'allPersons'));
    }

    public function saveTemplate(Request $request, $familyId)
    {
        if ((int) $familyId !== (int) auth()->user()->family_id) {
            return $this->tolakTemplate();
        }

        $request->validate([
            'name' => 'required|string|max:100',
            'positions' => 'nullable|array'
        ]);

        // Update hanya boleh menyentuh template milik keluarga sendiri.
        if ($request->filled('template_id')) {
            $existing = FamilyTreeTemplate::find($request->template_id);
            if ($existing && $this->templateBukanMilikKeluargaSaya($existing)) {
                return $this->tolakTemplate();
            }
        }

        // Jika bawa template_id, berarti Update. Jika null, berarti Create Baru.
        $template = FamilyTreeTemplate::updateOrCreate(
            ['id' => $request->template_id, 'family_id' => $familyId],
            ['name' => $request->name, 'positions' => $request->positions ?? []]
        );

        return response()->json([
            'success' => true,
            'message' => 'Template berhasil disimpan!',
            'template' => $template
        ]);
    }

    public function setDefaultTemplate(Request $request, $templateId)
    {
        // 1. Cari template yang dimaksud
        $template = \App\Models\FamilyTreeTemplate::findOrFail($templateId);
        if ($this->templateBukanMilikKeluargaSaya($template)) {
            return $this->tolakTemplate();
        }
        $familyId = $template->family_id;

        // 2. Baca request dari Javascript (true untuk jadikan default, false untuk hapus)
        // Bawaan default-nya true jika request tidak mengirim field ini
        $wantsToBeDefault = $request->input('is_default', true);

        // 3. MATIKAN SEMUA default milik keluarga ini terlebih dahulu (Reset Total)
        \App\Models\FamilyTreeTemplate::where('family_id', $familyId)->update(['is_default' => false]);

        // 4. Proses sesuai keinginan
        if ($wantsToBeDefault) {
            $template->is_default = true;
            $template->save();
            $message = "Layout '{$template->name}' sekarang menjadi layout utama!";
        } else {
            // Jika minta di-hapus (false), kita biarkan semuanya mati (Otomatis D3 bekerja lagi)
            $message = "Status utama dihapus. Tampilan kembali ke susunan otomatis D3.";
        }

        return response()->json([
            'success' => true,
            'message' => $message
        ]);
    }

    public function deleteTemplate($templateId)
    {
        $template = FamilyTreeTemplate::findOrFail($templateId);
        if ($this->templateBukanMilikKeluargaSaya($template)) {
            return $this->tolakTemplate();
        }

        $template->delete();
        return response()->json(['success' => true, 'message' => 'Template dihapus!']);
    }
}
