@extends('super-admin.layouts.app')
@section('content')
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
        <div>
            <h1 style="font-size:20px;font-weight:600;color:#111827;margin:0 0 3px">Kelola Keluarga</h1>
            <p style="font-size:13px;color:#6b7280;margin:0">Buat dan kelola data keluarga</p>
        </div>
        <a href="{{ route('super-admin.families.create') }}"
            style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;background:#3B6D11;border-radius:8px;font-size:13px;font-weight:500;color:#C0DD97;text-decoration:none">
            <i class="ti ti-plus"></i> Tambah Keluarga
        </a>
    </div>

    <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:12px;overflow:hidden">
        <table style="width:100%;border-collapse:collapse;font-size:13px">
            <thead>
                <tr style="background:#f9fafb">
                    <th
                        style="padding:10px 20px;text-align:left;font-size:11px;font-weight:500;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em">
                        Nama Keluarga</th>
                    <th
                        style="padding:10px 20px;text-align:left;font-size:11px;font-weight:500;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em">
                        Anggota</th>
                    <th
                        style="padding:10px 20px;text-align:left;font-size:11px;font-weight:500;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em">
                        Admin</th>
                    <th
                        style="padding:10px 20px;text-align:left;font-size:11px;font-weight:500;color:#9ca3af;text-transform:uppercase;letter-spacing:0.05em">
                        Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($families as $family)
                    <tr style="border-top:0.5px solid #f3f4f6" onmouseover="this.style.background='#fafafa'"
                        onmouseout="this.style.background=''">
                        <td style="padding:13px 20px;font-weight:500;color:#111827">
                            <div style="display:flex;align-items:center;gap:10px">
                                <div
                                    style="width:32px;height:32px;background:#EAF3DE;border-radius:8px;display:flex;align-items:center;justify-content:center">
                                    <i class="ti ti-home-2" style="font-size:15px;color:#3B6D11"></i>
                                </div>
                                {{ $family->name }}
                            </div>
                        </td>
                        <td style="padding:13px 20px;color:#6b7280">{{ $family->persons_count }} anggota</td>
                        <td style="padding:13px 20px;color:#6b7280">{{ $family->users_count }} admin</td>
                        <td style="padding:13px 20px">
                            <div style="display:flex;gap:14px">
                                <a href="{{ route('super-admin.families.users.index', $family) }}"
                                    style="font-size:12px;color:#3B6D11;text-decoration:none;display:flex;align-items:center;gap:4px">
                                    <i class="ti ti-users" style="font-size:13px"></i> Kelola Admin
                                </a>
                                <a href="{{ route('super-admin.families.edit', $family) }}"
                                    style="font-size:12px;color:#854F0B;text-decoration:none;display:flex;align-items:center;gap:4px">
                                    <i class="ti ti-edit" style="font-size:13px"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('super-admin.families.destroy', $family) }}"
                                    onsubmit="return confirm('Hapus keluarga ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit"
                                        style="background:none;border:none;font-size:12px;color:#A32D2D;cursor:pointer;padding:0;display:flex;align-items:center;gap:4px">
                                        <i class="ti ti-trash" style="font-size:13px"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" style="padding:40px;text-align:center;color:#9ca3af;font-size:13px">Belum ada
                            keluarga.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <div style="padding:14px 20px;border-top:0.5px solid #f3f4f6">{{ $families->links() }}</div>
    </div>
@endsection
