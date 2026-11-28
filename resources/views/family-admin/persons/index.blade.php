@extends('family-admin.layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto space-y-6 p-4 md:p-6">
        <!-- Header -->
        <div
            class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 border-b border-gray-100 pb-5">
            <div>
                <h2 class="text-2xl font-bold tracking-tight text-gray-900">Manajemen Keluarga</h2>
                <p class="text-sm text-gray-500 mt-1">Kelola, cari, dan urutkan daftar anggota keluarga Anda dengan mudah.
                </p>
            </div>

            <div class="flex items-center gap-3 w-full sm:w-auto">
                <div class="relative w-full sm:w-72 group">
                    <input type="text" id="ajax-search" value="{{ request('search') }}"
                        placeholder="Cari nama, bio, tempat lahir..."
                        class="w-full pl-10 pr-4 py-2 text-sm bg-white border border-gray-200 rounded-xl focus:outline-none focus:ring-2 focus:ring-emerald-500/20 focus:border-emerald-500 transition-all placeholder:text-gray-400">

                    <div
                        class="absolute left-3.5 top-2.5 text-gray-400 group-focus-within:text-emerald-500 transition-colors">
                        <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <circle cx="11" cy="11" r="8" />
                            <path d="m21 21-4.3-4.3" />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Table Container -->
        <div class="bg-white rounded-2xl border border-gray-100 shadow-sm shadow-gray-100/40 overflow-hidden relative">
            <!-- Loader -->
            <div id="table-loader"
                class="absolute inset-0 bg-white/70 backdrop-blur-[2px] z-10 flex flex-col items-center justify-center gap-2 opacity-0 pointer-events-none transition-opacity duration-200">
                <div class="w-8 h-8 border-3 border-emerald-600 border-t-transparent rounded-full animate-spin"></div>
                <span class="text-xs font-medium text-gray-500 tracking-wide">Memperbarui data...</span>
            </div>

            <div id="table-container" class="overflow-x-auto">
                @include('family-admin.persons.table') {{-- tetap pakai partial agar clean --}}
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const container = document.getElementById('table-container');
            const searchInput = document.getElementById('ajax-search');
            const loader = document.getElementById('table-loader');

            let currentSort = '{{ request('sort_by', 'name') }}';
            let currentOrder = '{{ request('order', 'asc') }}';
            let searchTimeout;

            function updateTable(page = 1) {
                loader.classList.remove('opacity-0', 'pointer-events-none');

                const params = new URLSearchParams({
                    search: searchInput.value.trim(),
                    sort_by: currentSort,
                    order: currentOrder,
                    page: page
                });

                fetch(`${window.location.pathname}?${params.toString()}`, {
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest',
                            'Accept': 'application/json'
                        }
                    })
                    .then(res => {
                        if (!res.ok) throw new Error('Network error');
                        return res.json();
                    })
                    .then(data => {
                        container.innerHTML = data.html;
                        window.history.pushState({}, '', `${window.location.pathname}?${params.toString()}`);
                    })
                    .catch(err => {
                        console.error('Gagal memuat data:', err);
                        container.innerHTML =
                            `<div class="p-8 text-center text-red-500">Gagal memuat data. Silakan refresh halaman.</div>`;
                    })
                    .finally(() => {
                        loader.classList.add('opacity-0', 'pointer-events-none');
                    });
            }

            // Search dengan debounce
            searchInput.addEventListener('input', () => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => updateTable(1), 450);
            });

            // Sorting
            container.addEventListener('click', function(e) {
                const sortBtn = e.target.closest('.sort-btn');
                if (sortBtn) {
                    e.preventDefault();
                    const field = sortBtn.dataset.sort;

                    if (currentSort === field) {
                        currentOrder = currentOrder === 'asc' ? 'desc' : 'asc';
                    } else {
                        currentSort = field;
                        currentOrder = 'asc';
                    }
                    updateTable(1);
                }
            });

            // Pagination
            container.addEventListener('click', function(e) {
                const link = e.target.closest('.ajax-pagination a');
                if (link) {
                    e.preventDefault();
                    const url = new URL(link.href);
                    const page = url.searchParams.get('page') || 1;
                    updateTable(page);
                    container.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });

            // Initial state
            window.history.replaceState({}, '', window.location.href);
        });
    </script>
@endsection
