@extends('super-admin.layouts.app')

@section('content')
    <h2 class="text-2xl font-bold text-gray-800 mb-6">Dashboard</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
        <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4">
            <div class="bg-indigo-100 text-indigo-600 text-3xl p-4 rounded-full">🏠</div>
            <div>
                <p class="text-sm text-gray-500">Total Keluarga</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalFamilies }}</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow p-6 flex items-center gap-4">
            <div class="bg-green-100 text-green-600 text-3xl p-4 rounded-full">👤</div>
            <div>
                <p class="text-sm text-gray-500">Total Admin Keluarga</p>
                <p class="text-3xl font-bold text-gray-800">{{ $totalAdmins }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-xl shadow">
        <div class="px-6 py-4 border-b flex items-center justify-between">
            <h3 class="font-semibold text-gray-700">Daftar Keluarga</h3>
            <a href="{{ route('super-admin.families.create') }}"
                class="bg-indigo-600 text-white text-sm px-4 py-2 rounded-lg hover:bg-indigo-700">
                + Tambah Keluarga
            </a>
        </div>
        <div class="divide-y">
            @forelse($families as $family)
                <div class="px-6 py-4 flex items-center justify-between">
                    <div>
                        <p class="font-medium text-gray-800">{{ $family->name }}</p>
                        <p class="text-sm text-gray-400">{{ $family->persons_count }} anggota</p>
                    </div>
                    <div class="flex gap-2">
                        <a href="{{ route('families.show', $family->slug) }}" target="_blank"
                            class="text-sm text-indigo-600 hover:underline">Lihat Pohon</a>
                        <a href="{{ route('super-admin.families.users.index', $family) }}"
                            class="text-sm text-green-600 hover:underline">Admin</a>
                        <a href="{{ route('super-admin.families.edit', $family) }}"
                            class="text-sm text-yellow-600 hover:underline">Edit</a>
                    </div>
                </div>
            @empty
                <p class="px-6 py-8 text-center text-gray-400">Belum ada keluarga. Buat yang pertama!</p>
            @endforelse
        </div>
    </div>
@endsection
