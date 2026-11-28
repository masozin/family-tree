@extends('family-admin.layouts.app')
@section('content')
    @php
        $generasi = 0;
        if ($totalPersons > 0) {
            $generasi = \App\Models\Relationship::where('family_id', auth()->user()->family_id)
                ->where('type', 'parent_child')
                ->count();
            $generasi = $generasi > 0 ? floor(log($totalPersons, 2)) + 1 : 1;
        }
    @endphp

    <div style="margin-bottom:24px">
        <h1 style="font-size:20px;font-weight:600;color:#111827;margin:0 0 3px">Dashboard</h1>
        <p style="font-size:13px;color:#6b7280;margin:0">Kelola silsilah keluarga {{ $family->name }}</p>
    </div>

    {{-- Stat Cards --}}
    <div style="display:grid;grid-template-columns:repeat(3,1fr);gap:14px;margin-bottom:24px">
        <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:12px;padding:18px 20px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <p
                    style="font-size:11px;font-weight:500;color:#9ca3af;margin:0;text-transform:uppercase;letter-spacing:0.05em">
                    Anggota</p>
                <div
                    style="width:34px;height:34px;background:#E1F5EE;border-radius:8px;display:flex;align-items:center;justify-content:center">
                    <i class="ti ti-users" style="font-size:17px;color:#0F6E56"></i>
                </div>
            </div>
            <p style="font-size:28px;font-weight:700;color:#111827;margin:0 0 3px;line-height:1">{{ $totalPersons }}</p>
            <p style="font-size:12px;color:#9ca3af;margin:0">orang terdaftar</p>
        </div>

        <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:12px;padding:18px 20px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <p
                    style="font-size:11px;font-weight:500;color:#9ca3af;margin:0;text-transform:uppercase;letter-spacing:0.05em">
                    Relasi</p>
                <div
                    style="width:34px;height:34px;background:#E6F1FB;border-radius:8px;display:flex;align-items:center;justify-content:center">
                    <i class="ti ti-git-branch" style="font-size:17px;color:#185FA5"></i>
                </div>
            </div>
            <p style="font-size:28px;font-weight:700;color:#111827;margin:0 0 3px;line-height:1">{{ $totalRelasi }}</p>
            <p style="font-size:12px;color:#9ca3af;margin:0">hubungan tercatat</p>
        </div>

        <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:12px;padding:18px 20px">
            <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:12px">
                <p
                    style="font-size:11px;font-weight:500;color:#9ca3af;margin:0;text-transform:uppercase;letter-spacing:0.05em">
                    Generasi</p>
                <div
                    style="width:34px;height:34px;background:#FAEEDA;border-radius:8px;display:flex;align-items:center;justify-content:center">
                    <i class="ti ti-stack-middle" style="font-size:17px;color:#854F0B"></i>
                </div>
            </div>
            <p style="font-size:28px;font-weight:700;color:#111827;margin:0 0 3px;line-height:1">{{ $generasi }}</p>
            <p style="font-size:12px;color:#9ca3af;margin:0">estimasi generasi</p>
        </div>
    </div>

    {{-- 2 Column Grid --}}
    <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px">

        {{-- Anggota Terbaru --}}
        <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:12px;overflow:hidden">
            <div
                style="padding:14px 18px;border-bottom:0.5px solid #f3f4f6;display:flex;align-items:center;justify-content:space-between">
                <p style="font-size:14px;font-weight:600;color:#111827;margin:0">Anggota terbaru</p>
                <a href="{{ route('family-admin.persons.index') }}"
                    style="font-size:12px;color:#0F6E56;text-decoration:none">Lihat semua →</a>
            </div>

            @forelse($recentPersons as $person)
                <div style="display:flex;align-items:center;gap:12px;padding:11px 18px;border-top:0.5px solid #f9fafb">
                    @if ($person->photo)
                        <img src="{{ asset('storage/' . $person->photo) }}"
                            style="width:36px;height:36px;border-radius:50%;object-fit:cover;flex-shrink:0">
                    @else
                        <div
                            style="width:36px;height:36px;border-radius:50%;background:{{ $person->gender === 'male' ? '#E6F1FB' : '#FBEAF0' }};display:flex;align-items:center;justify-content:center;font-size:17px;flex-shrink:0">
                            {{ $person->gender === 'male' ? '👨' : '👩' }}
                        </div>
                    @endif
                    <div style="flex:1;min-width:0">
                        <p
                            style="font-size:13px;font-weight:500;color:#111827;margin:0;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                            {{ $person->name }}</p>
                        <p style="font-size:11px;color:#9ca3af;margin:0">
                            {{ $person->birth_place ?? '-' }}{{ $person->birth_date ? ', ' . $person->birth_date->format('d M Y') : '' }}
                        </p>
                    </div>
                    <span
                        style="font-size:10px;padding:2px 8px;border-radius:999px;background:{{ $person->gender === 'male' ? '#E6F1FB' : '#FBEAF0' }};color:{{ $person->gender === 'male' ? '#185FA5' : '#993556' }};flex-shrink:0">
                        {{ $person->gender === 'male' ? 'L' : 'P' }}
                    </span>
                </div>
            @empty
                <div style="padding:30px;text-align:center;color:#9ca3af;font-size:13px">
                    <i class="ti ti-users" style="font-size:28px;display:block;margin-bottom:8px;color:#d1d5db"></i>
                    Belum ada anggota
                </div>
            @endforelse

            <a href="{{ route('family-admin.persons.create') }}"
                style="display:flex;align-items:center;justify-content:center;gap:6px;margin:12px 16px;padding:9px;border:0.5px dashed #9FE1CB;border-radius:8px;font-size:12px;color:#0F6E56;text-decoration:none;transition:background 0.15s"
                onmouseover="this.style.background='#E1F5EE'" onmouseout="this.style.background=''">
                <i class="ti ti-plus" style="font-size:14px"></i> Tambah anggota baru
            </a>
        </div>

        {{-- Aksi Cepat --}}
        <div style="background:#fff;border:0.5px solid #e5e7eb;border-radius:12px;overflow:hidden">
            <div style="padding:14px 18px;border-bottom:0.5px solid #f3f4f6">
                <p style="font-size:14px;font-weight:600;color:#111827;margin:0">Aksi cepat</p>
            </div>

            <a href="{{ route('family-admin.persons.create') }}"
                style="display:flex;align-items:center;gap:14px;padding:14px 18px;border-top:0.5px solid #f9fafb;text-decoration:none;transition:background 0.15s"
                onmouseover="this.style.background='#fafafa'" onmouseout="this.style.background=''">
                <div
                    style="width:36px;height:36px;background:#EAF3DE;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="ti ti-user-plus" style="font-size:18px;color:#3B6D11"></i>
                </div>
                <div>
                    <p style="font-size:13px;font-weight:500;color:#111827;margin:0">Tambah anggota</p>
                    <p style="font-size:11px;color:#9ca3af;margin:2px 0 0">Input data dan relasi baru</p>
                </div>
                <i class="ti ti-chevron-right" style="font-size:15px;color:#d1d5db;margin-left:auto"></i>
            </a>

            <a href="{{ route('families.show', $family->slug) }}" target="_blank"
                style="display:flex;align-items:center;gap:14px;padding:14px 18px;border-top:0.5px solid #f9fafb;text-decoration:none;transition:background 0.15s"
                onmouseover="this.style.background='#fafafa'" onmouseout="this.style.background=''">
                <div
                    style="width:36px;height:36px;background:#E6F1FB;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="ti ti-trees" style="font-size:18px;color:#185FA5"></i>
                </div>
                <div>
                    <p style="font-size:13px;font-weight:500;color:#111827;margin:0">Lihat pohon keluarga</p>
                    <p style="font-size:11px;color:#9ca3af;margin:2px 0 0">Buka visualisasi interaktif</p>
                </div>
                <i class="ti ti-chevron-right" style="font-size:15px;color:#d1d5db;margin-left:auto"></i>
            </a>

            <a href="{{ route('family-admin.persons.index') }}"
                style="display:flex;align-items:center;gap:14px;padding:14px 18px;border-top:0.5px solid #f9fafb;text-decoration:none;transition:background 0.15s"
                onmouseover="this.style.background='#fafafa'" onmouseout="this.style.background=''">
                <div
                    style="width:36px;height:36px;background:#FAEEDA;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="ti ti-list-search" style="font-size:18px;color:#854F0B"></i>
                </div>
                <div>
                    <p style="font-size:13px;font-weight:500;color:#111827;margin:0">Kelola anggota</p>
                    <p style="font-size:11px;color:#9ca3af;margin:2px 0 0">Edit, hapus, dan atur relasi</p>
                </div>
                <i class="ti ti-chevron-right" style="font-size:15px;color:#d1d5db;margin-left:auto"></i>
            </a>

            <a href="{{ route('family-admin.persons.index') }}"
                style="display:flex;align-items:center;gap:14px;padding:14px 18px;border-top:0.5px solid #f9fafb;text-decoration:none;transition:background 0.15s"
                onmouseover="this.style.background='#fafafa'" onmouseout="this.style.background=''">
                <div
                    style="width:36px;height:36px;background:#FBEAF0;border-radius:9px;display:flex;align-items:center;justify-content:center;flex-shrink:0">
                    <i class="ti ti-search" style="font-size:18px;color:#993556"></i>
                </div>
                <div>
                    <p style="font-size:13px;font-weight:500;color:#111827;margin:0">Cari anggota</p>
                    <p style="font-size:11px;color:#9ca3af;margin:2px 0 0">Temukan berdasarkan nama</p>
                </div>
                <i class="ti ti-chevron-right" style="font-size:15px;color:#d1d5db;margin-left:auto"></i>
            </a>
        </div>
    </div>
@endsection
