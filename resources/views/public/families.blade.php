<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Silsilah Keluarga</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('image/favicon.ico') }}">
    @vite(['resources/css/app.css'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gradient-to-br from-emerald-50 to-teal-100 min-h-screen">

    <div class="max-w-2xl mx-auto px-4 py-16">
        <div class="text-center mb-12">
            <div class="text-6xl mb-4">🌳</div>
            <h1 class="text-4xl font-bold text-gray-800 mb-3">Silsilah Keluarga</h1>
            <p class="text-gray-500 text-lg">Jelajahi pohon silsilah keluarga</p>
        </div>

        <div class="grid gap-4">
            @forelse($families as $family)
                <a href="{{ route('families.show', $family->slug) }}"
                    class="bg-white rounded-2xl shadow-sm hover:shadow-md transition-all p-6
                  flex items-center justify-between group border border-transparent hover:border-emerald-200">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 bg-emerald-100 rounded-full flex items-center justify-center text-2xl">🏡
                        </div>
                        <div>
                            <h2 class="text-lg font-semibold text-gray-800 group-hover:text-emerald-600 transition">
                                {{ $family->name }}
                            </h2>
                            <p class="text-sm text-gray-400">{{ $family->persons_count }} anggota terdaftar</p>
                        </div>
                    </div>
                    <div class="text-emerald-400 group-hover:translate-x-1 transition-transform text-xl">→</div>
                </a>
            @empty
                <div class="text-center py-16 text-gray-400">
                    <div class="text-5xl mb-4">🌱</div>
                    <p>Belum ada keluarga yang terdaftar.</p>
                </div>
            @endforelse
        </div>

        @auth
            <div class="mt-8 text-center">
                @if (auth()->user()->hasRole('super_admin'))
                    <a href="{{ route('super-admin.dashboard') }}" class="text-sm text-emerald-600 hover:underline">
                        → Masuk ke Super Admin Panel
                    </a>
                @elseif(auth()->user()->hasRole('family_admin'))
                    <a href="{{ route('family-admin.dashboard') }}" class="text-sm text-emerald-600 hover:underline">
                        → Masuk ke Panel Admin Keluarga
                    </a>
                @endif
            </div>
        @else
            <div class="mt-8 text-center">
                <a href="{{ route('login') }}" class="text-sm text-gray-400 hover:text-gray-600">Login sebagai admin</a>
            </div>
        @endauth
    </div>

</body>

</html>
