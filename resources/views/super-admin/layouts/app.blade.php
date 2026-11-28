<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="{{ asset('image/favicon.ico') }}">
    <title>Super Admin – Keluargaku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            margin: 0;
            background: #f4f6f8;
        }

        .sidebar {
            width: 220px;
            min-height: 100vh;
            background: #1a1f2e;
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
        }

        .main-content {
            margin-left: 220px;
            min-height: 100vh;
            padding: 28px 32px;
        }

        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 10px;
            border-radius: 8px;
            font-size: 13px;
            color: rgba(255, 255, 255, 0.5);
            margin-bottom: 2px;
            text-decoration: none;
            transition: all 0.15s;
        }

        .nav-item:hover {
            color: rgba(255, 255, 255, 0.8);
            background: rgba(255, 255, 255, 0.06);
        }

        .nav-item.active {
            background: rgba(99, 153, 34, 0.25);
            color: #97c459;
        }

        .nav-item i {
            font-size: 16px;
        }

        /* Style untuk footer modern */
        .fa-footer {
            margin-top: 20px;
            text-align: right;
            font-size: 12px;
            color: #0f2318;
            opacity: 0.5;
            font-weight: 500;
            letter-spacing: 0.025em;
            border-top: 1px solid rgba(15, 35, 24, 0.06);
            padding-top: 16px;
        }
    </style>
</head>

<body>

    <aside class="sidebar">
        <div style="padding: 20px 18px 16px; border-bottom: 0.5px solid rgba(255,255,255,0.08)">
            <div style="display:flex;align-items:center;gap:10px;">

                <img src="{{ asset('image/logo2.png') }}" alt="Logo Keluargaku"
                    style="height:50px;width:auto;display:block">

                <div style="display:flex;flex-direction:column;justify-content:center;">
                    <span style="font-size:16px;font-weight:600;color:#fff;line-height:1">
                        Keluargaku
                    </span>

                    <p style="font-size:11px;color:#5DCAA5;margin:4px 0 0">
                        Super Admin Pane
                    </p>
                </div>

            </div>
        </div>

        <nav style="padding: 12px 10px; flex: 1;">
            <a href="{{ route('super-admin.dashboard') }}"
                class="nav-item {{ request()->routeIs('super-admin.dashboard') ? 'active' : '' }}">
                <i class="ti ti-layout-dashboard"></i> Dashboard
            </a>
            <a href="{{ route('super-admin.families.index') }}"
                class="nav-item {{ request()->routeIs('super-admin.families.*') ? 'active' : '' }}">
                <i class="ti ti-home-2"></i> Kelola Keluarga
            </a>
            <a href="{{ route('super-admin.families.list') }}" target="_blank" class="nav-item">
                <i class="ti ti-world"></i> Halaman Publik
            </a>
        </nav>

        <div style="padding: 14px 18px; border-top: 0.5px solid rgba(255,255,255,0.08)">
            <div style="display:flex;align-items:center;gap:10px;margin-bottom:10px">
                <div
                    style="width:30px;height:30px;border-radius:50%;background:#3B6D11;display:flex;align-items:center;justify-content:center;font-size:11px;font-weight:600;color:#C0DD97;flex-shrink:0">
                    {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                </div>
                <div>
                    <p style="font-size:12px;color:rgba(255,255,255,0.65);margin:0">{{ auth()->user()->name }}</p>
                    <p style="font-size:10px;color:rgba(255,255,255,0.3);margin:0">Super Admin</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    style="width:100%;display:flex;align-items:center;gap:8px;padding:7px 10px;background:rgba(255,255,255,0.05);border:none;border-radius:8px;color:rgba(255,255,255,0.45);font-size:12px;cursor:pointer;transition:all 0.15s"
                    onmouseover="this.style.background='rgba(255,255,255,0.1)'"
                    onmouseout="this.style.background='rgba(255,255,255,0.05)'">
                    <i class="ti ti-logout" style="font-size:14px"></i> Logout
                </button>
            </form>
        </div>
    </aside>

    <main class="main-content">
        @if (session('success'))
            <div
                style="display:flex;align-items:center;gap:10px;background:#EAF3DE;border:0.5px solid #C0DD97;color:#27500A;padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:20px">
                <i class="ti ti-circle-check" style="font-size:16px;color:#3B6D11"></i>
                {{ session('success') }}
            </div>
        @endif
        @if ($errors->any())
            <div
                style="background:#FCEBEB;border:0.5px solid #F7C1C1;color:#501313;padding:12px 16px;border-radius:10px;font-size:13px;margin-bottom:20px">
                @foreach ($errors->all() as $e)
                    <div>• {{ $e }}</div>
                @endforeach
            </div>
        @endif
        @yield('content')

        <!-- Modern Copyright Footer (Sebelah Kanan) -->
        <footer class="fa-footer">
            &copy; {{ date('Y') }} <span style="font-weight: 700; color: #0f2318;">Keluargaku</span>. created by
            Ahmad Khozin.
        </footer>
    </main>

</body>

</html>
