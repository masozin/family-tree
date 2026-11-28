@extends('super-admin.layouts.app')
@section('content')
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:24px">
        <div>
            <h1 style="font-size:20px;font-weight:600;color:#111827;margin:0 0 3px">Dashboard</h1>
            <p style="font-size:13px;color:#6b7280;margin:0">Selamat datang, {{ auth()->user()->name }}</p>
        </div>
        <a href="{{ route('super-admin.families.create') }}"
            style="display:inline-flex;align-items:center;gap:6px;padding:9px 16px;background:#3B6D11;border-radius:8px;font-size:13px;font-weight:500;color:#C0DD97;text-decoration:none;transition:background 0.15s"
            onmouseover="this.style.background='#27500A'" onmouseout="this.style.background='#3B6D11'">
            <i class="ti ti-plus"></i> Tambah Keluarga
        </a>
    </div>

    {{-- Stat Cards --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px">
        @php
            $totalPersons = \App\Models\Person::count();
        @endphp
        <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:12px;padding:18px 20px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <p
                    style="font-size:11px;font-weight:500;color:#9ca3af;margin:0;text-transform:uppercase;letter-spacing:0.05em">
                    Total Keluarga</p>
                <div
                    style="width:34px;height:34px;background:#EAF3DE;border-radius:8px;display:flex;align-items:center;justify-content:center">
                    <i class="ti ti-home-2" style="font-size:17px;color:#3B6D11"></i>
                </div>
            </div>
            <p style="font-size:28px;font-weight:700;color:#111827;margin:0 0 3px;line-height:1">{{ $totalFamilies }}</p>
            <p style="font-size:12px;color:#9ca3af;margin:0">keluarga terdaftar</p>
        </div>

        <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:12px;padding:18px 20px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <p
                    style="font-size:11px;font-weight:500;color:#9ca3af;margin:0;text-transform:uppercase;letter-spacing:0.05em">
                    Admin Keluarga</p>
                <div
                    style="width:34px;height:34px;background:#E6F1FB;border-radius:8px;display:flex;align-items:center;justify-content:center">
                    <i class="ti ti-users" style="font-size:17px;color:#185FA5"></i>
                </div>
            </div>
            <p style="font-size:28px;font-weight:700;color:#111827;margin:0 0 3px;line-height:1">{{ $totalAdmins }}</p>
            <p style="font-size:12px;color:#9ca3af;margin:0">user aktif</p>
        </div>

        <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:12px;padding:18px 20px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <p
                    style="font-size:11px;font-weight:500;color:#9ca3af;margin:0;text-transform:uppercase;letter-spacing:0.05em">
                    Total Anggota</p>
                <div
                    style="width:34px;height:34px;background:#FAEEDA;border-radius:8px;display:flex;align-items:center;justify-content:center">
                    <i class="ti ti-user-circle" style="font-size:17px;color:#854F0B"></i>
                </div>
            </div>
            <p style="font-size:28px;font-weight:700;color:#111827;margin:0 0 3px;line-height:1">{{ $totalPersons }}</p>
            <p style="font-size:12px;color:#9ca3af;margin:0">dari semua keluarga</p>
        </div>
    </div>

    {{-- Tabel Keluarga --}}
    <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:12px;overflow:hidden">
        <div
            style="padding:16px 20px;border-bottom:0.5px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between">
            <p style="font-size:14px;font-weight:600;color:#111827;margin:0">Daftar Keluarga</p>
            <span style="font-size:12px;color:#9ca3af">{{ $families->count() }} keluarga</span>
        </div>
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
                        <td style="padding:13px 20px">
                            <div style="display:flex;align-items:center;gap:10px">
                                <div
                                    style="width:8px;height:8px;border-radius:50%;background:{{ $family->persons_count > 0 ? '#3B6D11' : '#d1d5db' }}">
                                </div>
                                <span style="font-weight:500;color:#111827">{{ $family->name }}</span>
                            </div>
                        </td>
                        <td style="padding:13px 20px;color:#6b7280">{{ $family->persons_count }}</td>
                        <td style="padding:13px 20px;color:#6b7280">{{ $family->users_count }}</td>
                        <td style="padding:13px 20px">
                            <div style="display:flex;gap:14px">
                                <a href="{{ route('families.show', $family->slug) }}" target="_blank"
                                    style="font-size:12px;color:#185FA5;text-decoration:none;display:flex;align-items:center;gap:4px">
                                    <i class="ti ti-trees" style="font-size:13px"></i> Pohon
                                </a>
                                <a href="{{ route('super-admin.families.users.index', $family) }}"
                                    style="font-size:12px;color:#3B6D11;text-decoration:none;display:flex;align-items:center;gap:4px">
                                    <i class="ti ti-users" style="font-size:13px"></i> Admin
                                </a>
                                <a href="{{ route('super-admin.families.edit', $family) }}"
                                    style="font-size:12px;color:#854F0B;text-decoration:none;display:flex;align-items:center;gap:4px">
                                    <i class="ti ti-edit" style="font-size:13px"></i> Edit
                                </a>
                                <form method="POST" action="{{ route('super-admin.families.destroy', $family) }}"
                                    onsubmit="return confirm('Hapus keluarga {{ $family->name }}?')">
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
                        <td colspan="4" style="padding:40px;text-align:center;color:#9ca3af;font-size:13px">
                            <i class="ti ti-mood-empty" style="font-size:32px;display:block;margin-bottom:8px"></i>
                            Belum ada keluarga. Buat yang pertama!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
