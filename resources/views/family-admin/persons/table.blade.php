<table class="w-full text-sm text-left text-gray-500 whitespace-nowrap">
    <thead class="text-xs text-gray-700 uppercase bg-gray-50/70 border-b border-gray-100">
        <tr>
            <th class="px-6 py-4 font-semibold">
                <button data-sort="name"
                    class="sort-btn flex items-center gap-1.5 hover:text-emerald-600 transition-colors">
                    Anggota <span class="sort-icon text-gray-400 text-[10px]">↕</span>
                </button>
            </th>
            <th class="px-6 py-4 font-semibold">
                <button data-sort="gender"
                    class="sort-btn flex items-center gap-1.5 hover:text-emerald-600 transition-colors">
                    JK <span class="sort-icon text-gray-400 text-[10px]">↕</span>
                </button>
            </th>
            <th class="px-6 py-4 font-semibold">
                <button data-sort="birth_place"
                    class="sort-btn flex items-center gap-1.5 hover:text-emerald-600 transition-colors">
                    Tempat Lahir <span class="sort-icon text-gray-400 text-[10px]">↕</span>
                </button>
            </th>
            <th class="px-6 py-4 font-semibold">
                <button data-sort="birth_date"
                    class="sort-btn flex items-center gap-1.5 hover:text-emerald-600 transition-colors">
                    Tanggal Lahir <span class="sort-icon text-gray-400 text-[10px]">↕</span>
                </button>
            </th>
            <th class="px-6 py-4 font-semibold">
                <button data-sort="bio"
                    class="sort-btn flex items-center gap-1.5 hover:text-emerald-600 transition-colors">
                    Biografi <span class="sort-icon text-gray-400 text-[10px]">↕</span>
                </button>
            </th>
            <th class="px-6 py-4 font-semibold text-gray-600">Status</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-100 bg-white">
        @forelse($persons as $person)
            <tr class="hover:bg-gray-50/80 transition-colors group">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-3">
                        @if ($person->photo)
                            <img src="{{ asset('storage/' . $person->photo) }}"
                                class="w-10 h-10 rounded-full object-cover ring-2 ring-gray-100 group-hover:ring-emerald-50 text-xs">
                        @else
                            <div
                                class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-lg shadow-inner">
                                {{ $person->gender === 'male' ? '👨' : '👩' }}
                            </div>
                        @endif
                        <div>
                            <p class="font-medium text-gray-950 group-hover:text-emerald-700 transition-colors">
                                {{ $person->name }}</p>
                            @if ($person->is_root)
                                <span
                                    class="inline-flex items-center mt-0.5 px-2 py-0.5 text-[10px] font-medium bg-amber-50 text-amber-700 border border-amber-200/60 rounded-md">Kepala
                                    Keluarga</span>
                            @endif
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4 text-gray-600 font-medium text-xs">
                    {{ $person->gender === 'male' ? 'Laki-laki' : 'Perempuan' }}</td>
                <td class="px-6 py-4 text-gray-600">{{ $person->birth_place ?? '-' }}</td>
                <td class="px-6 py-4 text-gray-600">
                    {{ $person->birth_date ? $person->birth_date->format('d M Y') : '-' }}</td>
                <td class="px-6 py-4 text-gray-500 max-w-xs truncate font-normal" title="{{ $person->bio }}">
                    {{ $person->bio ?? '-' }}</td>
                <td class="px-6 py-4">
                    @if ($person->death_date)
                        <span
                            class="inline-flex items-center px-2.5 py-1 text-xs font-medium bg-zinc-100 text-zinc-700 rounded-full border border-zinc-200/50">Wafat</span>
                    @else
                        <span
                            class="inline-flex items-center px-2.5 py-1 text-xs font-medium bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200/50">Hidup</span>
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6" class="px-6 py-12 text-center text-gray-400 font-medium">
                    <div class="flex flex-col items-center justify-center gap-2">
                        <span class="text-2xl">🍃</span>
                        <p>Anggota keluarga tidak ditemukan.</p>
                    </div>
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<!-- Pagination (Target Selektor AJAX) -->
<div class="ajax-pagination px-6 py-4 border-t border-gray-100">
    {{ $persons->links() }}
</div>
