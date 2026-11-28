<?php

namespace App\Http\Controllers\FamilyAdmin;

use App\Http\Controllers\Controller;
use App\Models\Relationship;
use Illuminate\Http\Request;

class RelationshipController extends Controller
{
    public function store() {}

    public function destroy(Relationship $relationship)
    {
        if ($relationship->family_id !== auth()->user()->family_id) abort(403);
        $relationship->delete();
        return back()->with('success', 'Relasi berhasil dihapus.');
    }

    public function toggleDivorce(Relationship $relationship)
    {
        if ($relationship->family_id !== auth()->user()->family_id) abort(403);
        $relationship->update(['is_divorced' => !$relationship->is_divorced]);
        return response()->json([
            'success'     => true,
            'is_divorced' => $relationship->is_divorced,
            'message'     => $relationship->is_divorced ? 'Ditandai sebagai cerai.' : 'Tanda cerai dihapus.',
        ]);
    }

    public function updateMarriageDate(Request $request, Relationship $relationship)
    {
        // 1. Cek Otorisasi (pastikan data ini milik keluarga user yang sedang login)
        if ($relationship->family_id !== auth()->user()->family_id) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        // 2. Validasi Input (tanggal boleh kosong jika direset, tapi kalau diisi harus format tanggal yang valid)
        $request->validate([
            'married_date' => 'nullable|date',
        ]);

        // 3. Update Data
        $relationship->update([
            'married_date' => $request->married_date
        ]);

        // 4. Kirim Balikan JSON
        return response()->json([
            'success' => true,
            'message' => 'Tanggal pernikahan berhasil diperbarui.'
        ]);
    }
}
