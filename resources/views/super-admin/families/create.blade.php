@extends('super-admin.layouts.app')
@section('content')
    <div class="max-w-lg">
        <h2 class="text-2xl font-bold text-gray-800 mb-6">Tambah Keluarga</h2>
        <div class="bg-white rounded-xl shadow p-6">
            <form method="POST" action="{{ route('super-admin.families.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Keluarga</label>
                    <input type="text" name="name" value="{{ old('name') }}" required
                        class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none
                    @error('name') border-red-400 @enderror">
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi (opsional)</label>
                    <textarea name="description" rows="3"
                        class="w-full border rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 outline-none">{{ old('description') }}</textarea>
                </div>
                <div class="flex gap-3">
                    <button type="submit"
                        class="bg-indigo-600 text-white px-6 py-2 rounded-lg text-sm hover:bg-indigo-700">
                        Simpan
                    </button>
                    <a href="{{ route('super-admin.families.index') }}"
                        class="px-6 py-2 rounded-lg text-sm border hover:bg-gray-50">Batal</a>
                </div>
            </form>
        </div>
    </div>
@endsection
