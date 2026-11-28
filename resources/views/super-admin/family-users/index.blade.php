@extends('super-admin.layouts.app')
@section('content')
    <div class="flex items-center justify-between mb-6">
        <div>
            <h2 class="text-2xl font-bold text-gray-800">Admin Keluarga: {{ $family->name }}</h2>
            <p class="text-sm text-gray-500 mt-1">Kelola user yang bisa mengelola silsilah keluarga ini</p>
        </div>
        <a href="{{ route('super-admin.families.users.create', $family) }}"
            class="bg-indigo-600 text-white px-4 py-2 rounded-lg text-sm hover:bg-indigo-700">
            + Tambah Admin
        </a>
    </div>

    <div class="bg-white rounded-xl shadow overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs">
                <tr>
                    <th class="px-6 py-3 text-left">Nama</th>
                    <th class="px-6 py-3 text-left">Email</th>
                    <th class="px-6 py-3 text-left">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4 font-medium text-gray-800">{{ $user->name }}</td>
                        <td class="px-6 py-4 text-gray-500">{{ $user->email }}</td>
                        <td class="px-6 py-4">
                            <form method="POST" action="{{ route('super-admin.users.destroy', $user) }}"
                                onsubmit="return confirm('Hapus admin ini?')">
                                @csrf @method('DELETE')
                                <button class="text-red-500 hover:underline text-sm">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="px-6 py-8 text-center text-gray-400">Belum ada admin untuk keluarga ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <a href="{{ route('super-admin.families.index') }}" class="inline-block mt-4 text-sm text-indigo-600 hover:underline">
        ← Kembali ke daftar keluarga
    </a>
@endsection
