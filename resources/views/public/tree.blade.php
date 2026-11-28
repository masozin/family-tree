<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $family->name }} – Pohon Keluarga</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('image/favicon.ico') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {{-- @vite(['resources/css/app.css'])    --}}
    @vite(['resources/css/app.css', 'resources/js/tree.js'])
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/tabler-icons.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.6.1/cropper.min.js"></script>
    <style>
        *,
        *::before,
        *::after {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            height: 100%;
            overflow: hidden;
            font-family: 'Inter', sans-serif;
            background: #f0fdf4;
        }

        /* Navbar */
        #navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 200;
            background: rgba(255, 255, 255, .97);
            backdrop-filter: blur(12px);
            border-bottom: .5px solid #d1fae5;
        }

        .nb-row {
            height: 54px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 16px;
            gap: 10px;
        }

        .nb-left {
            display: flex;
            align-items: center;
            gap: 10px;
            min-width: 0;
            flex: 1;
        }

        .nb-right {
            display: flex;
            align-items: center;
            gap: 6px;
            flex-shrink: 0;
        }

        .nb-title {
            font-size: 14px;
            font-weight: 600;
            color: #065f46;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* Search bar di desktop: inline di navbar row */
        .search-wrap {
            position: relative;
            flex: 1;
            max-width: 220px;
        }

        /* Search bar expandable di mobile */
        #nb-search-bar {
            display: none;
            /* disembunyikan di mobile saat collapsed */
            padding: 8px 16px 10px;
            border-top: .5px solid #f0fdf4;
        }

        #nb-search-bar .search-wrap {
            max-width: 100%;
        }

        #nb-search-bar #search-input {
            width: 100%;
        }

        /* Tombol search di mobile */
        .nb-search-toggle {
            display: none;
            width: 34px;
            height: 34px;
            border-radius: 8px;
            border: .5px solid #d1fae5;
            background: #f0fdf4;
            cursor: pointer;
            align-items: center;
            justify-content: center;
            color: #059669;
            font-size: 16px;
            flex-shrink: 0;
        }

        #search-dropdown-mobile div {
            padding: 12px 16px;
            font-size: 14px;
            color: #04342C;
            cursor: pointer;
            border-bottom: 1px solid #f9fafb;
            transition: bg 0.2s;
        }

        #search-dropdown-mobile div:hover {
            background-color: #9FE1CB/20;
            /* Hijau transparan lembut saat di-hover/tap */
        }

        .nb-back {
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
            color: #059669;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 7px;
            transition: background .15s;
        }

        .nb-back:hover {
            background: #d1fae5;
        }

        .nb-sep {
            color: #a7f3d0;
        }

        .nb-btn {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 6px 13px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all .15s;
        }

        .nb-btn-green {
            background: #059669;
            color: #fff;
        }

        .nb-btn-green:hover {
            background: #047857;
        }

        .nb-btn-outline {
            background: transparent;
            color: #059669;
            border: .5px solid #6ee7b7;
        }

        .nb-btn-outline:hover {
            background: #d1fae5;
        }

        /* ── Mobile responsive ── */
        @media (max-width: 600px) {

            /* Sembunyikan search dari row utama */
            .nb-row .search-wrap {
                display: none;
            }

            /* Tampilkan tombol search */
            .nb-search-toggle {
                display: flex;
            }

            /* Nama user: sembunyikan teks, tampilkan avatar saja */
            .nb-user-name-text {
                display: none;
            }

            /* Sembunyikan chevron di mobile */
            .nb-user-chevron {
                display: none;
            }

            .nb-title {
                font-size: 13px;
            }

            #navbar {
                /* tinggi navbar bisa bertambah saat search expanded */
            }
        }

        .nb-user {
            font-size: 12px;
            color: #6b7280;
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            padding: 4px 8px;
            border-radius: 8px;
            transition: background .15s;
            user-select: none;
        }

        .nb-user:hover {
            background: #f0fdf4;
        }

        /* Search input (shared, desktop & mobile bar) */

        /* User dropdown menu */
        .nb-user-menu {
            position: relative;
        }

        .nb-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 8px);
            right: 0;
            background: #fff;
            border: .5px solid #e5e7eb;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .1);
            min-width: 170px;
            padding: 5px;
            z-index: 300;
        }

        .nb-dropdown.open {
            display: block;
        }

        .nb-drop-item {
            display: flex;
            align-items: center;
            gap: 8px;
            width: 100%;
            padding: 8px 11px;
            border-radius: 7px;
            font-size: 13px;
            color: #374151;
            text-decoration: none;
            background: none;
            border: none;
            cursor: pointer;
            transition: background .1s;
            text-align: left;
        }

        .nb-drop-item:hover {
            background: #f0fdf4;
            color: #065f46;
        }

        .nb-drop-item i {
            font-size: 15px;
            color: #059669;
        }

        .nb-drop-divider {
            height: .5px;
            background: #f3f4f6;
            margin: 4px 0;
        }

        .nb-drop-logout {
            color: #ef4444;
        }

        .nb-drop-logout:hover {
            background: #fef2f2;
            color: #991b1b;
        }

        .nb-drop-logout i {
            color: #ef4444;
        }

        /* Search */
        .search-wrap {
            position: relative;
        }

        #search-input {
            padding: 6px 12px 6px 32px;
            border: .5px solid #a7f3d0;
            border-radius: 999px;
            font-size: 12px;
            outline: none;
            width: 200px;
            background: #f0fdf4;
            color: #065f46;
        }

        #search-input:focus {
            border-color: #059669;
            background: #fff;
        }

        .search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #6ee7b7;
            font-size: 14px;
            pointer-events: none;
        }

        #search-dropdown {
            display: none;
            position: absolute;
            top: calc(100% + 6px);
            left: 0;
            right: 0;
            background: #fff;
            border: .5px solid #d1fae5;
            border-radius: 10px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, .1);
            overflow: hidden;
            z-index: 300;
            min-width: 220px;
        }

        .search-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 9px 12px;
            font-size: 13px;
            color: #374151;
            cursor: pointer;
            transition: background .1s;
        }

        .search-item:hover {
            background: #f0fdf4;
        }

        /* Canvas */
        #canvas {
            position: fixed;
            top: 54px;
            left: 0;
            right: 0;
            bottom: 0;
        }

        #tree-svg {
            width: 100%;
            height: 100%;
            cursor: grab;
        }

        #tree-svg:active {
            cursor: grabbing;
        }

        .node-g {
            cursor: pointer;
        }

        .node-card {
            transition: filter .2s;
        }

        .node-card:hover {
            filter: drop-shadow(0 6px 16px rgba(0, 0, 0, .2));
        }

        /*EFEK PENCARIAN */
        /* Efek pencarian khusus Laki-laki (Warna Biru) */
        .node-card.highlight-male {
            filter: drop-shadow(0 8px 25px rgba(59, 130, 246, 0.45)) !important;
            /* Tailwind blue-500 */
            stroke: #3b82f6 !important;
            stroke-width: 2.5px !important;
            transition: all 0.4s ease;
        }

        /* Efek pencarian khusus Perempuan (Warna Merah Muda) */
        .node-card.highlight-female {
            filter: drop-shadow(0 8px 25px rgba(236, 72, 153, 0.45)) !important;
            /* Tailwind pink-500 */
            stroke: #ec4899 !important;
            stroke-width: 2.5px !important;
            transition: all 0.4s ease;
        }

        /* Controls */
        #ctrl-btns {
            position: fixed;
            bottom: 60px;
            right: 24px;
            z-index: 200;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .ctrl-btn {
            width: 38px;
            height: 38px;
            border-radius: 9px;
            border: .5px solid #d1fae5;
            background: #fff;
            cursor: pointer;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, .08);
            transition: all .15s;
            color: #065f46;
        }

        .ctrl-btn:hover {
            background: #f0fdf4;
            transform: scale(1.08);
        }

        /* Legend */
        #legend {
            position: fixed;
            bottom: 60px;
            left: 24px;
            z-index: 200;
            background: rgba(255, 255, 255, .92);
            border: .5px solid #d1fae5;
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 11px;
            color: #6b7280;
        }

        .leg-row {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 4px;
        }

        .leg-row:last-child {
            margin-bottom: 0;
        }

        .leg-line {
            width: 22px;
            height: 2px;
        }

        /* ── Detail Modal (enhanced) ── */
        #detail-modal {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 400;
            background: rgba(0, 0, 0, .35);
            backdrop-filter: blur(4px);
            align-items: center;
            justify-content: center;
        }

        #detail-modal.open {
            display: flex;
        }

        .dm-box {
            background: #fff;
            border-radius: 18px;
            width: 420px;
            max-width: 95vw;
            box-shadow: 0 20px 60px rgba(0, 0, 0, .18);
            overflow: visible;
            /* allow dropup */
            animation: popIn .2s ease;
            /* clip rounded corners hanya di header & footer via child styling */
        }

        /* Bungkus inner agar tetap rounded tapi tidak memotong dropup */
        .dm-inner {
            border-radius: 18px;
            overflow: hidden;
        }

        @keyframes popIn {
            from {
                opacity: 0;
                transform: scale(.92) translateY(12px)
            }

            to {
                opacity: 1;
                transform: none
            }
        }

        .dm-header {
            padding: 20px 20px 0;
            display: flex;
            align-items: flex-start;
            gap: 14px;
        }

        .dm-photo {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #d1fae5;
            flex-shrink: 0;
        }

        .dm-photo-ph {
            width: 68px;
            height: 68px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 26px;
            flex-shrink: 0;
        }

        .dm-name {
            font-size: 17px;
            font-weight: 600;
            color: #111827;
            margin: 0 0 4px;
        }

        .dm-badge {
            display: inline-block;
            font-size: 11px;
            padding: 2px 9px;
            border-radius: 999px;
            font-weight: 500;
        }

        .dm-body {
            padding: 14px 20px 18px;
        }

        .dm-row {
            display: flex;
            gap: 16px;
            font-size: 13px;
            color: #374151;
            margin-bottom: 7px;
            align-items: flex-start;
        }

        .dm-label {
            color: #9ca3af;
            min-width: 88px;
            flex-shrink: 0;
        }

        .dm-bio {
            margin-top: 8px;
            padding: 10px 12px;
            background: #f9fafb;
            border-radius: 9px;
            font-size: 13px;
            color: #6b7280;
            line-height: 1.5;
        }

        /* ── Fitur Scroll & Accordion Modal ── */
        #detail-modal .dm-box {
            max-height: 95vh;
            overflow: hidden;
            /* Kunci box luar */
            display: flex;
            flex-direction: column;
        }

        #detail-modal .dm-inner {
            overflow-y: auto;
            /* Aktifkan scroll di dalam isi utama */
            max-height: calc(100vh - 120px);
            /* Sisakan ruang untuk kolom hubungan di bawah */
            padding-right: 4px;
        }

        /* Bikin Scrollbar Halus ala Modern UI */
        #detail-modal .dm-inner::-webkit-scrollbar {
            width: 5px;
        }

        #detail-modal .dm-inner::-webkit-scrollbar-track {
            background: transparent;
        }

        #detail-modal .dm-inner::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }

        #detail-modal .dm-inner::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Style Baris yang Bisa Diklik (Accordion Header) */
        .dm-row.clickable {
            cursor: pointer;
            transition: background 0.2s ease;
            padding: 6px 8px;
            margin: 2px -8px;
        }

        .dm-row.clickable:hover {
            background: #f1f5f9;
            border-radius: 8px;
        }

        /* Container Daftar Nama (Accordion Content) */
        .dm-accordion-content {
            background: #f8fafc;
            border-left: 3px solid #5DCAA5;
            /* Aksen hijau khas aplikasi */
            border-radius: 0 8px 8px 0;
            padding: 8px 12px;
            margin-bottom: 10px;
            font-size: 13px;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .dm-accordion-content.hidden {
            display: none !important;
        }

        .dm-accordion-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 4px 0;
        }

        .dm-accordion-item:not(:last-child) {
            border-bottom: 1px dashed #e2e8f0;
        }

        /* Efek Putar Panah Chevron */
        .accordion-chevron {
            transition: transform 0.2s ease;
        }

        .accordion-chevron.rotate-180 {
            transform: rotate(180deg);
        }

        /* ── Relation search ── */
        .dm-relation-section {
            padding: 12px 20px 16px;
            border-top: .5px solid #f3f4f6;
            background: #fff;
            border-radius: 0 0 18px 18px;
            overflow: visible;
            position: relative;
        }

        .dm-relation-label {
            font-size: 11px;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .dm-relation-search-wrap {
            position: relative;
            overflow: visible;
        }

        .dm-relation-input {
            width: 100%;
            padding: 7px 12px 7px 32px;
            border: .5px solid #d1fae5;
            border-radius: 8px;
            font-size: 13px;
            color: #111827;
            outline: none;
            background: #f9fafb;
            transition: border .15s;
        }

        .dm-relation-input:focus {
            border-color: #059669;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, .07);
        }

        .dm-relation-dropdown {
            display: none;
            position: absolute;
            bottom: calc(100% + 4px);
            /* dropup: ke atas */
            top: auto;
            left: 0;
            right: 0;
            background: #fff;
            border: .5px solid #d1fae5;
            border-radius: 9px;
            box-shadow: 0 -6px 20px rgba(0, 0, 0, .1);
            z-index: 500;
            overflow: hidden;
            max-height: 180px;
            overflow-y: auto;
        }

        .dm-relation-dropdown.open {
            display: block;
        }

        .dm-rel-drop-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            font-size: 13px;
            color: #374151;
            cursor: pointer;
            transition: background .1s;
        }

        .dm-rel-drop-item:hover {
            background: #f0fdf4;
        }

        .dm-relation-result {
            margin-top: 10px;
            padding: 11px 14px;
            background: #f0fdf4;
            border: .5px solid #a7f3d0;
            border-radius: 9px;
            font-size: 13px;
            color: #065f46;
            line-height: 1.5;
        }

        .dm-relation-result.not-found {
            background: #fafafa;
            border-color: #e5e7eb;
            color: #9ca3af;
        }

        .dm-relation-result-name {
            font-weight: 600;
            color: #111827;
        }

        .dm-relation-result-label {
            font-size: 11px;
            color: #6b7280;
            margin-top: 2px;
        }

        /* Admin action buttons inside modal */
        .dm-admin-actions {
            padding: 10px 20px 18px;
            border-top: .5px solid #f3f4f6;
            background: #f9fafb;
        }

        .dm-admin-label {
            font-size: 10px;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 8px;
        }

        .dm-admin-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
        }

        .dm-admin-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 6px 12px;
            border-radius: 7px;
            font-size: 12px;
            font-weight: 500;
            border: .5px solid transparent;
            cursor: pointer;
            transition: all .15s;
            white-space: nowrap;
        }

        .dm-admin-btn i {
            font-size: 13px;
        }

        .dm-admin-btn.green {
            background: #d1fae5;
            color: #065f46;
            border-color: #a7f3d0;
        }

        .dm-admin-btn.green:hover {
            background: #059669;
            color: #fff;
            border-color: #059669;
        }

        .dm-admin-btn.blue {
            background: #dbeafe;
            color: #1e40af;
            border-color: #bfdbfe;
        }

        .dm-admin-btn.blue:hover {
            background: #3b82f6;
            color: #fff;
            border-color: #3b82f6;
        }

        .dm-admin-btn.pink {
            background: #fce7f3;
            color: #9d174d;
            border-color: #f9a8d4;
        }

        .dm-admin-btn.pink:hover {
            background: #ec4899;
            color: #fff;
            border-color: #ec4899;
        }

        .dm-admin-btn.red {
            background: #fee2e2;
            color: #991b1b;
            border-color: #fca5a5;
        }

        .dm-admin-btn.red:hover {
            background: #ef4444;
            color: #fff;
            border-color: #ef4444;
        }

        /* Marriage popup (compact) */
        .node-popup {
            position: absolute;
            display: none;
            background: #fff;
            border: .5px solid #e5e7eb;
            border-radius: 12px;
            box-shadow: 0 8px 28px rgba(0, 0, 0, .14);
            padding: 6px;
            z-index: 300;
            min-width: 160px;
        }

        .node-popup.open {
            display: block;
        }

        .np-item {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            border-radius: 8px;
            font-size: 13px;
            color: #374151;
            cursor: pointer;
            transition: background .1s;
            white-space: nowrap;
        }

        .np-item:hover {
            background: #f0fdf4;
        }

        .np-item i {
            font-size: 15px;
            color: #059669;
        }

        .np-divider {
            height: .5px;
            background: #f3f4f6;
            margin: 4px 0;
        }

        /* Slide Panel */
        #panel-overlay {
            display: none;
            position: fixed;
            inset: 0;
            z-index: 500;
            background: rgba(0, 0, 0, .3);
            backdrop-filter: blur(3px);
        }

        #panel-overlay.open {
            display: block;
        }

        #slide-panel {
            position: fixed;
            top: 0;
            right: -500px;
            bottom: 0;
            width: 480px;
            max-width: 100vw;
            background: #fff;
            z-index: 501;
            overflow-y: auto;
            box-shadow: -8px 0 40px rgba(0, 0, 0, .15);
            transition: right .3s cubic-bezier(.4, 0, .2, 1);
        }

        #slide-panel.open {
            right: 0;
        }

        .sp-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 18px 22px;
            border-bottom: .5px solid #f3f4f6;
            position: sticky;
            top: 0;
            background: #fff;
            z-index: 10;
        }

        .sp-title {
            font-size: 15px;
            font-weight: 600;
            color: #111827;
            margin: 0;
        }

        .sp-close {
            background: none;
            border: none;
            cursor: pointer;
            font-size: 20px;
            color: #9ca3af;
            padding: 4px;
            border-radius: 6px;
            display: flex;
            align-items: center;
        }

        .sp-close:hover {
            background: #f3f4f6;
            color: #374151;
        }

        .sp-body {
            padding: 22px;
        }

        .sp-section {
            font-size: 11px;
            font-weight: 600;
            color: #9ca3af;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin: 0 0 14px;
        }

        .sp-group {
            margin-bottom: 16px;
        }

        .sp-label {
            display: block;
            font-size: 12px;
            font-weight: 500;
            color: #374151;
            margin-bottom: 5px;
        }

        .sp-input {
            width: 100%;
            padding: 8px 12px;
            border: .5px solid #e5e7eb;
            border-radius: 8px;
            font-size: 13px;
            color: #111827;
            outline: none;
            background: #fafafa;
            transition: border .15s;
        }

        .sp-input:focus {
            border-color: #059669;
            background: #fff;
            box-shadow: 0 0 0 3px rgba(5, 150, 105, .08);
        }

        .sp-input[readonly],
        .sp-input[disabled] {
            background: #f3f4f6;
            color: #6b7280;
            cursor: not-allowed;
        }

        .sp-select {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24'%3E%3Cpath fill='%239ca3af' d='M7 10l5 5 5-5z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 10px center;
            padding-right: 28px;
        }

        .sp-grid2 {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }

        .sp-divider {
            border: none;
            border-top: .5px solid #f3f4f6;
            margin: 20px 0;
        }

        .sp-locked {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 12px;
            background: #f0fdf4;
            border: .5px solid #a7f3d0;
            border-radius: 8px;
            font-size: 13px;
            color: #065f46;
            font-weight: 500;
        }

        .sp-locked i {
            font-size: 15px;
        }

        .sp-footer {
            padding: 16px 22px;
            border-top: .5px solid #f3f4f6;
            display: flex;
            gap: 10px;
            position: sticky;
            bottom: 0;
            background: #fff;
        }

        .sp-btn-save {
            flex: 1;
            padding: 10px;
            background: #059669;
            color: #fff;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background .15s;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .sp-btn-save:hover {
            background: #047857;
        }

        .sp-btn-cancel {
            padding: 10px 18px;
            background: #f3f4f6;
            color: #6b7280;
            border: none;
            border-radius: 9px;
            font-size: 13px;
            cursor: pointer;
        }

        .sp-spinner {
            display: none;
            width: 16px;
            height: 16px;
            border: 2px solid rgba(255, 255, 255, .4);
            border-top-color: #fff;
            border-radius: 50%;
            animation: spin .6s linear infinite;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg)
            }
        }

        .sp-photo-preview {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #d1fae5;
            margin-top: 8px;
            display: none;
        }

        /* Toast */
        #toast {
            position: fixed;
            bottom: 80px;
            left: 50%;
            transform: translateX(-50%) translateY(20px);
            background: #065f46;
            color: #fff;
            padding: 10px 20px;
            border-radius: 999px;
            font-size: 13px;
            font-weight: 500;
            z-index: 600;
            opacity: 0;
            pointer-events: none;
            transition: all .25s;
            box-shadow: 0 4px 16px rgba(0, 0, 0, .15);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        #toast.show {
            opacity: 1;
            transform: translateX(-50%) translateY(0);
        }

        #toast.error {
            background: #991b1b;
        }

        /* --- STYLING FOTO UPLOAD SIDE PANEL --- */
        .sp-photo-container {
            display: flex;
            justify-content: center;
            margin-bottom: 15px;
            margin-top: 3px;
        }

        .sp-photo-wrapper {
            position: relative;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            /* Ubah jadi 12px kalau ingin bentuk kotak rounded */
            border: 2px dashed #10b981;
            /* Warna hijau senada dengan tema */
            background-color: #f0fdf4;
            cursor: pointer;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .sp-photo-wrapper:hover {
            background-color: #d1fae5;
            border-style: solid;
        }

        .sp-photo-icon {
            color: #059669;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0px;
            z-index: 5;
        }

        .sp-photo-icon i {
            font-size: 36px;
        }

        .sp-photo-icon span {
            font-size: 12px;
            font-weight: 500;
        }

        .sp-photo-preview {
            width: 100%;
            height: 100%;
            object-fit: cover;
            position: absolute;
            /* PERBAIKAN: Gunakan trik transform translate agar posisi gambar */
            /* dijamin 100% berada di tengah koordinat lingkaran wrapper */
            top: 50% !important;
            left: 50% !important;
            transform: translate(-50%, -50%) !important;

            margin: 0 !important;
            /* PERBAIKAN: Menimpa margin-top bawaan Tailwind */
            padding: 0 !important;
            z-index: 10;
            display: none;
            /* Disembunyikan sampai gambar dipilih */
        }

        /* -------------------------------------- */

        /* --- STYLING COPYRIGHT FOOTER (MOBILE FRIENDLY) --- */
        #app-copyright {
            position: fixed;
            bottom: 12px;
            /* Sedikit naik untuk menghindari navigation bar HP */
            left: 50%;
            transform: translateX(-50%);
            z-index: 90;
            font-size: 11px;
            font-weight: 500;
            color: #0478577e;
            background: rgba(255, 255, 255, 0.2);
            /* Dibuat sedikit lebih tebal agar terbaca di mobile */
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            padding: 6px 16px;

            /* PERBAIKAN UTAMA UNTUK MOBILE */
            width: max-content;
            max-width: 85vw;
            /* Membatasi lebar kotak maksimal 85% dari lebar layar HP */
            text-align: center;
            /* Memastikan teks di dalam span rata tengah jika pecah 2 baris */
            border-radius: 20px;
            /* Diubah jadi sedikit lebih rounded kotak agar pas saat 2 baris */

            border: 1px solid rgba(104, 231, 189, 0.18);
            box-shadow: 0 4px 12px rgba(4, 120, 87, 0.05);
            pointer-events: none;
            user-select: none;
        }

        /* Memastikan konten di dalam span teratur dengan rapi */
        #app-copyright span {
            display: inline-block;
            line-height: 1.2;
            /* Memberi jarak vertikal yang cukup jika teks pecah jadi 2 baris */
        }

        #app-copyright strong {
            color: #065f4686;
            font-weight: 600;
        }

        #app-copyright i {
            color: #ef4444;
            font-size: 11px;
            display: inline-block;
            vertical-align: middle;
            /* Memastikan ikon hati sejajar sejajar dengan teks */
            margin: 0 2px;
        }

        @keyframes pulse {

            0%,
            100% {
                transform: scale(1);
            }

            50% {
                transform: scale(1.15);
            }
        }

        .animate-pulse {
            animation: pulse 2s infinite ease-in-out;
        }

        /* ══ FAMILY TREE NAVIGATOR (kanan) ══ */
        #nav-toggle {
            position: fixed;
            top: 50%;
            right: 0;
            transform: translateY(-50%);
            z-index: 300;
            background: #059669;
            border: none;
            border-radius: 10px 0 0 10px;
            width: 20px;
            height: 56px;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 17px;
            box-shadow: -2px 0 12px rgba(0, 0, 0, .15);
            transition: right .28s cubic-bezier(.4, 0, .2, 1), width .15s, background .15s;
        }

        #nav-toggle:hover {
            background: #047857;
            width: 25px;
        }

        #nav-toggle.open {
            right: 300px;
        }

        #nav-panel {
            position: fixed;
            top: 54px;
            right: -300px;
            bottom: 0;
            width: 300px;
            background: #fff;
            border-left: .5px solid #d1fae5;
            z-index: 250;
            display: flex;
            flex-direction: column;
            transition: right .28s cubic-bezier(.4, 0, .2, 1);
            box-shadow: -4px 0 24px rgba(0, 0, 0, .09);
        }

        #nav-panel.open {
            right: 0;
        }

        .np-head {
            padding: 13px 14px 10px;
            border-bottom: .5px solid #e5e7eb;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .np-head-title {
            font-size: 13px;
            font-weight: 600;
            color: #065f46;
            flex: 1;
        }

        .np-scroll {
            flex: 1;
            overflow-y: auto;
            padding: 6px 0 16px;
        }

        .np-scroll::-webkit-scrollbar {
            width: 3px;
        }

        .np-scroll::-webkit-scrollbar-thumb {
            background: #a7f3d0;
            border-radius: 3px;
        }

        .np-node {
            user-select: none;
        }

        .np-row {
            display: flex;
            align-items: center;
            height: 32px;
            cursor: pointer;
            transition: background .12s;
            position: relative;
        }

        .np-row:hover {
            background: #f0fdf4;
        }

        .np-row.active {
            background: #d1fae5;
        }

        .np-row.active .np-name {
            color: #065f46;
            font-weight: 600;
        }

        .np-arrow {
            width: 18px;
            height: 32px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .np-arrow i {
            font-size: 11px;
            color: #9ca3af;
            transition: transform .18s;
        }

        .np-arrow.open i {
            transform: rotate(90deg);
        }

        .np-arrow.leaf {
            opacity: 0;
            pointer-events: none;
        }

        .np-icon {
            width: 18px;
            height: 18px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 13px;
            margin-right: 5px;
        }

        .np-name {
            font-size: 12px;
            color: #374151;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            flex: 1;
            min-width: 0;
            padding-right: 10px;
        }

        .np-root-star {
            color: #059669;
            font-size: 9px;
            margin-left: 3px;
        }

        .np-children {
            overflow: hidden;
            max-height: 0;
            transition: max-height .22s ease;
        }

        .np-children.open {
            max-height: 9999px;
        }

        .np-empty-nav {
            padding: 32px 16px;
            text-align: center;
            font-size: 12px;
            color: #9ca3af;
        }

        .np-empty-nav i {
            display: block;
            font-size: 32px;
            color: #a7f3d0;
            margin-bottom: 10px;
        }

        @media (max-width: 600px) {
            #nav-panel {
                width: 260px;
            }

            #nav-toggle.open {
                right: 260px;
            }
        }

        @media print {

            /* Sembunyikan semua UI dan Canvas Asli saat mencetak */
            #navbar,
            #paper-settings,
            #ctrl-btns,
            #nav-panel,
            #nav-toggle,
            #toast,
            #app-copyright,
            #legend,
            #canvas {
                display: none !important;
            }

            body,
            html {
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;

                height: auto !important;
                overflow: visible !important
            }

            @page {
                margin: 0;
                /* Hilangkan margin bawaan printer */
            }

            /* Pastikan kontainer cetak kita memakan 1 halaman penuh */
            .print-page {
                page-break-after: always;
                page-break-inside: avoid;
                overflow: hidden;
                position: relative;
                background: white;
            }
        }

        /* EFEK SELEKSI BANYAK (MULTI-SELECT) */
        .node-card.selected {
            stroke: #f59e0b !important;
            /* Warna oranye terang */
            stroke-width: 3px !important;
            filter: drop-shadow(0 0 15px rgba(245, 158, 11, 0.4)) !important;
            transition: all 0.2s ease;
        }
    </style>
</head>

<body>

    {{-- NAVBAR --}}
    <nav id="navbar">
        <div class="nb-row">
            <div class="nb-left">
                <img src="{{ asset('image/icon.png') }}" alt="Logo Keluargaku" class="h-5 w-auto mb-1">
                <span class="nb-title">{{ $family->name }}</span>
            </div>

            {{-- Search: tampil di sini saat desktop --}}
            <div class="search-wrap">
                <i class="ti ti-search search-icon"></i>
                <input id="search-input" type="text" placeholder="Cari anggota...">
                <div id="search-dropdown"></div>
            </div>

            <div class="nb-right">
                {{-- Tombol search: hanya tampil di mobile --}}
                <button class="nb-search-toggle" id="nb-search-toggle" title="Cari">
                    <i class="ti ti-search"></i>
                </button>

                @auth
                    <div class="nb-user-menu" id="nb-user-menu">
                        <div class="nb-user" id="nb-user-trigger">
                            <div
                                style="width:28px;height:28px;border-radius:50%;background:#d1fae5;display:flex;align-items:center;justify-content:center;font-size:10px;font-weight:600;color:#065f46;flex-shrink:0">
                                {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                            </div>
                            <span class="nb-user-name-text">{{ auth()->user()->name }}</span>
                            <i class="ti ti-chevron-down nb-user-chevron" style="font-size:12px;color:#9ca3af"></i>
                        </div>
                        <div class="nb-dropdown" id="nb-dropdown">
                            @if (auth()->user()->hasRole('super_admin'))
                                <a href="{{ route('super-admin.dashboard') }}" class="nb-drop-item">
                                    <i class="ti ti-layout-dashboard"></i> Dashboard
                                </a>
                            @elseif(auth()->user()->hasRole('family_admin'))
                                <a href="{{ route('family-admin.dashboard') }}" class="nb-drop-item">
                                    <i class="ti ti-layout-dashboard"></i> Dashboard
                                </a>
                            @endif
                            <div class="nb-drop-divider"></div>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="nb-drop-item nb-drop-logout">
                                    <i class="ti ti-logout"></i> Logout
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="nb-btn nb-btn-outline">
                        <i class="ti ti-login" style="font-size:13px"></i>
                        <span class="nb-user-name-text">Login</span>
                    </a>
                @endauth
            </div>
        </div>

        {{-- Search bar baris kedua: hanya tampil di mobile saat di-toggle --}}
        <div id="nb-search-bar"
            class="px-4 pb-3 pt-1 bg-white/95 backdrop-blur-md border-b border-gray-100 transition-all duration-300"
            style="display: none;">
            <div
                class="search-wrap relative w-full flex items-center bg-gray-50 border border-gray-200 rounded-xl focus-within:border-[#5DCAA5] focus-within:ring-2 focus-within:ring-[#5DCAA5]/20 transition-all duration-200 shadow-sm px-3.5 py-2.5">
                <i class="ti ti-search text-gray-400 text-xl mr-2"></i>
                <input id="search-input-mobile" type="text" placeholder="Cari nama anggota keluarga..."
                    class="w-full bg-transparent border-none outline-none text-sm text-[#04342C] placeholder-gray-400 p-0 focus:ring-0">

                {{-- Dropdown Hasil Pencarian Mobile --}}
                <div id="search-dropdown-mobile"
                    class="absolute top-full left-0 right-0 mt-2 bg-white border border-gray-100 rounded-xl shadow-xl max-h-60 overflow-y-auto z-[250] hidden">
                </div>
            </div>
        </div>
    </nav>

    {{-- ══ FAMILY TREE NAVIGATOR ══ --}}
    <button id="nav-toggle" aria-label="Buka navigator keluarga" title="Navigator Keluarga">
        <i class="ti ti-chevron-compact-left" id="nav-tog-icon"></i>
    </button>


    <div id="nav-panel" role="navigation" aria-label="Navigator pohon keluarga" class="mt-50">

        <div class="np-head">
            <i class="ti ti-sitemap" style="font-size:15px;color:#059669" aria-hidden="true"></i>
            <span class="np-head-title">Navigator Keluarga</span>
            </button>
        </div>


        <div class="np-scroll" id="np-scroll"></div>
    </div>
    {{-- ══ END NAVIGATOR ══ --}}

    {{-- CANVAS --}}
    <div id="canvas">
        <svg id="tree-svg">
            <g id="tree-g"></g>
        </svg>
    </div>

    {{-- MARRIAGE POPUP --}}
    <div id="marriage-popup" class="node-popup" style="min-width:180px">
        <div style="padding: 10px 12px 5px;">
            <label style="font-size:10px;color:#9ca3af;display:block;margin-bottom:4px;">Tanggal Nikah</label>
            <input type="date" id="mp-date-input"
                style="width:100%;font-size:12px;padding:4px;border:1px solid #d1d5db;border-radius:4px;">
        </div>

        <div id="mp-toggle-divorce" class="np-item">
            <i class="ti ti-heart-broken" style="color:#ef4444"></i>
            <span id="mp-divorce-text">Tandai Cerai</span>
        </div>

        <div class="np-divider"></div>

        <div id="mp-action-btn" class="np-item">
            <i id="mp-action-icon" class="ti ti-x" style="color:#6b7280"></i>
            <span id="mp-action-text">Tutup</span>
        </div>
    </div>

    {{-- DETAIL MODAL (enhanced with admin actions) --}}
    <div id="detail-modal">
        <div class="dm-box">
            <div class="dm-inner">
                <div class="dm-header">
                    <div id="dm-photo-ph" class="dm-photo-ph" style="background:#d1fae5">👤</div>
                    <img id="dm-photo" class="dm-photo" src="" alt=""
                        style="display:none; cursor:pointer;" onclick="openPreview()"">
                    <div style="flex:1;padding-top:4px">
                        <p id="dm-name" class="dm-name">-</p>
                        <span id="dm-badge" class="dm-badge">-</span>
                    </div>
                    <button onclick="closeDetail()"
                        style="background:none;border:none;cursor:pointer;color:#9ca3af;font-size:20px;padding:0">
                        <i class="ti ti-x"></i>
                    </button>
                </div>

                <div class="dm-body">
                    <div class="dm-row">
                        <span class="dm-label"><i class="ti ti-map-pin"
                                style="font-size:13px;margin-right:3px"></i>TTL</span>
                        <span id="dm-ttl">-</span>
                    </div>
                    <div class="dm-row">
                        <span class="dm-label"><i class="ti ti-hourglass"
                                style="font-size:13px;margin-right:3px"></i>Usia</span>
                        <span id="dm-age">-</span>
                    </div>
                    <div id="dm-death-row" class="dm-row" style="display:none">
                        <span class="dm-label"><i class="ti ti-cross"
                                style="font-size:13px;margin-right:3px"></i>Wafat</span>
                        <span id="dm-death">-</span>
                    </div>
                    <div id="dm-parents-row" class="dm-row" style="display:none">
                        <span class="dm-label"><i class="ti ti-users"
                                style="font-size:13px;margin-right:3px"></i>Anak dari</span>
                        <span id="dm-parents">-</span>
                    </div>
                    <div id="dm-spouses-row" class="dm-row" style="display:none">
                        <span class="dm-label"><i class="ti ti-heart"
                                style="font-size:13px;margin-right:3px"></i><span
                                id="dm-spouse-label">Pasangan</span></span>
                        <span id="dm-spouses">-</span>
                    </div>
                    {{-- Jumlah anak --}}
                    <div id="dm-children-row" class="dm-row clickable" style="display:none"
                        onclick="toggleDmAccordion(this, 'dm-children-list')">
                        <span class="dm-label"><i class="ti ti-baby-carriage"
                                style="font-size:13px;margin-right:3px"></i>Jumlah anak</span>
                        <div class="flex items-center gap-1.5 font-semibold text-gray-700">
                            <span id="dm-children">-</span>
                            <i class="ti ti-chevron-down accordion-chevron text-gray-400 text-sm"></i>
                        </div>
                    </div>
                    <div id="dm-children-list" class="dm-accordion-content hidden"></div>

                    {{-- Menantu --}}
                    <div id="dm-inlaws-row" class="dm-row clickable" style="display:none"
                        onclick="toggleDmAccordion(this, 'dm-inlaws-list')">
                        <span class="dm-label"><i class="ti ti-friends"
                                style="font-size:13px;margin-right:3px"></i>Menantu</span>
                        <div class="flex items-center gap-1.5 font-semibold text-gray-700">
                            <span id="dm-inlaws">-</span>
                            <i class="ti ti-chevron-down accordion-chevron text-gray-400 text-sm"></i>
                        </div>
                    </div>
                    <div id="dm-inlaws-list" class="dm-accordion-content hidden"></div>

                    {{-- Cucu --}}
                    <div id="dm-grandchildren-row" class="dm-row clickable" style="display:none"
                        onclick="toggleDmAccordion(this, 'dm-grandchildren-list')">
                        <span class="dm-label"><i class="ti ti-mood-kid"
                                style="font-size:13px;margin-right:3px"></i>Cucu</span>
                        <div class="flex items-center gap-1.5 font-semibold text-gray-700">
                            <span id="dm-grandchildren">-</span>
                            <i class="ti ti-chevron-down accordion-chevron text-gray-400 text-sm"></i>
                        </div>
                    </div>
                    <div id="dm-grandchildren-list" class="dm-accordion-content hidden"></div>

                    {{-- Cicit --}}
                    <div id="dm-greatgrandchildren-row" class="dm-row clickable" style="display:none"
                        onclick="toggleDmAccordion(this, 'dm-greatgrandchildren-list')">
                        <span class="dm-label"><i class="ti ti-mood-smile"
                                style="font-size:13px;margin-right:3px"></i>Cicit</span>
                        <div class="flex items-center gap-1.5 font-semibold text-gray-700">
                            <span id="dm-greatgrandchildren">-</span>
                            <i class="ti ti-chevron-down accordion-chevron text-gray-400 text-sm"></i>
                        </div>
                    </div>
                    <div id="dm-greatgrandchildren-list" class="dm-accordion-content hidden"></div>

                    {{-- Mahram --}}
                    <div id="dm-mahram-row" class="dm-row clickable" style="display:none"
                        onclick="toggleDmAccordion(this, 'dm-mahram-list')">
                        <span class="dm-label"><i class="ti ti-shield-check"
                                style="font-size:13px;margin-right:3px;color:#059669"></i>Mahram</span>
                        <div class="flex items-center gap-1.5 font-semibold text-gray-700">
                            <span id="dm-mahram">-</span>
                            <i class="ti ti-chevron-down accordion-chevron text-gray-400 text-sm"></i>
                        </div>
                    </div>
                    <div id="dm-mahram-list" class="dm-accordion-content hidden"></div>
                    {{-- AKHIR TAMBAHAN --}}

                    <div id="dm-bio-wrap" style="display:none">
                        <div id="dm-bio" class="dm-bio"></div>
                    </div>
                </div>

                {{-- Admin action buttons shown inside modal (Untuk yang punya akses) --}}
                <div id="dm-admin-section" class="dm-admin-actions" style="display:none">
                    <div class="dm-admin-label">Tindakan</div>
                    <div class="dm-admin-grid" id="dm-admin-grid"></div>
                </div>

            </div>{{-- end dm-inner --}}

            {{-- Cari hubungan: di luar dm-inner agar dropup tidak terpotong --}}
            <div class="dm-relation-section">
                <div class="dm-relation-label">
                    <i class="ti ti-hierarchy" style="font-size:13px"></i>
                    Cari hubungan dengan...
                </div>
                <div class="dm-relation-search-wrap">
                    <i class="ti ti-search"
                        style="position:absolute;left:10px;top:50%;transform:translateY(-50%);color:#a7f3d0;font-size:13px;pointer-events:none"></i>
                    <input id="dm-relation-input" type="text" class="dm-relation-input"
                        placeholder="Ketik nama anggota...">
                    <div id="dm-relation-dropdown" class="dm-relation-dropdown"></div>
                </div>
                <div id="dm-relation-result" class="dm-relation-result" style="display:none"></div>
            </div>

            {{-- Keterangan Login (Hanya muncul untuk pengunjung yang BELUM LOGIN) --}}
                @guest
                <div style="padding: 6px 15px; text-align: center; border-top: 1px dashed #e5e7eb; background: #f8fafc; border-radius: 0 0 8px 8px;">
                    <span style="font-size: 12px; color: #64748b;">
                        <i class="ti ti-lock" style="font-size: 14px; vertical-align: text-bottom; margin-right: 2px;"></i>
                        Silakan <a href="{{ route('login') }}" style="color: #2563eb; font-weight: 600; text-decoration: none;">Login</a> untuk mengedit data.
                    </span>
                </div>
                @endguest
        </div>
    </div>

    {{-- IMAGE PREVIEW MODAL --}}
    <div id="preview-modal"
        style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); z-index:9999; justify-content:center; align-items:center; flex-direction:column;"
        onclick="closePreview(event)">

        <!-- Tombol Close -->
        <button onclick="closePreview(event, true)"
            style="position:absolute; top:20px; right:30px; background:none; border:none; color:white; font-size:35px; cursor:pointer;">
            <i class="ti ti-x"></i>
        </button>

        <!-- Gambar Preview -->
        <img id="preview-img-large" src="" alt="Preview"
            style="max-width:90vw; max-height:90vh; border-radius:8px; object-fit:contain; box-shadow: 0 4px 20px rgba(0,0,0,0.5);">
    </div>

    {{-- SLIDE PANEL --}}
    <div id="panel-overlay" onclick="closePanel()"></div>
    <div id="slide-panel">
        <div class="sp-header">
            <h2 id="sp-title" class="sp-title">Tambah Anggota</h2>
            <button class="sp-close" onclick="closePanel()"><i class="ti ti-x"></i></button>
        </div>
        <div id="sp-body" class="sp-body"></div>
        <div class="sp-footer">
            <button type="button" class="sp-btn-cancel" onclick="closePanel()">Batal</button>
            <button type="button" class="sp-btn-save" id="sp-submit" onclick="submitPanel()">
                <div class="sp-spinner" id="sp-spinner"></div>
                <i class="ti ti-device-floppy" id="sp-save-icon" style="font-size:15px"></i>
                <span id="sp-save-text">Simpan</span>
            </button>
        </div>
    </div>

    {{-- CONTROLS --}}
    <div id="ctrl-btns">
        <button class="ctrl-btn" onclick="zoomIn()" title="Zoom In"><i class="ti ti-zoom-in"></i></button>
        <button class="ctrl-btn" onclick="zoomOut()" title="Zoom Out"><i class="ti ti-zoom-out"></i></button>
        <button class="ctrl-btn" onclick="resetView()" title="Reset"><i class="ti ti-home"></i></button>
        <button class="ctrl-btn" id="btn-drag-mode" onclick="toggleDragMode()" title="Mode Geser Manual">
            <i class="ti ti-arrows-move"></i>
        </button>
    </div>

    {{-- LEGEND --}}
    <div id="legend">
        <div class="leg-row">
            <div class="leg-line" style="background:#6ee7b7"></div><span>Orang tua – anak</span>
        </div>
        <div class="leg-row">
            <div class="leg-line" style="background:#f9a8d4;border-top:2px dashed #f9a8d4;height:0"></div>
            <span>Pasangan</span>
        </div>
    </div>

    {{-- PANEL PENGATURAN KERTAS (Accordion Mode) --}}
    <div id="paper-settings"
        style="display:none; position:fixed; top:70px; right:24px; background:rgba(255,255,255,0.95); backdrop-filter:blur(8px); border-radius:12px; box-shadow:0 8px 24px rgba(0,0,0,0.15); z-index:200; border:.5px solid #d1fae5; width:220px; overflow:hidden;">

        <div onclick="togglePaperPanel()"
            style="padding:10px 14px; cursor:pointer; display:flex; align-items:center; justify-content:space-between; background:#f0fdf4; border-bottom:.5px solid #d1fae5; transition:background 0.2s;">
            <div
                style="font-size:11px; font-weight:700; text-transform:uppercase; color:#059669; letter-spacing:0.05em; display:flex; align-items:center; gap:6px;">
                <i class="ti ti-layout-board-split"></i> Area Kertas
            </div>
            <i id="paper-chevron" class="ti ti-chevron-down"
                style="color:#059669; font-size:14px; transition:transform 0.3s ease;"></i>
        </div>

        <div id="paper-body" style="padding:12px; display:block;">
            <select id="paper-size" onchange="window.handlePaperChange(this.value)"
                style="width:100%; padding:6px 8px; font-size:12px; border-radius:6px; border:.5px solid #a7f3d0; background:#fff; color:#065f46; outline:none; margin-bottom:8px; cursor:pointer;">
                <option value="A4">A4 (21 x 29.7 cm)</option>
                <option value="F4">F4 / Folio (21.5 x 33 cm)</option>
                <option value="A3">A3 (29.7 x 42 cm)</option>
                <option value="A2">A2 (42 x 59.4 cm)</option>
                <option value="A1">A1 (59.4 x 84.1 cm)</option>
                <option value="custom">⚙️ Ukuran Custom...</option>
            </select>
            <div id="custom-paper-wrap" style="display: none; align-items: center; gap: 4px; margin-bottom: 8px;">
                <input type="number" id="custom-w" placeholder="L (cm)" style="width: 100%; padding:6px; font-size:11px; border-radius:4px; border:1px solid #d1d5db; outline:none;">
                <span style="font-size:12px; color:#4b5563;">x</span>
                <input type="number" id="custom-h" placeholder="T (cm)" style="width: 100%; padding:6px; font-size:11px; border-radius:4px; border:1px solid #d1d5db; outline:none;">
                <button onclick="window.renderTree(true)" style="padding: 6px; background: #10b981; color: white; border: none; border-radius: 4px; cursor: pointer; font-size:11px; font-weight:600;" title="Terapkan Ukuran">
                    <i class="ti ti-check"></i>
                </button>
            </div>

            <select id="paper-ori" onchange="window.renderTree(true)"
                style="width:100%; padding:6px 8px; font-size:12px; border-radius:6px; border:.5px solid #a7f3d0; background:#fff; color:#065f46; outline:none; cursor:pointer;">
                <option value="landscape">Landscape (Mendatar)</option>
                <option value="portrait">Portrait (Berdiri)</option>
            </select>

            @role('family_admin')
                <div style="margin-top: 15px; padding-top: 15px; border-top: 1px dashed #e5e7eb;">
                    <label style="font-size: 11px; font-weight: 600; color: #4b5563; display: flex; justify-content: space-between; margin-bottom: 6px;">
                        <span><i class="ti ti-layout"></i> Layout Tersimpan</span>
                    </label>

                    <select id="template-select" onchange="window.switchTemplate(this.value)" style="width: 100%; padding: 6px; font-size: 12px; border: 1px solid #d1d5db; border-radius: 6px; background: white; margin-bottom: 6px;">
                        <option value="">-- Susunan Otomatis D3 --</option>
                        @foreach ($family->treeTemplates as $tpl)
                            <option value="{{ $tpl->id }}">{{ $tpl->is_default ? '⭐ ' : '' }}{{{ $tpl->name }}}</option>
                        @endforeach
                    </select>

                    <div style="display: flex; gap: 4px; margin-bottom: 4px;">
                        <button onclick="window.saveTemplate()" style="flex: 1; padding: 6px; background: #2563eb; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 11px; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 4px;">
                            <i class="ti ti-device-floppy"></i> Simpan
                        </button>
                        <button onclick="window.saveAsNewTemplate()" style="flex: 1; padding: 6px; background: #10b981; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 11px; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 4px;">
                            <i class="ti ti-plus"></i> Baru
                        </button>
                    </div>
                    <div style="display: flex; gap: 4px;">
                        <button id="btn-toggle-default" onclick="window.toggleDefaultTemplate()" style="flex: 1; padding: 6px; background: #f59e0b; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 11px; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 4px;">
                            <i id="icon-toggle-default" class="ti ti-star"></i>
                            <span id="text-toggle-default">Jadikan Utama</span>
                        </button>

                        <button onclick="window.deleteTemplate()" style="padding: 6px; background: #ef4444; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 11px;" title="Hapus Template Ini">
                            <i class="ti ti-trash"></i>
                        </button>
                    </div>
                </div>
            @endrole

            @role('family-admin')
                <div style="display: flex; gap: 4px;">
                    <button onclick="window.saveTemplate()"
                        style="flex: 1; padding: 6px; background: #2563eb; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 11px; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 4px;">
                        <i class="ti ti-device-floppy"></i> Simpan
                    </button>
                    <button onclick="window.saveAsNewTemplate()"
                        style="flex: 1; padding: 6px; background: #10b981; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 11px; font-weight: 500; display: flex; align-items: center; justify-content: center; gap: 4px;"
                        title="Simpan sebagai template baru">
                        <i class="ti ti-plus"></i> Baru
                    </button>
                    <button onclick="window.deleteTemplate()"
                        style="padding: 6px; background: #ef4444; color: white; border: none; border-radius: 4px; cursor: pointer; font-size: 11px;"
                        title="Hapus Template Ini">
                        <i class="ti ti-trash"></i>
                    </button>
                </div>
            @endrole

            <button onclick="window.printTree()"
                style="width:100%; margin-top:12px; padding:8px; background:#059669; color:white; border:none; border-radius:6px; cursor:pointer; font-size:12px; font-weight:600; display:flex; align-items:center; justify-content:center; gap:6px;">
                <i class="ti ti-printer"></i> Cetak / Save PDF
            </button>

            <div style="font-size:10px; color:#9ca3af; margin-top:10px; text-align:center; line-height:1.4;">
                <i class="ti ti-info-circle"></i> Saat mencetak (Ctrl+P), setel Margin ke <b>"None"</b> di pengaturan
                printer.
            </div>
        </div>
    </div>

    {{-- TOAST --}}
    <div id="toast"><i class="ti ti-circle-check"></i><span id="toast-msg"></span></div>

    {{-- CROPPER MODAL --}}
    <div id="crop-modal"
        style="display: none; position: fixed; inset: 0; z-index: 9999; background: rgba(0,0,0,0.75); backdrop-filter: blur(4px); align-items: center; justify-content: center;">
        <div
            style="background: #fff; border-radius: 16px; width: 90%; max-width: 400px; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
            <div
                style="padding: 16px 20px; border-bottom: 1px solid #f3f4f6; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 16px; color: #111827;">Sesuaikan Foto</h3>
                <button onclick="closeCropper()"
                    style="background:none; border:none; font-size:20px; color:#9ca3af; cursor:pointer;"><i
                        class="ti ti-x"></i></button>
            </div>
            <div style="padding: 20px; max-height: 50vh; display: flex; justify-content: center; background: #f9fafb;">
                <div style="max-width: 100%; max-height: 100%;">
                    <img id="crop-image" src="" style="display: block; max-width: 100%;">
                </div>
            </div>
            <div
                style="padding: 16px 20px; border-top: 1px solid #f3f4f6; display: flex; gap: 10px; justify-content: flex-end;">
                <button onclick="closeCropper()" class="sp-btn-cancel" style="padding: 8px 16px;">Batal</button>
                <button onclick="applyCrop()" class="sp-btn-save" style="padding: 8px 16px;"><i
                        class="ti ti-crop"></i> Potong & Simpan</button>
            </div>
        </div>
    </div>

    {{-- footer --}}
    <footer id="app-copyright">
        <span>
            &copy; 2026 <strong>Keluargaku</strong>.
            Made with <i class="ti ti-heart-filled animate-pulse"></i> by Ahmad Khozin.
        </span>
    </footer>
</body>

<script type="module">
    // import * as d3 from 'https://cdn.jsdelivr.net/npm/d3@7/+esm';
    const d3 = window.d3;

    const IS_ADMIN = @json($isAdmin);
    const CSRF = document.querySelector('meta[name="csrf-token"]').content;
    let NODES = @json($treeData['nodes']);
    let LINKS = @json($treeData['links']);

    // --- CROPPER GLOBAL VARIABLES ---
    let cropperInstance = null;
    let currentUploadInputId = null;
    let currentPreviewImageId = null;
    let croppedImageBlobs = {}; // Menyimpan hasil crop untuk disubmit
    // --------------------------------

    const URLS = {
        store: "{{ route('family-admin.persons.store') }}",
        update: id => `{{ url('family-admin/persons') }}/${id}`,
        destroy: id => `{{ url('family-admin/persons') }}/${id}`,
        getData: id => `{{ url('family-admin/persons') }}/${id}/data`,
        getSpouses: id => `{{ url('family-admin/persons') }}/${id}/spouses`,
        toggleDivorce: id => `{{ url('family-admin/relationships') }}/${id}/toggle-divorce`,
    };

        // =========================================================================
    // SISTEM TEMPLATE UNLIMITED (RELASI DATABASE)
    // =========================================================================
    window.familyId = {{ $family->id }};

    // Tarik data template dari Laravel menjadi Object JSON. Key-nya adalah ID Template.
    window.dbTemplates = @json($family->treeTemplates->keyBy('id'));
    window.activeTemplateId = null; // Null berarti pakai susunan otomatis bawaan
    window.customPositions = {};

    // Cari apakah ada template yang memiliki is_default = 1 atau true
    const defaultTemplate = Object.values(window.dbTemplates).find(tpl => tpl.is_default == 1);

    if (defaultTemplate) {
        window.activeTemplateId = defaultTemplate.id;
        window.customPositions = defaultTemplate.positions || {};

        // Atur agar Dropdown HTML-nya otomatis terpilih ke ID template default tersebut
        document.addEventListener("DOMContentLoaded", () => {
            const selectEl = document.getElementById('template-select');
            if (selectEl) selectEl.value = defaultTemplate.id;
        });
    }

    // --- VARIABEL & FUNGSI MODE GESER ---
    window.isDragMode = false;
    window.customPositions = window.customPositions || {};

    window.selectedNodes = new Set(); // Menyimpan ID node yang diseleksi
    window.dragGroup = []; // Memori sementara saat proses geser berlangsung

    window.toggleDragMode = () => {
        window.isDragMode = !window.isDragMode;
        const btn = document.getElementById('btn-drag-mode');
        const paperPanel = document.getElementById('paper-settings');

        if (window.isDragMode) {
            btn.style.background = '#059669';
            btn.style.color = '#fff';
            paperPanel.style.display = 'block';

            // --- TAMBAHAN BARU: Pastikan saat mode dihidupkan, body langsung terbuka ---
            document.getElementById('paper-body').style.display = 'block';
            document.getElementById('paper-chevron').style.transform = 'rotate(0deg)';

            showToast('Mode Geser Aktif. Tahan CTRL untuk geser massal.', false);
        } else {
            btn.style.background = '#fff';
            btn.style.color = '#065f46';
            paperPanel.style.display = 'none';
            showToast('Mode Geser Nonaktif.', false);
        }

        window.renderTree(true);
        d3.selectAll('.node-g').style('cursor', window.isDragMode ? 'grab' : (IS_ADMIN ? 'pointer' : 'default'));
    };

    // --- FUNGSI ACCORDION PANEL KERTAS ---
    window.togglePaperPanel = () => {
        const body = document.getElementById('paper-body');
        const chevron = document.getElementById('paper-chevron');

        if (body.style.display === 'none') {
            body.style.display = 'block'; // Buka panel
            chevron.style.transform = 'rotate(0deg)'; // Panah menghadap bawah
        } else {
            body.style.display = 'none'; // Tutup panel
            chevron.style.transform = 'rotate(-90deg)'; // Panah menghadap kiri
        }
    };

    // Fungsi memunculkan form input ukuran kertas custom
    window.handlePaperChange = (value) => {
        const customWrap = document.getElementById('custom-paper-wrap');
        if (value === 'custom') {
            customWrap.style.display = 'flex';
        } else {
            customWrap.style.display = 'none';
            window.renderTree(true); // Langsung render kalau ukurannya standar
        }
    };

    // --- FUNGSI MENGGAMBAR GARIS BAYANG KERTAS ---
    function drawPaperGrid(gLayout) {
        if (!window.isDragMode) return;

        const size = document.getElementById('paper-size').value;
        const ori = document.getElementById('paper-ori').value;

        let pw, ph;

        if (size === 'custom') {
            // Ambil dari input custom (satuan cm), kalikan 37.79527 untuk konversi ke pixel
            const cw = parseFloat(document.getElementById('custom-w').value) || 21;
            const ch = parseFloat(document.getElementById('custom-h').value) || 29.7;
            pw = Math.round(cw * 37.79527);
            ph = Math.round(ch * 37.79527);
        } else {
            const papers = {
                'A4': { w: 794, h: 1123 },
                'F4': { w: 816, h: 1248 },
                'A3': { w: 1123, h: 1587 },
                'A2': { w: 1587, h: 2245 }, // Tambahan A2
                'A1': { w: 2245, h: 3179 }  // Tambahan A1
            };
            pw = papers[size].w;
            ph = papers[size].h;
        }

        // Balikkan panjang x lebar jika Landscape
        if (ori === 'landscape') {
            [pw, ph] = [ph, pw];
        }

        // Cari titik tengah (Leluhur Utama) untuk patokan awal kertas
        const rootNode = NODES.find(n => n.is_root) || NODES[0];
        const rootPos = lastNodePos[rootNode?.id] || {
            x: 0,
            y: 0
        };

        // Buat Kertas berada pas di tengah-tengah leluhur utama
        const startX = rootPos.x - (pw / 2);
        const startY = rootPos.y - 80; // Beri sedikit jarak atas untuk leluhur

        // Buat Grup Khusus untuk Kertas (diletakkan paling belakang)
        const paperLayer = gLayout.insert('g', ':first-child').attr('id', 'paper-layer');

        // Kita gambar 9 grid kertas (3x3) agar user punya area luas untuk melebarkan pohon
        for (let r = 0; r < 3; r++) {
            for (let c = -1; c <= 1; c++) {
                const x = startX + (c * pw);
                const y = startY + (r * ph);

                // Gambar Kotak Kertas
                paperLayer.append('rect')
                    .attr('x', x)
                    .attr('y', y)
                    .attr('width', pw)
                    .attr('height', ph)
                    .attr('fill', '#f8fafc') // Warna background kertas tipis
                    .attr('stroke', '#cbd5e1') // Warna garis putus-putus
                    .attr('stroke-width', 2)
                    .attr('stroke-dasharray', '12, 8');

                // Beri label Teks di Pojok Kiri Atas tiap kertas
                paperLayer.append('text')
                    .attr('x', x + 15)
                    .attr('y', y + 30)
                    .attr('fill', '#94a3b8')
                    .attr('font-size', 18)
                    .attr('font-weight', 'bold')
                    .text(`${size} (Hal ${r + 1}-${c + 2})`);
            }
        }
    }

    // ── SVG Setup ─────────────────────────────────────────────────────────
    const svg = d3.select('#tree-svg');
    const g = d3.select('#tree-g');
    const W = () => window.innerWidth;
    const H = () => window.innerHeight - 54;
    let zoomB;

    zoomB = d3.zoom().scaleExtent([0.08, 3])
        .on('zoom', e => g.attr('transform', e.transform));
    svg.call(zoomB);
    svg.on('click', () => {
        hideMarriagePopup();
        // Bersihkan seleksi jika klik area kosong
        if (window.selectedNodes && window.selectedNodes.size > 0) {
            window.selectedNodes.clear();
            d3.selectAll('.node-card').classed('selected', false);
        }
    });

    window.zoomIn = () => svg.transition().duration(280).call(zoomB.scaleBy, 1.3);
    window.zoomOut = () => svg.transition().duration(280).call(zoomB.scaleBy, 0.77);

    // ── Constants ─────────────────────────────────────────────────────────
    const NW = 90;
    const NH = 120;
    const HGAP = 30;
    const SGAP = 30;
    const VGAP = 60;


    // ═════════════════════════════════════════════════════════════════════
    // LAYOUT ENGINE
    // ═════════════════════════════════════════════════════════════════════
    function computeLayout() {
        if (!NODES.length) return {
            nodePos: {},
            marriagePos: {},
            marriageNodes: []
        };

        const nodeMap = {};
        NODES.forEach(n => nodeMap[n.id] = n);

        const pcLinks = LINKS.filter(l => l.type === 'parent_child');
        const spLinks = LINKS.filter(l => l.type === 'spouse');

        const parentToChildren = {};
        const childToParents = {};
        pcLinks.forEach(l => {
            (parentToChildren[l.parent_id] = parentToChildren[l.parent_id] || []).push(l.child_id);
            (childToParents[l.child_id] = childToParents[l.child_id] || []).push(l.parent_id);
        });

        const hasParent = new Set(Object.keys(childToParents).map(Number));

        const marriageNodes = [];
        spLinks.forEach(sl => {
            const p2HasParent = hasParent.has(sl.person2_id);
            const p1HasParent = hasParent.has(sl.person1_id);
            let anchor, inlaw;
            if (!p1HasParent && p2HasParent) {
                anchor = sl.person2_id;
                inlaw = sl.person1_id;
            } else {
                anchor = sl.person1_id;
                inlaw = sl.person2_id;
            }

            marriageNodes.push({
                id: `m_${sl.id}`,
                relId: sl.id,
                p1: sl.person1_id,
                p2: sl.person2_id,
                anchor,
                inlaw,
                is_divorced: sl.is_divorced,
                married_date: sl.married_date,
                children: [],
                inlawChildren: [],
                virtual: false,
            });
        });

        NODES.forEach(child => {
            const parents = childToParents[child.id] || [];
            if (!parents.length) return;

            const fatherId = parents.find(pid => nodeMap[pid]?.gender === 'male');
            const motherId = parents.find(pid => nodeMap[pid]?.gender === 'female');
            let assigned = false;

            if (fatherId && motherId) {
                const mn = marriageNodes.find(m =>
                    (m.p1 === fatherId && m.p2 === motherId) ||
                    (m.p1 === motherId && m.p2 === fatherId)
                );
                if (mn) {
                    if (!mn.children.includes(child.id)) mn.children.push(child.id);
                    assigned = true;
                }
            }

            if (!assigned && parents.length === 1) {
                const singleId = parents[0];
                const mnAsInlaw = marriageNodes.find(m => m.inlaw === singleId);
                if (mnAsInlaw) {
                    if (!mnAsInlaw.inlawChildren.includes(child.id))
                        mnAsInlaw.inlawChildren.push(child.id);
                    assigned = true;
                }
                if (!assigned) {
                    let vmn = marriageNodes.find(m => m.virtual && m.anchor === singleId);
                    if (!vmn) {
                        vmn = {
                            id: `vm_${singleId}`,
                            relId: null,
                            p1: singleId,
                            p2: null,
                            anchor: singleId,
                            inlaw: null,
                            is_divorced: false,
                            children: [],
                            inlawChildren: [],
                            virtual: true,
                        };
                        marriageNodes.push(vmn);
                    }
                    if (!vmn.children.includes(child.id)) vmn.children.push(child.id);
                    assigned = true;
                }
            }

            if (!assigned) {
                const singleId = fatherId || motherId || parents[0];
                const mn = marriageNodes.find(m =>
                    (m.p1 === singleId || m.p2 === singleId) && !m.children.includes(child.id)
                );
                if (mn) {
                    mn.children.push(child.id);
                    assigned = true;
                }
            }

            if (!assigned) {
                const singleId = parents[0];
                let vmn = marriageNodes.find(m => m.virtual && m.anchor === singleId);
                if (!vmn) {
                    vmn = {
                        id: `vm_${singleId}`,
                        relId: null,
                        p1: singleId,
                        p2: null,
                        anchor: singleId,
                        inlaw: null,
                        is_divorced: false,
                        children: [],
                        inlawChildren: [],
                        virtual: true,
                    };
                    marriageNodes.push(vmn);
                }
                if (!vmn.children.includes(child.id)) vmn.children.push(child.id);
            }

            if (!assigned) {
                const singleId = parents[0];
                let vmn = marriageNodes.find(m => m.virtual && m.anchor === singleId);
                if (!vmn) {
                    vmn = {
                        id: `vm_${singleId}`, relId: null, p1: singleId, p2: null,
                        anchor: singleId, inlaw: null, is_divorced: false,
                        children: [], inlawChildren: [], virtual: true,
                    };
                    marriageNodes.push(vmn);
                }
                if (!vmn.children.includes(child.id)) vmn.children.push(child.id);
            }
        });

        // ─────────────────────────────────────────────────────────────────
        // JURUS AMPUH: URUTKAN ANAK KANDUNG BERDASARKAN TANGGAL LAHIR
        // ─────────────────────────────────────────────────────────────────
        marriageNodes.forEach(mn => {
            mn.children.sort((idA, idB) => {
                const nodeA = nodeMap[idA];
                const nodeB = nodeMap[idB];

                // Ambil tanggal lahir. Jika kosong, anggap lahirnya masa depan (Date.now())
                // agar ditaruh di paling kanan (dianggap termuda).
                const dateA = nodeA.birth_date ? new Date(nodeA.birth_date).getTime() : Date.now();
                const dateB = nodeB.birth_date ? new Date(nodeB.birth_date).getTime() : Date.now();

                return dateA - dateB; // Urutkan dari yang usianya paling tua ke muda
            });
        });

        const rootCandidates = NODES.filter(n => !hasParent.has(n.id));
        let rootNode;
        if (rootCandidates.length === 0) {
            rootNode = NODES.find(n => n.is_root) || NODES[0];
        } else if (rootCandidates.length === 1) {
            rootNode = rootCandidates[0];
        } else {
            rootNode = rootCandidates.find(n => n.is_root) ||
                rootCandidates.reduce((best, n) =>
                    (parentToChildren[n.id] || []).length > (parentToChildren[best.id] || []).length ? n : best
                );
        }

        marriageNodes.forEach(mn => {
            if ((mn.p1 === rootNode.id || mn.p2 === rootNode.id) && mn.anchor !== rootNode.id) {
                [mn.anchor, mn.inlaw] = [mn.inlaw, mn.anchor];
            }
        });

        const anchorMarriages = {};
        marriageNodes.forEach(mn => {
            (anchorMarriages[mn.anchor] = anchorMarriages[mn.anchor] || []).push(mn);
        });
        Object.values(anchorMarriages).forEach(arr =>
            arr.sort((a, b) => {
                if (a.married_date && b.married_date) return a.married_date.localeCompare(b.married_date);
                return (a.relId || 0) - (b.relId || 0);
            })
        );

        const memoW = {};
        const PAD = 10;

        function childRowWidth(children) {
            if (!children.length) return 0;
            return children.reduce((s, cid) => s + subtreeWidth(cid), 0) + (children.length - 1) * HGAP;
        }

        function subtreeWidth(personId) {
            if (memoW[personId] !== undefined) return memoW[personId];
            const myMn = anchorMarriages[personId] || [];

            if (!myMn.length) {
                memoW[personId] = NW;
                return NW;
            }

            const SPOUSE_GAP = 40;
            let currentX = 0;
            let anchorX = 0;

            myMn.forEach((mn, i) => {
                const cwM = childRowWidth(mn.children);
                const cwI = childRowWidth(mn.inlawChildren);
                const totalChildW = cwM + (cwI > 0 ? HGAP + cwI : 0);

                if (mn.inlaw && !mn.virtual) {
                    if (i === 0) {
                        const coupleWidth = (NW * 2) + SPOUSE_GAP;
                        const blockWidth = Math.max(coupleWidth, totalChildW);
                        const blockCenter = currentX + (blockWidth / 2);

                        // FIX: Menambahkan deklarasi variabel inlawX di sini
                        let inlawX;

                        if (myMn.length > 1) {
                            inlawX = blockCenter - (NW / 2) - (SPOUSE_GAP / 2);
                            anchorX = blockCenter + (NW / 2) + (SPOUSE_GAP / 2);
                        } else {
                            anchorX = blockCenter - (NW / 2) - (SPOUSE_GAP / 2);
                            inlawX = blockCenter + (NW / 2) + (SPOUSE_GAP / 2);
                        }

                        const mpX = blockCenter;
                        const childCenterX = mpX;
                        const childRightEdge = childCenterX + (totalChildW / 2);
                        const nodeRightEdge = Math.max(anchorX, inlawX) + (NW / 2);

                        currentX = Math.max(nodeRightEdge, childRightEdge) + HGAP;
                    } else {
                        const inlawX = anchorX + (i * (NW + SPOUSE_GAP));

                        const mpX = (anchorX + inlawX) / 2;
                        const childCenterX = currentX + (totalChildW / 2);

                        const childRightEdge = childCenterX + (totalChildW / 2);
                        const nodeRightEdge = inlawX + (NW / 2);

                        currentX = Math.max(nodeRightEdge, childRightEdge) + HGAP;
                    }
                } else {
                    const blockWidth = Math.max(NW, totalChildW);
                    const blockCenter = currentX + (blockWidth / 2);

                    if (i === 0) anchorX = blockCenter;

                    const mpX = blockCenter;
                    const childCenterX = mpX;
                    const childRightEdge = childCenterX + (totalChildW / 2);
                    const nodeRightEdge = anchorX + (NW / 2);

                    currentX = Math.max(nodeRightEdge, childRightEdge) + HGAP;
                }
            });

            const totalW = Math.max(NW, currentX - HGAP);
            memoW[personId] = totalW;
            return totalW;
        }

        subtreeWidth(rootNode.id);

        const nodePos = {};
        const marriagePos = {};
        const placed = new Set();

        function placePersonAt(personId, leftEdge, y) {
            if (placed.has(personId)) return;
            placed.add(personId);

            const myMn = anchorMarriages[personId] || [];

            if (!myMn.length) {
                nodePos[personId] = {
                    x: leftEdge + NW / 2,
                    y
                };
                return;
            }

            const SPOUSE_GAP = 40;
            let currentX = leftEdge;

            myMn.forEach((mn, i) => {
                const cwM = childRowWidth(mn.children);
                const cwI = childRowWidth(mn.inlawChildren);
                const totalChildW = cwM + (cwI > 0 ? HGAP + cwI : 0);

                let mpX;

                if (mn.inlaw && !mn.virtual) {
                    if (i === 0) {
                        const coupleWidth = (NW * 2) + SPOUSE_GAP;
                        const blockWidth = Math.max(coupleWidth, totalChildW);
                        const blockCenter = currentX + (blockWidth / 2);
                        let anchorX, inlawX;

                        if (myMn.length > 1) {
                            inlawX = blockCenter - (NW / 2) - (SPOUSE_GAP / 2);
                            anchorX = blockCenter + (NW / 2) + (SPOUSE_GAP / 2);
                        } else {
                            anchorX = blockCenter - (NW / 2) - (SPOUSE_GAP / 2);
                            inlawX = blockCenter + (NW / 2) + (SPOUSE_GAP / 2);
                        }

                        nodePos[personId] = {
                            x: anchorX,
                            y
                        };
                        if (!placed.has(mn.inlaw)) {
                            nodePos[mn.inlaw] = {
                                x: inlawX,
                                y
                            };
                            placed.add(mn.inlaw);
                        }

                        mpX = blockCenter;
                        marriagePos[mn.id] = {
                            x: mpX,
                            y
                        };
                        mn.childCenterX = mpX; // Anak simetris di bawah ortu pertama

                        const childRightEdge = mpX + (totalChildW / 2);
                        const nodeRightEdge = Math.max(anchorX, inlawX) + (NW / 2);
                        currentX = Math.max(nodeRightEdge, childRightEdge) + HGAP;

                    } else {
                        const anchorX = nodePos[personId].x;

                        // --- PERUBAHAN: Pasangan ke-2 ditempel tepat di sebelah kanan ---
                        const inlawX = anchorX + (i * (NW + SPOUSE_GAP));

                        if (!placed.has(mn.inlaw)) {
                            nodePos[mn.inlaw] = {
                                x: inlawX,
                                y
                            };
                            placed.add(mn.inlaw);
                        }

                        mpX = (anchorX + inlawX) / 2;
                        marriagePos[mn.id] = {
                            x: mpX,
                            y
                        };

                        // --- PERUBAHAN: Set tengah blok anak di area kosong baru ---
                        mn.childCenterX = currentX + (totalChildW / 2);

                        const childRightEdge = mn.childCenterX + (totalChildW / 2);
                        const nodeRightEdge = inlawX + (NW / 2);
                        currentX = Math.max(nodeRightEdge, childRightEdge) + HGAP;
                    }
                } else {
                    const blockWidth = Math.max(NW, totalChildW);
                    const blockCenter = currentX + (blockWidth / 2);

                    if (i === 0) {
                        nodePos[personId] = {
                            x: blockCenter,
                            y
                        };
                    }
                    mpX = blockCenter;
                    marriagePos[mn.id] = {
                        x: mpX,
                        y
                    };
                    mn.childCenterX = mpX;

                    const childRightEdge = mpX + (totalChildW / 2);
                    const nodeRightEdge = nodePos[personId].x + (NW / 2);
                    currentX = Math.max(nodeRightEdge, childRightEdge) + HGAP;
                }

                if (mn.children.length || mn.inlawChildren.length) {
                    const childY = y + NH + 40;
                    // --- PERUBAHAN: Mulai letakkan anak dari childCenterX, BUKAN mpX ---
                    let childLeft = mn.childCenterX - (totalChildW / 2);

                    mn.children.forEach(cid => {
                        const sw = subtreeWidth(cid);
                        placePersonAt(cid, childLeft, childY);
                        childLeft += sw + HGAP;
                    });

                    if (mn.inlawChildren.length) {
                        childLeft += HGAP;
                        mn.inlawChildren.forEach(cid => {
                            const sw = subtreeWidth(cid);
                            placePersonAt(cid, childLeft, childY);
                            childLeft += sw + HGAP;
                        });
                    }
                }
            });
        }

        placePersonAt(rootNode.id, -NW / 2, 0);

        // ─────────────────────────────────────────────────────────────────────
        // POTONGAN BARU: Interseptor Posisi Manual Orti/Anak
        // ─────────────────────────────────────────────────────────────────────
        window.customPositions = window.customPositions || {};

        // 1. Timpa posisi koordinat X dan Y jika user pernah menggesernya
        Object.keys(window.customPositions).forEach(id => {
            if (nodePos[id]) {
                nodePos[id].x = window.customPositions[id].x;
                nodePos[id].y = window.customPositions[id].y;
            }
        });

        // 2. Hitung ulang posisi lingkaran pernikahan agar tetap berada di tengah pasangan
        marriageNodes.forEach(mn => {
            const mp = marriagePos[mn.id];
            if (mp) {
                if (mn.p2 && !mn.virtual) {
                    const p1 = nodePos[mn.p1];
                    const p2 = nodePos[mn.p2];
                    if (p1 && p2) {
                        mp.x = (p1.x + p2.x) / 2;
                        mp.y = p1.y; // Tetap sejajar dengan tinggi kartu pasangan
                    }
                } else {
                    const p1 = nodePos[mn.p1];
                    if (p1) {
                        mp.x = p1.x;
                        mp.y = p1.y;
                    }
                }
            }
        });
        // ─────────────────────────────────────────────────────────────────────

        const allX = Object.values(nodePos).map(p => p.x);
        let floatX = (allX.length ? Math.max(...allX) : 0) + NW + HGAP * 2;
        NODES.forEach(n => {
            if (!nodePos[n.id]) {
                nodePos[n.id] = {
                    x: floatX,
                    y: 0
                };
                floatX += NW + HGAP;
            }
        });

        return {
            nodePos,
            marriagePos,
            marriageNodes
        };
    }

    // ═════════════════════════════════════════════════════════════════════
    // RENDER TREE
    // ═════════════════════════════════════════════════════════════════════
    window.renderTree = renderTree;

    function renderTree(preserveZoom = false) {
        g.selectAll('*').remove();

        if (!NODES.length) {
            g.append('text').attr('x', W() / 2).attr('y', H() / 2)
                .attr('text-anchor', 'middle').attr('fill', '#9ca3af').attr('font-size', 14)
                .text('Belum ada anggota. Tambahkan melalui tombol di atas.');
            return;
        }

        const {
            nodePos,
            marriagePos,
            marriageNodes
        } = computeLayout();

        drawPaperGrid(g);

        // ── 1. Garis spouse ───────────────────────────────────────────────
        marriageNodes.filter(mn => mn.p2 && !mn.virtual).forEach(mn => {
            const p1 = nodePos[mn.p1],
                p2 = nodePos[mn.p2],
                mp = marriagePos[mn.id];
            if (!p1 || !p2 || !mp) return;

            const color = mn.is_divorced ? '#ef4444' : '#f9a8d4';
            const dash = mn.is_divorced ? '6,3' : 'none';
            const leftP = p1.x <= p2.x ? p1 : p2;
            const rightP = p1.x <= p2.x ? p2 : p1;

            g.append('line')
                .attr('x1', leftP.x + NW / 2).attr('y1', leftP.y)
                .attr('x2', mp.x - 8).attr('y2', mp.y)
                .attr('stroke', color).attr('stroke-width', 1.5).attr('stroke-dasharray', dash);
            g.append('line')
                .attr('x1', mp.x + 8).attr('y1', mp.y)
                .attr('x2', rightP.x - NW / 2).attr('y2', rightP.y)
                .attr('stroke', color).attr('stroke-width', 1.5).attr('stroke-dasharray', dash);
        });

        // ── 2. Marriage node circles ──────────────────────────────────────
        marriageNodes.filter(mn => mn.p2 && !mn.virtual).forEach(mn => {
            const mp = marriagePos[mn.id];
            if (!mp) return;

            const marGrp = g.append('g').attr('class', 'marriage-node')
                .attr('transform', `translate(${mp.x},${mp.y})`)
                .attr('cursor', IS_ADMIN ? 'pointer' : 'default')
                .datum(mn);

            marGrp.append('circle').attr('r', 8)
                .attr('fill', mn.is_divorced ? '#ef4444' : '#f472b6')
                .attr('stroke', '#fff').attr('stroke-width', 2);

            if (mn.is_divorced) {
                marGrp.append('text').attr('text-anchor', 'middle').attr('dy', '0.35em')
                    .attr('fill', '#fff').attr('font-size', 9).attr('font-weight', 'bold').text('✕');
            }

            if (IS_ADMIN) {
                marGrp.on('click', function(event) {
                    event.stopPropagation();
                    showMarriagePopup(event, mn, mp);
                });
            }
            if (mn.married_date) {
                marGrp.append('title').text(`Menikah: ${mn.married_date}`);
            }
        });

        // ── 3. Garis parent-child ─────────────────────────────────────────
        marriageNodes.forEach(mn => {
            const mp = marriagePos[mn.id];
            if (!mp) return;

            // --- PERBAIKAN BARU: Hitung titik tengah pasangan (orang tua) secara dinamis ---
            // Cari tahu posisi X dan Y orang tua yang paling update setelah digeser
            const p1Pos = nodePos[mn.p1] || mp;
            const p2Pos = (mn.p2 && nodePos[mn.p2]) ? nodePos[mn.p2] : null;

            // Titik awal garis vertikal sekarang mengikuti pergerakan kotak orang tua!
            const dynamicParentX = p2Pos ? (p1Pos.x + p2Pos.x) / 2 : p1Pos.x;
            const dynamicParentY = p2Pos ? (p1Pos.y + p2Pos.y) / 2 : p1Pos.y;

            const bendY = dynamicParentY + 25; // Belokan dari titik Y orang tua

            // A. Relasi Anak Biasa
            if (mn.children?.length) {
                const childPositions = mn.children
                    .map(cid => nodePos[cid] ? {
                        ...nodePos[cid],
                        cid
                    } : null)
                    .filter(Boolean);

                if (childPositions.length) {
                    const minChildX = Math.min(...childPositions.map(p => p.x));
                    const maxChildX = Math.max(...childPositions.map(p => p.x));
                    const dynamicChildCenterX = (minChildX + maxChildX) / 2;

                    const minChildY = Math.min(...childPositions.map(p => p.y));
                    const junctionY = minChildY - NH / 2 - 20;

                    const sourceY = (mn.p2 && !mn.virtual) ? dynamicParentY + 8 : dynamicParentY + NH / 2;

                    // Garis utama berbelok (Orthogonal Path)
                    // PENTING: Sekarang menggunakan dynamicParentX, bukan mp.x yang statis
                    g.append('path')
                        .attr('d',
                            `M ${dynamicParentX} ${sourceY} L ${dynamicParentX} ${bendY} L ${dynamicChildCenterX} ${bendY} L ${dynamicChildCenterX} ${junctionY}`
                        )
                        .attr('fill', 'none')
                        .attr('stroke', '#6ee7b7')
                        .attr('stroke-width', 1.5);

                    // Garis horizontal pembagi ke masing-masing anak
                    const minX = Math.min(dynamicChildCenterX, ...childPositions.map(p => p.x));
                    const maxX = Math.max(dynamicChildCenterX, ...childPositions.map(p => p.x));
                    if (minX < maxX) {
                        g.append('line')
                            .attr('x1', minX).attr('y1', junctionY)
                            .attr('x2', maxX).attr('y2', junctionY)
                            .attr('stroke', '#6ee7b7').attr('stroke-width', 1.5);
                    }

                    // Garis vertikal pendek yang turun tepat ke kepala anak
                    childPositions.forEach(cp => {
                        g.append('line')
                            .attr('x1', cp.x).attr('y1', junctionY)
                            .attr('x2', cp.x).attr('y2', cp.y - NH / 2)
                            .attr('stroke', '#6ee7b7').attr('stroke-width', 1.5);
                    });
                }
            }

            // B. Relasi Anak Bawaan (Inlaw/Pasangan)
            if (mn.inlawChildren?.length && mn.inlaw && nodePos[mn.inlaw]) {
                const inlawPos = nodePos[mn.inlaw];
                const childPositions = mn.inlawChildren
                    .map(cid => nodePos[cid] ? {
                        ...nodePos[cid],
                        cid
                    } : null)
                    .filter(Boolean);

                if (childPositions.length) {
                    const minChildX = Math.min(...childPositions.map(p => p.x));
                    const maxChildX = Math.max(...childPositions.map(p => p.x));
                    const dynamicInlawChildCenter = (minChildX + maxChildX) / 2;

                    const minChildY = Math.min(...childPositions.map(p => p.y));
                    const junctionY = minChildY - NH / 2 - 20;

                    const inlawBendY = inlawPos.y + NH / 2 + 10;

                    g.append('path')
                        .attr('d',
                            `M ${inlawPos.x} ${inlawPos.y + NH / 2} L ${inlawPos.x} ${inlawBendY} L ${dynamicInlawChildCenter} ${inlawBendY} L ${dynamicInlawChildCenter} ${junctionY}`
                        )
                        .attr('fill', 'none')
                        .attr('stroke', '#6ee7b7')
                        .attr('stroke-width', 1.5);

                    const minX = Math.min(dynamicInlawChildCenter, ...childPositions.map(p => p.x));
                    const maxX = Math.max(dynamicInlawChildCenter, ...childPositions.map(p => p.x));
                    if (minX < maxX) {
                        g.append('line')
                            .attr('x1', minX).attr('y1', junctionY)
                            .attr('x2', maxX).attr('y2', junctionY)
                            .attr('stroke', '#6ee7b7').attr('stroke-width', 1.5);
                    }

                    childPositions.forEach(cp => {
                        g.append('line')
                            .attr('x1', cp.x).attr('y1', junctionY)
                            .attr('x2', cp.x).attr('y2', cp.y - NH / 2)
                            .attr('stroke', '#6ee7b7').attr('stroke-width', 1.5);
                    });
                }
            }
        });

        // ── 4. Node cards ─────────────────────────────────────────────────
        NODES.forEach(nd => {
            const pos = nodePos[nd.id];
            if (!pos) return;

            const grp = g.append('g').attr('class', 'node-g')
                .attr('transform', `translate(${pos.x},${pos.y})`)
                .datum(nd);

            // --- LOGIKA DRAG (MULTI-NODE SUPPORT) ---
            const dragBehavior = d3.drag()
                .on('start', function(event, d) {
                    if (!window.isDragMode) return;

                    // Cek: Apakah node yang diklik ini bagian dari grup seleksi?
                    if (!window.selectedNodes.has(d.id)) {
                        // Jika tidak, berarti user mau geser 1 node ini saja
                        window.dragGroup = [d.id];
                    } else {
                        // Jika iya, masukkan semua node yang terseleksi ke rombongan geser
                        window.dragGroup = Array.from(window.selectedNodes);
                    }

                    d3.select(this).raise().style('cursor', 'grabbing');
                })
                .on('drag', function(event, d) {
                    if (!window.isDragMode) return;

                    // Gunakan event.dx & event.dy (selisih pergerakan) bukan event.x agar semua bergeser searah
                    const dx = event.dx;
                    const dy = event.dy;

                    window.dragGroup.forEach(id => {
                        // Update posisi di dalam data lokal D3
                        if (nodePos[id]) {
                            nodePos[id].x += dx;
                            nodePos[id].y += dy;

                            // Pindahkan visual secara real-time untuk tiap node di grup
                            g.selectAll('.node-g').filter(n => n.id === id)
                                .attr('transform', `translate(${nodePos[id].x}, ${nodePos[id].y})`);

                            // Simpan ke memori global
                            window.customPositions[id] = {
                                x: nodePos[id].x,
                                y: nodePos[id].y
                            };
                        }
                    });
                })
                .on('end', function(event, d) {
                    if (!window.isDragMode) return;
                    d3.select(this).style('cursor', 'grab');
                    window.dragGroup = []; // Kosongkan grup rombongan setelah dilepas

                    renderTree(true); // Gambar ulang garis penghubungnya
                });

            grp.call(dragBehavior);

            // Set kursor berdasarkan mode saat ini
            grp.style('cursor', window.isDragMode ? 'grab' : (IS_ADMIN ? 'pointer' : 'default'));
            // ─────────────────────────────────────────────────────────────────

            // Background Card
            const isSelected = window.selectedNodes && window.selectedNodes.has(nd.id);
            grp.append('rect').attr('class', isSelected ? 'node-card selected' : 'node-card')
                .attr('x', -NW / 2).attr('y', -NH / 2).attr('width', NW).attr('height', NH).attr('rx', 14)
                .attr('fill', nd.gender === 'male' ? '#eff6ff' : '#fdf2f8')
                .attr('stroke', nd.gender === 'male' ? '#bfdbfe' : '#f9a8d4')
                .attr('stroke-width', 1.5);

            // Header Leluhur Utama
            if (nd.is_root) {
                grp.append('rect').attr('x', -NW / 2).attr('y', -NH / 2).attr('width', NW).attr('height', 17)
                    .attr('rx', 14).attr('fill', '#059669');
                grp.append('rect').attr('x', -NW / 2).attr('y', -NH / 2 + 9).attr('width', NW).attr('height', 8)
                    .attr('fill', '#059669');
                grp.append('text').attr('y', -NH / 2 + 13).attr('text-anchor', 'middle').attr('fill', '#fff')
                    .attr('font-size', 8).attr('font-weight', '600').attr('letter-spacing', '0.06em').text(
                        'LELUHUR UTAMA');
            }

            // Avatar/Foto
            const photoY = nd.is_root ? -NH / 2 + 26 : -NH / 2 + 10;
            if (nd.photo) {
                const cid = `cp-${nd.id}`;
                grp.append('clipPath').attr('id', cid).append('circle').attr('cx', 0).attr('cy', photoY + 22)
                    .attr('r', 24);
                grp.append('image').attr('href', nd.photo).attr('x', -24).attr('y', photoY).attr('width', 48)
                    .attr('height', 48).attr('preserveAspectRatio', 'xMidYMid slice').attr('clip-path',
                        `url(#${cid})`);
            } else {
                grp.append('circle').attr('cx', 0).attr('cy', photoY + 22).attr('r', 24)
                    .attr('fill', nd.gender === 'male' ? '#dbeafe' : '#fce7f3');
                grp.append('text').attr('y', photoY + 29).attr('text-anchor', 'middle').attr('font-size', 20)
                    .text(nd.gender === 'male' ? '👨' : '👩');
            }

            // ── Potongan Baru: Teks Nama & Tahun Menggunakan HTML ──
            const nameY = photoY + 52; // Titik awal area teks dimulai setelah avatar
            const foWidth = NW - 8; // Lebar area teks (diberi padding kanan-kiri)
            const foHeight = (NH / 2) - nameY - 8;

            const fo = grp.append('foreignObject')
                .attr('x', -foWidth / 2)
                .attr('y', nameY)
                .attr('width', foWidth)
                .attr('height', foHeight);

            // Injeksi HTML (div) ke dalam SVG
            const textContainer = fo.append('xhtml:div')
                .style('display', 'flex')
                .style('flex-direction', 'column')
                .style('justify-content', 'center') // Membuat teks otomatis seimbang di tengah
                .style('align-items', 'center')
                .style('text-align', 'center')
                .style('width', '100%')
                .style('height', '100%')
                .style('font-family', 'sans-serif')
                .style('line-height', '1.1');

            // Elemen Nama (Otomatis Wrap & Auto-Ellipsis jika terlalu panjang)
            textContainer.append('xhtml:div')
                .style('font-size', '11px')
                .style('font-weight', '600')
                .style('color', '#1f2937')
                .style('width', '100%')
                // Trik CSS untuk membatasi maksimal 2 baris, sisanya jadi "..."
                .style('display', '-webkit-box')
                .style('-webkit-line-clamp', '2')
                .style('-webkit-box-orient', 'vertical')
                .style('overflow', 'hidden')
                .text(nd.name);

            // Elemen Tahun Lahir (Posisinya otomatis turun mengikuti panjang nama)
            textContainer.append('xhtml:div')
                .style('font-size', '10px')
                .style('color', '#9ca3af')
                .style('margin-top', '6px') // Jarak aman di bawah nama
                .text(nd.birth_date ? nd.birth_date.split(' ').pop() : '');

            // Indikator Wafat (Dekor background abu-abu di bawah)
            if (nd.death_date) {
                const almWidth = 36;
                const almHeight = 16;
                // Posisikan pas di garis border bawah kartu
                const almY = 0 - NH / 2 - (almHeight / 2);

                // Background Kapsul
                grp.append('rect')
                    .attr('x', NW / 2 - almWidth + 2)
                    .attr('y', almY)
                    .attr('width', almWidth)
                    .attr('height', almHeight)
                    .attr('rx', 8) // Membuat sudutnya membulat (pill shape)
                    .attr('fill', '#6b7280');

                // Teks "Alm."
                grp.append('text')
                    .attr('x', NW / 2 - almWidth / 2 + 2)
                    .attr('y', almY + 11)
                    .attr('text-anchor', 'middle')
                    .attr('fill', '#ffffff')
                    .attr('font-size', 9)
                    .attr('font-weight', 'bold')
                    .text('Alm.');
            }

            // Interaksi Klik & Multi-Select
            grp.on('click', function(event) {
                event.stopPropagation();

                // Jika menahan tombol CTRL (Windows) atau CMD (Mac)
                if (event.ctrlKey || event.metaKey) {
                    const cardRect = d3.select(this).select('.node-card');
                    if (window.selectedNodes.has(nd.id)) {
                        window.selectedNodes.delete(nd.id); // Hapus dari seleksi
                        cardRect.classed('selected', false);
                    } else {
                        window.selectedNodes.add(nd.id); // Tambahkan ke seleksi
                        cardRect.classed('selected', true);
                    }
                    return; // Hentikan eksekusi (jangan buka modal detail)
                }

                // Jika klik biasa (tanpa CTRL) tapi ada node yang terseleksi, bersihkan seleksinya
                if (window.selectedNodes.size > 0) {
                    window.selectedNodes.clear();
                    d3.selectAll('.node-card').classed('selected', false);
                }

                if (window.isDragMode) return;
                showDetail(nd);
            });
        });

        // autoCenter(Object.values(nodePos));

        if (!preserveZoom) {
            // --- BACA DARI SESSION STORAGE ---
            const pendingId = sessionStorage.getItem('pendingFocusNodeId');
            let targetNode = null;

            if (pendingId && nodePos[pendingId]) {
                targetNode = NODES.find(n => n.id == pendingId);
            }

            // Jika tidak ada ID di session storage, default ke Root Node
            if (!targetNode) {
                targetNode = NODES.find(n => n.is_root) || NODES[0];
            }

            // Jalankan Zoom ke targetNode
            if (targetNode && nodePos[targetNode.id]) {
                const pos = nodePos[targetNode.id];
                const targetScale = 0.8;
                const viewW = W();
                const tx = viewW / 2 - pos.x * targetScale;
                const ty = 120 - pos.y * targetScale;

                if (pendingId) {
                    svg.call(zoomB.transform, d3.zoomIdentity.translate(tx, ty).scale(targetScale));
                    sessionStorage.removeItem('pendingFocusNodeId');
                    setTimeout(() => pulseNode(targetNode.id), 300);
                } else {
                    svg.call(zoomB.transform, d3.zoomIdentity.translate(tx, ty).scale(targetScale));
                }
            }
        }

        // Simpan nodePos ke global agar bisa diakses zoomToNode
        lastNodePos = nodePos;
    }

    function autoCenter(positions) {
        if (!positions.length) return;
        const xs = positions.map(p => p.x),
            ys = positions.map(p => p.y);
        const minX = Math.min(...xs),
            maxX = Math.max(...xs);
        const minY = Math.min(...ys),
            maxY = Math.max(...ys);
        const tw = maxX - minX + NW + 80,
            th = maxY - minY + NH + 80;
        const scale = Math.min(W() / tw, H() / th, 1);
        svg.call(zoomB.transform, d3.zoomIdentity
            .translate(W() / 2 - ((minX + maxX) / 2) * scale, 80 - minY * scale)
            .scale(scale));
    }

    window.resetView = () => {
        const rootNode = NODES.find(n => n.is_root) || NODES[0];
        if (rootNode && lastNodePos[rootNode.id]) {
            const pos = lastNodePos[rootNode.id];
            const targetScale = 0.8; // Sesuaikan dengan skala default di atas
            const tx = W() / 2 - pos.x * targetScale;
            const ty = 120 - pos.y * targetScale;

            // Menggunakan animasi transition() agar pergeserannya halus
            svg.transition().duration(500).call(zoomB.transform,
                d3.zoomIdentity.translate(tx, ty).scale(targetScale)
            );
        }
    };

    let lastNodePos = {};

    renderTree();

    // ═════════════════════════════════════════════════════════════════════
    // ZOOM TO NODE  (dari hasil pencarian)
    // ═════════════════════════════════════════════════════════════════════
    let highlightTimer = null;

    function zoomToNode(nodeData) {
        const pos = lastNodePos[nodeData.id];
        if (!pos) return;

        const targetScale = 0.8;
        const navH = document.getElementById('navbar').offsetHeight;
        const viewW = W();
        const viewH = window.innerHeight - navH;

        const tx = viewW / 2 - pos.x * targetScale;
        const ty = navH + viewH / 3 - pos.y * targetScale;

        svg.transition().duration(600).ease(d3.easeCubicInOut)
            .call(zoomB.transform, d3.zoomIdentity.translate(tx, ty).scale(targetScale))
            .on('end', () => pulseNode(nodeData.id));
    }

    function pulseNode(nodeId) {
        // Hapus kedua class highlight dari semua node terlebih dahulu
        g.selectAll('.node-card').classed('highlight-male highlight-female', false);
        if (highlightTimer) clearTimeout(highlightTimer);

        // Cari node target, lalu cek gendernya untuk menentukan warna highlight
        g.selectAll('.node-g')
            .filter(d => d.id === nodeId)
            .select('.node-card')
            .each(function(d) {
                // D3.js memungkinkan kita membaca d.gender secara langsung
                const highlightClass = d.gender === 'male' ? 'highlight-male' : 'highlight-female';
                d3.select(this).classed(highlightClass, true);
            });

        // Auto matikan efek hover setelah 3 detik
        highlightTimer = setTimeout(() => {
            g.selectAll('.node-card').classed('highlight-male highlight-female', false);
        }, 3000);
    }

    // ═════════════════════════════════════════════════════════════════════
    // MARRIAGE POPUP & ACTIONS
    // ═════════════════════════════════════════════════════════════════════
    let activeMarriage = null;
    let initialMarriageDate = ""; // Menyimpan tanggal asli sebelum diedit

    // Fungsi bantuan untuk memaksa format tanggal menjadi YYYY-MM-DD
    function formatDateForInput(dateString) {
        if (!dateString) return "";

        const d = new Date(dateString);
        // Jika tanggal tidak valid, kembalikan string aslinya agar tidak error
        if (isNaN(d.getTime())) return dateString;

        const yyyy = d.getFullYear();
        const mm = String(d.getMonth() + 1).padStart(2, '0');
        const dd = String(d.getDate()).padStart(2, '0');

        return `${yyyy}-${mm}-${dd}`;
    }

    function showMarriagePopup(event, mn, pos) {
        if (window.isDragMode) return;
        activeMarriage = mn; // Set tanggal awal
        initialMarriageDate = formatDateForInput(mn.married_date);
        hideMarriagePopup();

        const svgRect = document.getElementById('tree-svg').getBoundingClientRect();
        const transform = d3.zoomTransform(svg.node());
        const screenX = transform.applyX(pos.x) + svgRect.left;
        const screenY = transform.applyY(pos.y) + svgRect.top;

        const mpopup = document.getElementById('marriage-popup');

        // Set teks perceraian
        document.getElementById('mp-divorce-text').textContent = mn.is_divorced ? 'Batalkan Cerai' : 'Tandai Cerai';

        // Isi input dengan tanggal saat ini (atau kosongkan)
        document.getElementById('mp-date-input').value = initialMarriageDate;

        // Kembalikan tombol ke mode "Tutup"
        setButtonState('tutup');

        mpopup.style.left = (screenX + 16) + 'px';
        mpopup.style.top = (screenY - 20) + 'px';
        mpopup.classList.add('open');
    }

    function hideMarriagePopup() {
        document.getElementById('marriage-popup').classList.remove('open');
    }

    // Fungsi mengubah tampilan tombol Tutup/Simpan
    function setButtonState(state) {
        const icon = document.getElementById('mp-action-icon');
        const text = document.getElementById('mp-action-text');

        if (state === 'simpan') {
            icon.className = 'ti ti-device-floppy'; // Ikon save (pastikan Anda pakai tabler-icons)
            icon.style.color = '#10b981'; // Warna hijau
            text.textContent = 'Simpan';
        } else {
            icon.className = 'ti ti-x';
            icon.style.color = '#6b7280'; // Warna abu-abu
            text.textContent = 'Tutup';
        }
    }

    // Pantau jika user mengetik/mengubah input tanggal
    document.getElementById('mp-date-input').addEventListener('input', function() {
        if (this.value.trim() !== initialMarriageDate.trim()) {
            setButtonState('simpan');
        } else {
            setButtonState('tutup');
        }
    });

    // Aksi ketika tombol Tutup / Simpan diklik
    document.getElementById('mp-action-btn').onclick = async function() {
        const actionText = document.getElementById('mp-action-text').textContent;

        if (actionText === 'Simpan') {
            // Mode Simpan
            const newDate = document.getElementById('mp-date-input').value.trim();
            document.getElementById('marriage-popup').classList.remove('open');

            try {
                // PASTIKAN MENGUBAH URL INI SESUAI ROUTE LARAVEL ANDA
                const updateUrl = `/family-admin/marriages/${activeMarriage.relId}/date`;

                const res = await fetch(updateUrl, {
                    method: 'PATCH',
                    headers: {
                        'X-CSRF-TOKEN': CSRF,
                        'X-Requested-With': 'XMLHttpRequest',
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        married_date: newDate
                    })
                });

                const json = await res.json();
                if (json.success) {
                    showToast('Tanggal pernikahan berhasil disimpan!');
                    setTimeout(() => window.location.reload(), 800);
                } else {
                    showToast('Gagal menyimpan tanggal', true);
                }
            } catch (e) {
                showToast('Terjadi kesalahan jaringan', true);
            }
        } else {
            // Mode Tutup
            hideMarriagePopup();
        }
    };

    // ═════════════════════════════════════════════════════════════════════
    // DETAIL MODAL  (with inline admin actions)
    // ═════════════════════════════════════════════════════════════════════
    let currentDetailNode = null;

    // ── Helpers ───────────────────────────────────────────────────────────
    function parseLocalDate(str) {
        // Format dari backend: "dd M Y" misal "12 Jan 1970" atau "12 January 1970"
        if (!str) return null;
        const d = new Date(str);
        return isNaN(d.getTime()) ? null : d;
    }

    function calcAge(birthStr, deathStr = null) {
        const birth = parseLocalDate(birthStr);
        if (!birth) return null;
        const end = deathStr ? (parseLocalDate(deathStr) || new Date()) : new Date();
        let age = end.getFullYear() - birth.getFullYear();
        const m = end.getMonth() - birth.getMonth();
        if (m < 0 || (m === 0 && end.getDate() < birth.getDate())) age--;
        return age >= 0 ? age : null;
    }

    function showDetail(data) {
        currentDetailNode = data;

        // Reset relation search
        document.getElementById('dm-relation-input').value = '';
        document.getElementById('dm-relation-result').style.display = 'none';
        document.getElementById('dm-relation-dropdown').classList.remove('open');

        document.getElementById('dm-name').textContent = data.name;
        const badge = document.getElementById('dm-badge');
        badge.textContent = data.gender === 'male' ? '♂ Laki-laki' : '♀ Perempuan';
        badge.style.cssText = data.gender === 'male' ?
            'background:#dbeafe;color:#1e40af' :
            'background:#fce7f3;color:#9d174d';

        const photo = document.getElementById('dm-photo'),
            ph = document.getElementById('dm-photo-ph');
        if (data.photo) {
            photo.src = data.photo;
            photo.style.display = 'block';
            ph.style.display = 'none';
        } else {
            photo.style.display = 'none';
            ph.style.display = 'flex';
            ph.textContent = data.gender === 'male' ? '👨' : '👩';
            ph.style.background = data.gender === 'male' ? '#dbeafe' : '#fce7f3';
        }

        // TTL
        document.getElementById('dm-ttl').textContent = [data.birth_place, data.birth_date].filter(Boolean).join(
            ', ') || '-';

        // Usia
        const age = calcAge(data.birth_date, data.death_date);
        document.getElementById('dm-age').textContent = age !== null ?
            (data.death_date ? `${age} tahun (saat wafat)` : `${age} tahun`) :
            '-';

        // Wafat — tampil hanya jika sudah wafat
        const deathRow = document.getElementById('dm-death-row');
        if (data.death_date) {
            document.getElementById('dm-death').textContent = data.death_date;
            deathRow.style.display = 'flex';
        } else {
            deathRow.style.display = 'none';
        }

        // Orang tua
        const parentRels = LINKS.filter(l => l.type === 'parent_child' && l.child_id === data.id);
        const parents = parentRels.map(r => NODES.find(n => n.id === r.parent_id)).filter(Boolean);
        const parentsRow = document.getElementById('dm-parents-row');
        if (parents.length) {
            document.getElementById('dm-parents').textContent = parents.map(p => p.name).join(' & ');
            parentsRow.style.display = 'flex';
        } else {
            parentsRow.style.display = 'none';
        }

        // Pasangan
        const spouseRels = LINKS.filter(l =>
            l.type === 'spouse' && (l.person1_id === data.id || l.person2_id === data.id)
        );
        const spouses = spouseRels.map(l => {
            const sid = l.person1_id === data.id ? l.person2_id : l.person1_id;
            const sp = NODES.find(n => n.id === sid);
            if (!sp) return null;
            return l.is_divorced ? `${sp.name} (cerai)` : sp.name;
        }).filter(Boolean);
        const spousesRow = document.getElementById('dm-spouses-row');
        if (spouses.length) {
            // Label dinamis: suami dari / istri dari
            const spouseLabel = data.gender === 'male' ? 'Suami dari' : 'Istri dari';
            document.getElementById('dm-spouse-label').textContent = spouseLabel;
            document.getElementById('dm-spouses').textContent = spouses.join(', ');
            spousesRow.style.display = 'flex';
        } else {
            spousesRow.style.display = 'none';
        }

        // ── RESET SEMUA ACCORDION SETIAP KALI MODAL DIBUKA NYALA ──
        document.querySelectorAll('.dm-accordion-content').forEach(el => el.classList.add('hidden'));
        document.querySelectorAll('.accordion-chevron').forEach(el => el.classList.remove('rotate-180'));

        // Ambil relasi anak langsung
        const childRels = LINKS.filter(l => l.type === 'parent_child' && l.parent_id === data.id);
        const childrenRow = document.getElementById('dm-children-row');

        let childrenIds = [];
        let inlawNodes = [];
        let grandchildNodes = [];
        let greatgrandchildNodes = [];

        if (childRels.length) {
            document.getElementById('dm-children').textContent = `${childRels.length} orang`;
            childrenRow.style.display = 'flex';

            childrenIds = childRels.map(r => r.child_id);

            // 1. Dapatkan Node Anak Kandung & Render ke List
            const childrenNodes = childrenIds.map(cid => NODES.find(n => n.id === cid)).filter(Boolean);
            document.getElementById('dm-children-list').innerHTML = childrenNodes.map(c => `
                    <div class="dm-accordion-item">
                        <span>${c.gender === 'male' ? '👦' : '👧'}</span>
                        <span class="hover:underline cursor-pointer text-[#04342C] font-medium" onclick="zoomToNodeFromModal('${c.id}')">${c.name}</span>
                    </div>
                `).join('');

            // 2. Dapatkan Node Menantu (Spouse dari Anak)
            const inlawRels = LINKS.filter(l =>
                l.type === 'spouse' && (childrenIds.includes(l.person1_id) || childrenIds.includes(l.person2_id))
            );
            inlawNodes = inlawRels.map(l => {
                const spouseId = childrenIds.includes(l.person1_id) ? l.person2_id : l.person1_id;
                return NODES.find(n => n.id === spouseId);
            }).filter(Boolean);

            if (inlawNodes.length) {
                document.getElementById('dm-inlaws-list').innerHTML = inlawNodes.map(i => `
                        <div class="dm-accordion-item">
                            <span>👩‍❤️‍👨</span>
                            <span class="hover:underline cursor-pointer text-[#04342C] font-medium" onclick="zoomToNodeFromModal('${i.id}')">${i.name}</span>
                        </div>
                    `).join('');
            }

            // 3. Dapatkan Node Cucu
            const grandchildRels = LINKS.filter(l => l.type === 'parent_child' && childrenIds.includes(l.parent_id));
            const grandchildrenIds = grandchildRels.map(r => r.child_id);
            grandchildNodes = grandchildrenIds.map(gid => NODES.find(n => n.id === gid)).filter(Boolean);

            if (grandchildNodes.length) {
                document.getElementById('dm-grandchildren-list').innerHTML = grandchildNodes.map(g => `
                        <div class="dm-accordion-item">
                            <span>${g.gender === 'male' ? '👦' : '👧'}</span>
                            <span class="hover:underline cursor-pointer text-[#04342C] font-medium" onclick="zoomToNodeFromModal('${g.id}')">${g.name}</span>
                        </div>
                    `).join('');

                // 4. Dapatkan Node Cicit
                const greatgrandchildRels = LINKS.filter(l => l.type === 'parent_child' && grandchildrenIds.includes(l
                    .parent_id));
                greatgrandchildNodes = greatgrandchildRels.map(r => NODES.find(n => n.id === r.child_id)).filter(
                    Boolean);

                if (greatgrandchildNodes.length) {
                    document.getElementById('dm-greatgrandchildren-list').innerHTML = greatgrandchildNodes.map(gg => `
                            <div class="dm-accordion-item">
                                <span>👶</span>
                                <span class="hover:underline cursor-pointer text-[#04342C] font-medium" onclick="zoomToNodeFromModal('${gg.id}')">${gg.name}</span>
                            </div>
                        `).join('');
                }
            }
        } else {
            childrenRow.style.display = 'none';
        }

        // Tampilkan baris Menantu jika ada
        const inlawsRow = document.getElementById('dm-inlaws-row');
        if (inlawNodes.length > 0) {
            document.getElementById('dm-inlaws').textContent = `${inlawNodes.length} orang`;
            inlawsRow.style.display = 'flex';
        } else {
            inlawsRow.style.display = 'none';
        }

        // Tampilkan baris Cucu jika ada
        const grandchildrenRow = document.getElementById('dm-grandchildren-row');
        if (grandchildNodes.length > 0) {
            document.getElementById('dm-grandchildren').textContent = `${grandchildNodes.length} orang`;
            grandchildrenRow.style.display = 'flex';
        } else {
            grandchildrenRow.style.display = 'none';
        }

        // Tampilkan baris Cicit jika ada
        const greatgrandchildrenRow = document.getElementById('dm-greatgrandchildren-row');
        if (greatgrandchildNodes.length > 0) {
            document.getElementById('dm-greatgrandchildren').textContent = `${greatgrandchildNodes.length} orang`;
            greatgrandchildrenRow.style.display = 'flex';
        } else {
            greatgrandchildrenRow.style.display = 'none';
        }

        // ── FITUR PENCARIAN MAHRAM ──────────────────────────────────────
        const mahramRow = document.getElementById('dm-mahram-row');
        const targetGender = data.gender === 'male' ? 'female' : 'male';
        const isMale = data.gender === 'male';
        const graph = buildGraph();
        const mahrams = new Map(); // Untuk mencegah duplikat: id -> { node, reason }

        function addMahram(id, reason) {
            if (id == data.id) return;
            const n = NODES.find(x => x.id == id);
            if (n && n.gender === targetGender && !mahrams.has(id)) {
                mahrams.set(id, {
                    node: n,
                    reason
                });
            }
        }

        // Fungsi Pembantu Navigasi Graph (Naik & Turun tanpa batas)
        function getAscendants(startId) {
            let res = new Set();
            let queue = graph[startId] ? [...graph[startId].parents] : [];
            while (queue.length > 0) {
                let curr = queue.shift();
                if (!res.has(curr)) {
                    res.add(curr);
                    if (graph[curr]) queue.push(...graph[curr].parents);
                }
            }
            return Array.from(res);
        }

        function getDescendants(startId) {
            let res = new Set();
            let queue = graph[startId] ? [...graph[startId].children] : [];
            while (queue.length > 0) {
                let curr = queue.shift();
                if (!res.has(curr)) {
                    res.add(curr);
                    if (graph[curr]) queue.push(...graph[curr].children);
                }
            }
            return Array.from(res);
        }

        function getSiblings(id) {
            let sibs = new Set();
            if (graph[id]) {
                graph[id].parents.forEach(pId => {
                    if (graph[pId]) graph[pId].children.forEach(cId => {
                        if (cId != id) sibs.add(cId);
                    });
                });
            }
            return Array.from(sibs);
        }

        // 1 & 2. Garis Nasab (Lurus ke atas dan ke bawah)
        const ascendants = getAscendants(data.id);
        ascendants.forEach(id => addMahram(id, isMale ? 'Ibu / Nenek (Leluhur)' : 'Ayah / Kakek (Leluhur)'));

        const descendants = getDescendants(data.id);
        descendants.forEach(id => addMahram(id, isMale ? 'Anak / Cucu (Keturunan)' : 'Anak / Cucu (Keturunan)'));

        // 3. Saudara Kandung / Tiri
        const siblings = getSiblings(data.id);
        siblings.forEach(id => addMahram(id, isMale ? 'Saudari Perempuan' : 'Saudara Laki-laki'));

        // 4 & 5. Keponakan (Keturunan dari Saudara)
        siblings.forEach(sibId => {
            getDescendants(sibId).forEach(id => addMahram(id, 'Keponakan / Keturunan Saudara'));
        });

        // 6 & 7. Paman / Bibi (Saudara dari Leluhur)
        ascendants.forEach(ascId => {
            getSiblings(ascId).forEach(id => addMahram(id, isMale ? 'Bibi (dari jalur orang tua)' :
                'Paman (dari jalur orang tua)'));
        });

        // 8. Mertua (Leluhur dari semua pasangan, termasuk mantan)
        if (graph[data.id]) {
            graph[data.id].spouses.forEach(spId => {
                getAscendants(spId).forEach(id => addMahram(id, isMale ? 'Mertua / Leluhur Istri' :
                    'Mertua / Leluhur Suami'));
            });
        }

        // 9. Menantu (Pasangan dari semua keturunan)
        descendants.forEach(descId => {
            if (graph[descId]) {
                graph[descId].spouses.forEach(spId => addMahram(spId, isMale ? 'Menantu (Istri keturunan)' :
                    'Menantu (Suami keturunan)'));
            }
        });

        // 10. Ayah / Ibu Tiri (Pasangan dari Leluhur)
        ascendants.forEach(ascId => {
            if (graph[ascId]) {
                graph[ascId].spouses.forEach(spId => {
                    if (!ascendants.includes(spId)) {
                        addMahram(spId, isMale ? 'Ibu Tiri' : 'Ayah Tiri');
                    }
                });
            }
        });

        // 11. Anak Tiri (Anak dari pasangan yang BUKAN anak orang ini)
        if (graph[data.id]) {
            graph[data.id].spouses.forEach(spId => {
                if (graph[spId]) {
                    graph[spId].children.forEach(cId => {
                        if (!graph[data.id].children.has(cId)) {
                            addMahram(cId, 'Anak/Cucu Tiri (syarat: ortu sudah dukhul)');
                            // Keturunan dari anak tiri juga mahram
                            getDescendants(cId).forEach(descId => addMahram(descId,
                                'Keturunan Tiri (syarat: ortu sudah dukhul)'));
                        }
                    });
                }
            });
        }

        // 12. Ipar (Mahram Mu'aqqat / Sementara - Hanya untuk pasangan yang belum cerai)
        const activeSpouses = LINKS.filter(l => l.type === 'spouse' && !l.is_divorced && (l.person1_id == data.id || l
                .person2_id == data.id))
            .map(l => l.person1_id == data.id ? l.person2_id : l.person1_id);
        activeSpouses.forEach(spId => {
            getSiblings(spId).forEach(id => addMahram(id, isMale ? 'Saudari Ipar (Mahram Sementara)' :
                'Saudara Ipar (Mahram Sementara)'));
        });

        // TAMPILKAN KE UI
        if (mahrams.size > 0) {
            document.getElementById('dm-mahram').textContent = `${mahrams.size} orang`;
            mahramRow.style.display = 'flex';

            document.getElementById('dm-mahram-list').innerHTML = Array.from(mahrams.values()).map(m => `
                <div class="dm-accordion-item flex items-center justify-between w-full gap-4 pb-2 border-b border-gray-50 last:border-b-0">
                    <!-- Sisi Kiri: Icon dan Nama -->
                    <div class="flex items-center gap-1.5 min-w-0">
                        <span class="shrink-0">${m.node.gender === 'male' ? '👦' : '👧'}</span>
                        <span class="hover:underline cursor-pointer text-[#04342C] font-semibold break-words" onclick="zoomToNodeFromModal('${m.node.id}')">
                            ${m.node.name}
                        </span>
                    </div>

                    <!-- Sisi Kanan: Alasan -->
                    <span class="text-[10px] text-gray-500 italic text-right shrink-0 max-w-[45%] break-words">
                        ${m.reason}
                    </span>
                </div>
            `).join('');
        } else {
            mahramRow.style.display = 'none';
        }
        // ── AKHIR FITUR MAHRAM ──────────────────────────────────────────

        // Bio
        const bw = document.getElementById('dm-bio-wrap');
        if (data.bio) {
            document.getElementById('dm-bio').textContent = data.bio;
            bw.style.display = 'block';
        } else {
            bw.style.display = 'none';
        }

        // ── Render admin buttons ──────────────────────────────────────
        const adminSection = document.getElementById('dm-admin-section');
        const adminGrid = document.getElementById('dm-admin-grid');
        adminGrid.innerHTML = '';

        if (IS_ADMIN) {
            const hasSpouse = spouseRels.length > 0;
            const hasFather = parents.some(p => p.gender === 'male');
            const hasMother = parents.some(p => p.gender === 'female');

            // Cek apakah person ini adalah menantu:
            // menantu = punya pasangan (spouse) yang merupakan anak kandung dari seseorang,
            // DAN dirinya sendiri tidak punya orang tua di tree ini (inlaw/dari luar)
            const isMenantu = spouseRels.some(sl => {
                const spouseId = sl.person1_id === data.id ? sl.person2_id : sl.person1_id;
                // pasangan punya orang tua di tree → pasangan adalah anak kandung → data adalah menantu
                return LINKS.some(l => l.type === 'parent_child' && l.child_id === spouseId);
            }) && parents.length === 0;

            // Cek apakah person ini adalah orang tua dari seseorang
            const isParent = childRels.length > 0;

            const btns = [{
                    label: 'Edit',
                    icon: 'ti-edit',
                    cls: 'blue',
                    action: () => {
                        closeDetail();
                        openPanel('edit', data.id);
                    }
                },
                // Tambah pasangan: sembunyikan jika menantu
                !isMenantu && {
                    label: data.gender === 'male' ? 'Tambah Istri' : 'Tambah Suami',
                    icon: 'ti-heart',
                    cls: 'pink',
                    action: () => {
                        closeDetail();
                        openPanel('spouse', null, data);
                    }
                },
                hasSpouse && {
                    label: 'Tambah Anak',
                    icon: 'ti-user-plus',
                    cls: 'green',
                    action: () => {
                        closeDetail();
                        openPanel('child', null, data);
                    }
                },
                !hasFather && {
                    label: 'Tambah Ayah',
                    icon: 'ti-arrow-up',
                    cls: 'green',
                    action: () => {
                        closeDetail();
                        openPanel('parent', null, data, 'male');
                    }
                },
                !hasMother && {
                    label: 'Tambah Ibu',
                    icon: 'ti-arrow-up',
                    cls: 'green',
                    action: () => {
                        closeDetail();
                        openPanel('parent', null, data, 'female');
                    }
                },
                // Hapus: hanya tampil jika BUKAN orang tua dari siapapun
                !isParent && {
                    label: 'Hapus',
                    icon: 'ti-trash',
                    cls: 'red',
                    action: () => {
                        closeDetail();
                        confirmDelete(data.id, data.name);
                    }
                },
            ].filter(Boolean);

            btns.forEach(btn => {
                const el = document.createElement('button');
                el.className = `dm-admin-btn ${btn.cls}`;
                el.innerHTML = `<i class="ti ${btn.icon}"></i>${btn.label}`;
                el.onclick = btn.action;
                adminGrid.appendChild(el);
            });

            // Hapus info lama jika ada
            const oldInfo = adminGrid.parentElement.querySelector('.dm-admin-info');
            if (oldInfo) oldInfo.remove();

            // Info jika hapus disembunyikan
            if (isParent) {
                const info = document.createElement('p');
                info.className = 'dm-admin-info';
                info.style.cssText =
                    'font-size:11px;color:#9ca3af;margin:8px 0 0;display:flex;align-items:center;gap:4px';
                info.innerHTML =
                    '<i class="ti ti-info-circle" style="font-size:13px"></i>Hapus anak-anaknya terlebih dahulu untuk dapat menghapus orang ini.';
                adminGrid.parentElement.appendChild(info);
            }

            adminSection.style.display = 'block';
        } else {
            adminSection.style.display = 'none';
        }

        document.getElementById('detail-modal').classList.add('open');
    }

    window.closeDetail = () => {
        document.getElementById('detail-modal').classList.remove('open');
        // Reset relation search
        document.getElementById('dm-relation-input').value = '';
        document.getElementById('dm-relation-result').style.display = 'none';
        document.getElementById('dm-relation-dropdown').classList.remove('open');
        currentDetailNode = null;
    };
    document.getElementById('detail-modal').addEventListener('click', function(e) {
        if (e.target === this) closeDetail();
    });

    // Fungsi untuk membuka preview foto
    // Fungsi untuk membuka preview foto
    window.openPreview = function() {
        const photoSrc = document.getElementById('dm-photo').src;

        // Pastikan foto memiliki source sebelum dibuka
        if (photoSrc) {
            const previewModal = document.getElementById('preview-modal');
            const previewImg = document.getElementById('preview-img-large');

            previewImg.src = photoSrc; // Pindahkan URL foto ke modal besar
            previewModal.style.display = 'flex'; // Tampilkan dengan display flex agar posisinya di tengah (center)
        }
    };

    // Fungsi untuk menutup preview foto
    window.closePreview = function(event, forceClose = false) {
        // Tutup jika tombol close diklik (forceClose) ATAU jika area luar gambar diklik (background)
        if (forceClose || event.target.id === 'preview-modal') {
            const previewModal = document.getElementById('preview-modal');
            const previewImg = document.getElementById('preview-img-large');

            previewModal.style.display = 'none'; // Sembunyikan modal
            previewImg.src = ''; // Hapus source untuk reset
        }
    };

    // ═════════════════════════════════════════════════════════════════════
    // RELATION ENGINE
    // ═════════════════════════════════════════════════════════════════════

    /**
     * Membangun graph dua arah dari LINKS:
     *   node → { parents: Set, children: Set, spouses: Set }
     */
    function buildGraph() {
        const graph = {};
        NODES.forEach(n => {
            graph[n.id] = {
                parents: new Set(),
                children: new Set(),
                spouses: new Set()
            };
        });
        LINKS.forEach(l => {
            if (l.type === 'parent_child') {
                if (graph[l.parent_id]) graph[l.parent_id].children.add(l.child_id);
                if (graph[l.child_id]) graph[l.child_id].parents.add(l.parent_id);
            } else if (l.type === 'spouse') {
                if (graph[l.person1_id]) graph[l.person1_id].spouses.add(l.person2_id);
                if (graph[l.person2_id]) graph[l.person2_id].spouses.add(l.person1_id);
            }
        });
        return graph;
    }

    /**
     * BFS mencari path terpendek dari fromId ke toId.
     */
    function findPath(graph, fromId, toId) {
        if (fromId === toId) return [];
        const visited = new Set([fromId]);
        const queue = [{
            id: fromId,
            path: []
        }];

        while (queue.length) {
            const {
                id,
                path
            } = queue.shift();
            const node = graph[id];
            if (!node) continue;

            const neighbors = [
                ...([...node.parents].map(pid => ({
                    id: pid,
                    via: 'parent'
                }))),
                ...([...node.children].map(cid => ({
                    id: cid,
                    via: 'child'
                }))),
                ...([...node.spouses].map(sid => ({
                    id: sid,
                    via: 'spouse'
                }))),
            ];

            for (const nb of neighbors) {
                if (visited.has(nb.id)) continue;
                const newPath = [...path, {
                    id: nb.id,
                    via: nb.via
                }];
                if (nb.id === toId) return newPath;
                visited.add(nb.id);
                queue.push({
                    id: nb.id,
                    path: newPath
                });
            }
        }
        return null; // tidak ada hubungan
    }

    /**
     * Menginterpretasi path menjadi istilah kekerabatan Indonesia.
     */
    function interpretRelation(path, fromNode, toNode) {
        if (!path) return null;
        if (path.length === 0) return 'Orang yang sama';

        const nodeMap = {};
        NODES.forEach(n => nodeMap[n.id] = n);

        const isMale = toNode.gender === 'male';
        const steps = path.map(s => s.via);
        const ids = path.map(s => s.id);

        // Gabungkan array steps menjadi string pattern untuk kemudahan mapping
        // Contoh: A -> anak -> pasangan -> orang tua = 'child-spouse-parent' (Besan)
        const pathPattern = steps.join('-');

        switch (pathPattern) {
            // ── 1 Langkah ─────────────────────────────────────────────────
            case 'parent':
                return isMale ? 'Ayah' : 'Ibu';
            case 'child':
                return isMale ? 'Putra' : 'Putri';
            case 'spouse':
                return isMale ? 'Suami' : 'Istri';

                // ── 2 Langkah ─────────────────────────────────────────────────
            case 'parent-parent':
                return isMale ? 'Kakek' : 'Nenek';
            case 'child-child':
                return isMale ? 'Cucu laki-laki' : 'Cucu perempuan';
            case 'parent-child':
                return siblingLabel(fromNode, toNode, isMale);
            case 'spouse-parent':
                return isMale ? 'Mertua laki-laki' : 'Mertua perempuan';
            case 'child-spouse':
                return isMale ? 'Menantu laki-laki' : 'Menantu perempuan';
            case 'parent-spouse':
                return isMale ? 'Ayah tiri' : 'Ibu tiri';
            case 'spouse-child':
                return isMale ? 'Anak tiri laki-laki' : 'Anak tiri perempuan';
            case 'spouse-spouse':
                return isMale ? 'Madu / Suami sesama' : 'Madu / Istri sesama';
            case 'child-parent':
                return isMale ? 'Mantan Suami / Ayah dari Anak' :
                    'Mantan Istri / Ibu dari Anak'; // Lewat anak ke ortu lain yang bukan spouse saat ini

                // ── 3 Langkah ─────────────────────────────────────────────────
            case 'parent-parent-parent':
                return isMale ? 'Kakek Buyut' : 'Nenek Buyut';
            case 'child-child-child':
                return isMale ? 'Cicit laki-laki' : 'Cicit perempuan';
            case 'parent-parent-child':
                return uncleAuntLabel(nodeMap[ids[0]], toNode, isMale); // Paman/Bibi
            case 'parent-child-child':
                return isMale ? 'Keponakan laki-laki' : 'Keponakan perempuan';
            case 'spouse-parent-child':
                return isMale ? 'Ipar laki-laki' : 'Ipar perempuan';
            case 'parent-child-spouse':
                return isMale ? 'Ipar laki-laki' : 'Ipar perempuan';
            case 'spouse-parent-parent':
                return isMale ? 'Kakek Mertua' : 'Nenek Mertua';
            case 'child-child-spouse':
                return isMale ? 'Menantu Cucu laki-laki' : 'Menantu Cucu perempuan';
            case 'child-spouse-parent':
                return 'Besan'; // Relasi anak nikah dengan anak
            case 'parent-spouse-child':
                return isMale ? 'Saudara tiri laki-laki' : 'Saudara tiri perempuan';
            case 'spouse-child-child':
                return isMale ? 'Cucu tiri laki-laki' : 'Cucu tiri perempuan';
            case 'parent-spouse-parent':
                return isMale ? 'Kakek tiri' : 'Nenek tiri';

                // ── 4 Langkah ─────────────────────────────────────────────────
            case 'parent-parent-parent-parent':
                return isMale ? 'Kakek Canggah' : 'Nenek Canggah';
            case 'child-child-child-child':
                return isMale ? 'Canggah laki-laki' : 'Canggah perempuan';
            case 'parent-parent-child-child':
                return isMale ? 'Sepupu laki-laki' : 'Sepupu perempuan';
            case 'parent-child-child-child':
                return isMale ? 'Cucu Keponakan laki-laki' : 'Cucu Keponakan perempuan';
            case 'parent-parent-parent-child':
                return isMale ? 'Kakek Paman (Mbah)' : 'Nenek Bibi (Mbah)';
            case 'spouse-parent-parent-child':
                return isMale ? 'Paman Mertua' : 'Bibi Mertua';
            case 'parent-parent-child-spouse':
                return isMale ? 'Paman Ipar (Suami Bibi)' : 'Bibi Ipar (Istri Paman)';
            case 'spouse-parent-child-child':
                return isMale ? 'Keponakan laki-laki (dari pasangan)' : 'Keponakan perempuan (dari pasangan)';
            case 'child-spouse-parent-child':
                return 'Anak Besan';
            case 'parent-child-child-spouse':
                return isMale ? 'Menantu Keponakan laki-laki' : 'Menantu Keponakan perempuan';

                // ── 5 Langkah ─────────────────────────────────────────────────
            case 'parent-parent-parent-child-child':
                return isMale ? 'Paman Misanan (Sepupu dari Ortu)' : 'Bibi Misanan (Sepupu dari Ortu)';
            case 'parent-parent-child-child-child':
                return isMale ? 'Keponakan Misanan (Anak Sepupu)' : 'Keponakan Misanan (Anak Sepupu)';
            case 'parent-parent-parent-parent-child':
                return isMale ? 'Saudara Buyut laki-laki' : 'Saudara Buyut perempuan';

                // ── 6 Langkah ─────────────────────────────────────────────────
            case 'parent-parent-parent-child-child-child':
                return isMale ? 'Sepupu Dua Kali (Mindo)' : 'Sepupu Dua Kali (Mindo)';
                // [TAMBAHAN UNTUK PASANGAN & KERABAT JAUH]
            case 'spouse-parent-parent-child-spouse':
                return isMale ? 'Paman Mertua' : 'Bibi Mertua';
            case 'parent-parent-child-child-spouse':
                return isMale ? 'Suami Sepupu' : 'Istri Sepupu';
            case 'spouse-parent-parent-child-child-spouse':
                return isMale ? 'Suami Sepupu Pasangan' : 'Istri Sepupu Pasangan';

                // [TAMBAHAN UNTUK KELUARGA TIRI]
            case 'spouse-parent-spouse':
                return isMale ? 'Ayah Mertua Tiri' : 'Ibu Mertua Tiri';
            case 'spouse-parent-spouse-child':
                return isMale ? 'Saudara Ipar Tiri laki-laki' : 'Saudara Ipar Tiri perempuan';

                // [TAMBAHAN UNTUK GENERASI KAKEK/NENEK (MBAH)]
            case 'parent-parent-parent-spouse-child':
                return isMale ? 'Kakek Paman Tiri (Mbah)' : 'Nenek Bibi Tiri (Mbah)';
            case 'parent-parent-parent-child-spouse':
                return isMale ? 'Kakek Paman Ipar (Mbah)' : 'Nenek Bibi Ipar (Mbah)';
                // [TAMBAHAN: SEPUPU ORANG TUA & PASANGANNYA]
            case 'parent-parent-parent-child-child-spouse':
                return isMale ? 'Paman Misanan Ipar (Suami sepupu ortu)' : 'Bibi Misanan Ipar (Istri sepupu ortu)';

                // [TAMBAHAN: SEPUPU DARI PASANGAN (SEPUPU IPAR)]
            case 'spouse-parent-parent-child-child':
                return isMale ? 'Sepupu Ipar laki-laki' : 'Sepupu Ipar perempuan';

                // [TAMBAHAN: KEPONAKAN DARI PASANGAN (ANAK SEPUPU IPAR)]
            case 'spouse-parent-parent-child-child-child':
                return isMale ? 'Keponakan Misanan Ipar laki-laki (Anak sepupu pasangan)' :
                    'Keponakan Misanan Ipar perempuan (Anak sepupu pasangan)';

        }

        // Jika pattern tidak terdefinisi di atas, gunakan deskripsi generik
        return interpretGeneric(steps, path, isMale, nodeMap);
    }

    /**
     * Paman/Bibi dengan pakde/paklek/bude/bulek berdasarkan urutan lahir.
     */
    function uncleAuntLabel(parentOfA, toNode, isMale) {
        if (!parentOfA || !parentOfA.birth_date || !toNode.birth_date) {
            return isMale ? 'Paman' : 'Bibi';
        }
        const pDate = new Date(parentOfA.birth_date);
        const tDate = new Date(toNode.birth_date);

        if (isNaN(pDate) || isNaN(tDate)) return isMale ? 'Paman' : 'Bibi';

        if (isMale) {
            // toNode (Paman) lahir lebih dulu dari orang tua A -> Pakde
            return tDate < pDate ? 'Paman / Pakde' : 'Paman / Paklek';
        } else {
            return tDate < pDate ? 'Bibi / Bude' : 'Bibi / Bulek';
        }
    }

    /**
     * Fallback deskriptif: Bangun kalimat logis jika relasi terlalu jauh/kompleks.
     */
    function interpretGeneric(steps, path, isMale, nodeMap) {
        const pureSteps = steps.filter(s => s !== 'spouse');
        let up = pureSteps.filter(s => s === 'parent').length;
        let down = pureSteps.filter(s => s === 'child').length;

        const upLabels = ['', 'Orang tua', 'Kakek/Nenek', 'Buyut', 'Canggah', 'Wareng'];
        const downLabels = ['', 'Anak', 'Cucu', 'Cicit', 'Canggah', 'Wareng'];

        if (up > 0 && down > 0) {
            const ancestorLabel = up < upLabels.length ? upLabels[up] : `Leluhur ke-${up}`;
            const descLabel = down < downLabels.length ? downLabels[down] : `Keturunan ke-${down}`;
            return `${descLabel} dari ${ancestorLabel} ${isMale ? '(laki-laki)' : '(perempuan)'}`;
        }

        if (up > 0 && down === 0) {
            const label = up < upLabels.length ? upLabels[up] : `Leluhur ke-${up}`;
            return `${label} ${isMale ? 'laki-laki' : 'perempuan'}`;
        }

        if (down > 0 && up === 0) {
            const label = down < downLabels.length ? downLabels[down] : `Keturunan ke-${down}`;
            return `${label} ${isMale ? 'laki-laki' : 'perempuan'}`;
        }

        return isMale ? 'Kerabat jauh laki-laki' : 'Kerabat jauh perempuan';
    }

    /**
     * Label kakak/adik berdasarkan birth_date.
     */
    function siblingLabel(fromNode, toNode, isMale) {
        const base = isMale ? 'Saudara kandung' : 'Saudari kandung';
        if (!fromNode.birth_date || !toNode.birth_date) return base;

        const fromD = new Date(fromNode.birth_date);
        const toD = new Date(toNode.birth_date);

        if (isNaN(fromD) || isNaN(toD)) return base;
        if (toD < fromD) return isMale ? 'Kakak laki-laki' : 'Kakak perempuan';
        if (toD > fromD) return isMale ? 'Adik laki-laki' : 'Adik perempuan';
        return base + ' (kembar)';
    }

    // ── Relation search UI ────────────────────────────────────────────────
    const relInput = document.getElementById('dm-relation-input');
    const relDropdown = document.getElementById('dm-relation-dropdown');
    const relResult = document.getElementById('dm-relation-result');

    relInput.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        relDropdown.innerHTML = '';
        relResult.style.display = 'none';

        if (!q || !currentDetailNode) {
            relDropdown.classList.remove('open');
            return;
        }

        const hits = NODES
            .filter(n => n.id !== currentDetailNode.id && n.name.toLowerCase().includes(q))
            .slice(0, 8);

        if (!hits.length) {
            relDropdown.classList.remove('open');
            return;
        }

        hits.forEach(n => {
            const el = document.createElement('div');
            el.className = 'dm-rel-drop-item';
            el.innerHTML =
                `<span style="font-size:15px">${n.gender==='male'?'👨':'👩'}</span><span>${n.name}</span>`;
            el.addEventListener('mousedown', e => {
                e.preventDefault(); // jangan blur dulu
                relInput.value = n.name;
                relDropdown.classList.remove('open');
                showRelationResult(currentDetailNode, n);
            });
            relDropdown.appendChild(el);
        });

        relDropdown.classList.add('open');
    });

    relInput.addEventListener('blur', () => {
        setTimeout(() => relDropdown.classList.remove('open'), 150);
    });

    function showRelationResult(fromNode, toNode) {
        const graph = buildGraph();
        const path = findPath(graph, fromNode.id, toNode.id);
        const label = path !== null ? interpretRelation(path, fromNode, toNode) : null;

        relResult.style.display = 'block';
        if (!label || label === 'Orang yang sama') {
            relResult.className = 'dm-relation-result not-found';
            relResult.innerHTML =
                `<i class="ti ti-unlink" style="margin-right:5px"></i>Tidak ditemukan hubungan dengan <b>${toNode.name}</b>`;
        } else {
            relResult.className = 'dm-relation-result';
            relResult.innerHTML =
                `<span class="dm-relation-result-name">${toNode.name}</span> adalah <b>${label}</b> dari <span style="color:#059669;font-weight:600">${fromNode.name}</span>`;
        }
    }

    // ═════════════════════════════════════════════════════════════════════
    // SLIDE PANEL
    // ═════════════════════════════════════════════════════════════════════
    let panelMode = 'add',
        panelPersonId = null,
        panelContext = null;

    window.openPanel = async function(mode = 'add', personId = null, contextNode = null, parentGender = null) {
        panelMode = mode;
        panelPersonId = personId;
        panelContext = contextNode;
        const titles = {
            add: 'Tambah Anggota',
            first_add: 'Tambah Anggota Pertama',
            edit: 'Edit Anggota',
            child: 'Tambah Anak',
            spouse: 'Tambah Pasangan',
            parent: parentGender === 'male' ? 'Tambah Ayah' : 'Tambah Ibu'
        };
        document.getElementById('sp-title').textContent = titles[mode] || 'Form';
        const body = document.getElementById('sp-body');

        // --- LOGIKA KUNCI TOMBOL ---
        const btnClose = document.querySelector('.sp-close');
        const btnCancel = document.querySelector('.sp-btn-cancel');

        if (mode === 'first_add') {
            btnClose.style.display = 'none';
            btnCancel.style.display = 'none';

            body.innerHTML = buildFirstAddForm();
            setupPhotoPreview('faf-photo', 'faf-photo-prev');
            openPanelUI();
            return;
        } else {
            btnClose.style.display = 'flex';
            btnCancel.style.display = 'block';
        }

        if (mode === 'edit' && personId) {
            body.innerHTML =
                '<div style="text-align:center;padding:40px;color:#9ca3af"><i class="ti ti-loader-2" style="font-size:28px;animation:spin 1s linear infinite"></i></div>';
            openPanelUI();
            try {
                const res = await fetch(URLS.getData(personId), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const d = await res.json();
                body.innerHTML = buildEditForm(d);
                setupPhotoPreview('ef-photo', 'ef-photo-prev');
            } catch (e) {
                body.innerHTML = '<p style="padding:20px;color:#ef4444">Gagal memuat data.</p>';
            }
            return;
        }
        if (mode === 'child' && contextNode) {
            const spouses = await fetchSpouses(contextNode.id);
            body.innerHTML = buildChildForm(contextNode, spouses);
            setupPhotoPreview('cf-photo', 'cf-photo-prev');
            openPanelUI();
            return;
        }
        if (mode === 'spouse' && contextNode) {
            body.innerHTML = buildSpouseForm(contextNode);
            setupPhotoPreview('sf-photo', 'sf-photo-prev');
            openPanelUI();
            return;
        }
        if (mode === 'parent' && contextNode) {
            body.innerHTML = buildParentForm(contextNode, parentGender);
            setupPhotoPreview('pf-photo', 'pf-photo-prev');
            openPanelUI();
            return;
        }
        body.innerHTML = buildAddForm();
        setupPhotoPreview('af-photo', 'af-photo-prev');
        openPanelUI();
    };

    function openPanelUI() {
        document.getElementById('panel-overlay').classList.add('open');
        document.getElementById('slide-panel').classList.add('open');
    }

    window.closePanel = function(force = false) {
        if (panelMode === 'first_add' && !force) return;
        document.getElementById('panel-overlay').classList.remove('open');
        document.getElementById('slide-panel').classList.remove('open');

        croppedImageBlobs = {};
    };

    async function fetchSpouses(pid) {
        try {
            const r = await fetch(URLS.getSpouses(pid), {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });
            return await r.json();
        } catch (e) {
            return [];
        }
    }

    // --- DIPERBAIKI: Struktur HTML dirapikan ---
    function personFields(prefix, defaultGender = '', genderLocked = false) {
        const gf = genderLocked ?
            `<div class="sp-locked"><i class="ti ti-lock"></i>${defaultGender === 'male' ? 'Laki-laki' : 'Perempuan'}<input type="hidden" name="gender" value="${defaultGender}"></div>` :
            `<select class="sp-input sp-select" id="${prefix}-gender" name="gender" required><option value="">-- Pilih --</option><option value="male" ${defaultGender === 'male' ? 'selected' : ''}>Laki-laki</option><option value="female" ${defaultGender === 'female' ? 'selected' : ''}>Perempuan</option></select>`;

        return `
                <div class="sp-photo-container">
                    <div class="sp-photo-wrapper" onclick="document.getElementById('${prefix}-photo').click()" title="Klik untuk pilih foto">
                        <input type="file" id="${prefix}-photo" name="photo" accept="image/*" style="display:none;">
                        <div class="sp-photo-icon" id="${prefix}-photo-icon">
                            <i class="ti ti-camera-plus"></i> <span>Pilih Foto</span>
                        </div>
                        <img id="${prefix}-photo-prev" class="sp-photo-preview" alt="Preview">
                    </div>
                </div>

                <div class="sp-group">
                    <label class="sp-label">Nama Lengkap <span style="color:#ef4444">*</span></label>
                    <input type="text" name="name" class="sp-input" required placeholder="Masukkan nama...">
                </div>

                <div class="sp-group">
                    <label class="sp-label">Jenis Kelamin <span style="color:#ef4444">*</span></label>
                    ${gf}
                </div>

                <div class="sp-grid2">
                    <div class="sp-group"><label class="sp-label">Tempat Lahir</label><input class="sp-input" type="text" name="birth_place" placeholder="Kota"></div>
                    <div class="sp-group"><label class="sp-label">Tanggal Lahir</label><input class="sp-input" type="date" name="birth_date"></div>
                </div>
                <div class="sp-group"><label class="sp-label">Tanggal Wafat <span style="font-weight:400;color:#9ca3af">(kosongkan)</span></label><input class="sp-input" type="date" name="death_date"></div>
                <div class="sp-group"><label class="sp-label">Biografi</label><textarea class="sp-input" name="bio" rows="2" style="resize:vertical" placeholder="Cerita singkat..."></textarea></div>
            `;
    }

    // --- DIPERBAIKI: Spasi di dalam tag dihapus ---
    function buildAddForm() {
        return `<p class="sp-section">Data Diri</p>${personFields('af')}<hr class="sp-divider">
                <div class="sp-group"><label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;color:#374151">
                <input type="checkbox" name="is_root" value="1" style="accent-color:#059669;width:15px;height:15px">Jadikan leluhur utama (root)</label></div>`;
    }

    // --- DIPERBAIKI: Spasi di dalam tag dihapus ---
    function buildFirstAddForm() {
        return `<p class="sp-section">Data Anggota Pertama</p>${personFields('faf')}
                <hr class="sp-divider">
                <input type="hidden" name="is_root" value="1">
                <div style="display:flex;align-items:center;gap:8px;padding:10px 12px;background:#d1fae5;color:#065f46;border-radius:8px;font-size:12px;">
                    <i class="ti ti-info-circle"></i> Anggota pertama ini akan otomatis dijadikan leluhur utama (root).
                </div>`;
    }

    function buildChildForm(parentNode, spouses) {
        const wives = spouses.filter(s => s.gender === 'female');
        const husbands = spouses.filter(s => s.gender === 'male');
        let parentSection = '';
        if (parentNode.gender === 'male') {
            const ibuField = wives.length === 0 ?
                `<div class="sp-group"><label class="sp-label">Ibu</label><input class="sp-input" readonly value="(belum ada istri)"></div>` :
                wives.length === 1 ?
                `<div class="sp-group"><label class="sp-label">Ibu</label><div class="sp-locked"><i class="ti ti-lock"></i>${wives[0].name}<input type="hidden" name="parent_id[]" value="${wives[0].id}"></div></div>` :
                `<div class="sp-group"><label class="sp-label">Ibu <span style="color:#ef4444">*</span></label><select class="sp-input sp-select" name="parent_id[]"><option value="">-- Pilih Ibu --</option>${wives.map(w => `<option value="${w.id}">${w.name}</option>`).join('')}</select></div>`;
            parentSection =
                `<div class="sp-group"><label class="sp-label">Ayah</label><div class="sp-locked"><i class="ti ti-lock"></i>${parentNode.name}<input type="hidden" name="parent_id[]" value="${parentNode.id}"></div></div>${ibuField}`;
        } else {
            const ayahField = husbands.length === 0 ?
                `<div class="sp-group"><label class="sp-label">Ayah</label><input class="sp-input" readonly value="(belum ada suami)"></div>` :
                husbands.length === 1 ?
                `<div class="sp-group"><label class="sp-label">Ayah</label><div class="sp-locked"><i class="ti ti-lock"></i>${husbands[0].name}<input type="hidden" name="parent_id[]" value="${husbands[0].id}"></div></div>` :
                `<div class="sp-group"><label class="sp-label">Ayah <span style="color:#ef4444">*</span></label><select class="sp-input sp-select" name="parent_id[]"><option value="">-- Pilih Ayah --</option>${husbands.map(h => `<option value="${h.id}">${h.name}</option>`).join('')}</select></div>`;
            parentSection =
                `${ayahField}<div class="sp-group"><label class="sp-label">Ibu</label><div class="sp-locked"><i class="ti ti-lock"></i>${parentNode.name}<input type="hidden" name="parent_id[]" value="${parentNode.id}"></div></div>`;
        }
        return `<p class="sp-section">Data Diri Anak</p>${personFields('cf')}<hr class="sp-divider"><p class="sp-section">Orang Tua</p>${parentSection}`;
    }

    function buildSpouseForm(nodeData) {
        const spouseGender = nodeData.gender === 'male' ? 'female' : 'male';
        const label = nodeData.gender === 'male' ? 'Istri baru' : 'Suami baru';
        return `<p class="sp-section">Data ${label}</p>${personFields('sf', spouseGender, true)}<hr class="sp-divider"><p class="sp-section">Relasi Pernikahan</p>
                <div class="sp-group"><label class="sp-label">${nodeData.gender === 'male' ? 'Suami' : 'Istri'}</label><div class="sp-locked"><i class="ti ti-lock"></i>${nodeData.name}<input type="hidden" name="spouse_id" value="${nodeData.id}"></div></div>
                <div class="sp-group"><label class="sp-label">Tanggal Pernikahan</label><input class="sp-input" type="date" name="married_date"></div>`;
    }

    function buildParentForm(childNode, parentGender) {
        const label = parentGender === 'male' ? 'Ayah' : 'Ibu';
        return `<p class="sp-section">Data ${label}</p>${personFields('pf', parentGender, true)}<hr class="sp-divider"><p class="sp-section">Relasi</p>
                <div class="sp-group"><label class="sp-label">Anak</label><div class="sp-locked"><i class="ti ti-lock"></i>${childNode.name}<input type="hidden" name="child_id" value="${childNode.id}"></div></div>`;
    }

    // --- DIPERBAIKI: UI Foto Baru & Logika Kunci Jenis Kelamin ---
    function buildEditForm(d) {
        // Asumsi: Backend (Controller) mengirim d.has_spouse = true/false
        // Jika backend belum ngirim ini, sementara akan selalu false (bisa diganti sesuai respon JSON Laravel kamu)
        const isGenderLocked = d.spouse_id ? true : false;

        const gf = isGenderLocked ?
            `<div class="sp-locked"><i class="ti ti-lock"></i>${d.gender === 'male' ? 'Laki-laki' : 'Perempuan'}<input type="hidden" name="gender" value="${d.gender}"></div>
                 <small style="color:#9ca3af;font-size:11px;">(Terkunci karena sudah memiliki pasangan)</small>` :
            `<select class="sp-input sp-select" id="ef-gender" name="gender"><option value="male" ${d.gender === 'male' ? 'selected' : ''}>Laki-laki</option><option value="female" ${d.gender === 'female' ? 'selected' : ''}>Perempuan</option></select>`;

        return `<p class="sp-section">Data Diri</p>

                <div class="sp-photo-container">
                    <div class="sp-photo-wrapper" onclick="document.getElementById('ef-photo').click()" title="Klik untuk ubah foto">
                        <input type="file" id="ef-photo" name="photo" accept="image/*" style="display:none;">
                        <div class="sp-photo-icon" id="ef-photo-icon" style="${d.photo ? 'display:none;' : ''}">
                            <i class="ti ti-camera-plus"></i> <span>Ubah Foto</span>
                        </div>
                        <img id="ef-photo-prev" class="sp-photo-preview" src="${d.photo || ''}" style="${d.photo ? 'display:block;' : 'display:none;'}" alt="Preview">
                    </div>
                </div>

                <div class="sp-group">
                    <label class="sp-label">Nama Lengkap</label>
                    <input class="sp-input" type="text" id="ef-name" name="name" value="${d.name || ''}" required>
                </div>

                <div class="sp-group">
                    <label class="sp-label">Jenis Kelamin</label>
                    ${gf}
                </div>

                <div class="sp-grid2">
                    <div class="sp-group"><label class="sp-label">Tempat Lahir</label><input class="sp-input" type="text" name="birth_place" value="${d.birth_place || ''}"></div>
                    <div class="sp-group"><label class="sp-label">Tanggal Lahir</label><input class="sp-input" type="date" name="birth_date" value="${d.birth_date || ''}"></div>
                </div>
                <div class="sp-group"><label class="sp-label">Tanggal Wafat</label><input class="sp-input" type="date" name="death_date" value="${d.death_date || ''}"></div>
                <div class="sp-group"><label class="sp-label">Biografi</label><textarea class="sp-input" name="bio" rows="3" style="resize:vertical">${d.bio || ''}</textarea></div>
                <hr class="sp-divider">
                <div class="sp-group"><label style="display:flex;align-items:center;gap:8px;cursor:pointer;font-size:13px;color:#374151"><input type="checkbox" name="is_root" value="1" ${d.is_root ? 'checked' : ''} style="accent-color:#059669;width:15px;height:15px">Leluhur utama (root)</label></div>`;
    }

    function setupPhotoPreview(inputId, previewId) {
        const input = document.getElementById(inputId);
        if (!input) return;

        input.addEventListener('change', function(e) {
            if (this.files && this.files[0]) {
                const file = this.files[0];

                // Pastikan file adalah gambar
                if (!file.type.startsWith('image/')) {
                    showToast('Harap pilih file gambar (JPG/PNG)', true);
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    // Simpan ID yang sedang aktif
                    currentUploadInputId = inputId;
                    currentPreviewImageId = previewId;

                    // Buka modal cropper
                    const modal = document.getElementById('crop-modal');
                    const image = document.getElementById('crop-image');

                    image.src = e.target.result;
                    modal.style.display = 'flex';

                    // Hapus instance lama jika ada
                    if (cropperInstance) cropperInstance.destroy();

                    // Inisialisasi Cropper
                    cropperInstance = new Cropper(image, {
                        aspectRatio: 1, // Memaksa rasio kotak 1:1 (cocok untuk avatar bulat)
                        viewMode: 1,
                        dragMode: 'move',
                        autoCropArea: 0.9,
                        restore: false,
                        guides: true,
                        center: true,
                        highlight: false,
                        cropBoxMovable: true,
                        cropBoxResizable: true,
                        toggleDragModeOnDblclick: false,
                    });
                }
                reader.readAsDataURL(file);

                // Reset value input agar event 'change' bisa terpicu lagi jika file yang sama dipilih
                this.value = '';
            }
        });
    }

    // Fungsi menutup cropper
    window.closeCropper = function() {
        document.getElementById('crop-modal').style.display = 'none';
        if (cropperInstance) cropperInstance.destroy();
        cropperInstance = null;
    };

    // Fungsi menerapkan hasil crop dan kompresi
    window.applyCrop = function() {
        if (!cropperInstance) return;

        // DAPATKAN HASIL CROP & KOMPRESI (Max width/height 500px agar ringan)
        const canvas = cropperInstance.getCroppedCanvas({
            width: 500,
            height: 500,
            imageSmoothingEnabled: true,
            imageSmoothingQuality: 'high',
        });

        // Konversi canvas ke Blob (Kompresi 80% JPEG)
        canvas.toBlob(function(blob) {
            // 1. Simpan blob hasil kompresi di memori berdasarkan ID inputnya
            croppedImageBlobs[currentUploadInputId] = blob;

            // 2. Buat URL sementara untuk preview UI
            const previewUrl = URL.createObjectURL(blob);

            // 3. Update UI Preview
            const preview = document.getElementById(currentPreviewImageId);
            const icon = document.getElementById(currentUploadInputId + '-icon');

            if (preview) {
                preview.src = previewUrl;
                preview.style.display = 'block';
            }
            if (icon) {
                icon.style.display = 'none';
            }

            // Tutup modal
            closeCropper();
        }, 'image/jpeg', 0.8); // Format JPG, Quality 80% (Sangat efisien untuk server)
    };

    // ═════════════════════════════════════════════════════════════════════
    // SUBMIT PANEL
    // ═════════════════════════════════════════════════════════════════════
    window.submitPanel = async function() {
        const spinner = document.getElementById('sp-spinner'),
            icon = document.getElementById('sp-save-icon'),
            btn = document.getElementById('sp-submit');
        spinner.style.display = 'block';
        icon.style.display = 'none';
        btn.disabled = true;
        try {
            const fd = new FormData();
            const body = document.getElementById('sp-body');
            body.querySelectorAll('input[name],select[name],textarea[name]').forEach(el => {
                if (el.type === 'file') {
                    // CEK APAKAH ADA GAMBAR HASIL CROP UNTUK INPUT INI
                    if (croppedImageBlobs[el.id]) {
                        // Tambahkan 'photo.jpg' agar backend Laravel mendeteksi ini sebagai file gambar
                        fd.append(el.name, croppedImageBlobs[el.id], 'photo.jpg');
                    }
                    // Fallback jika tidak dicrop (meskipun logic di atas memaksa crop)
                    else if (el.files[0]) {
                        fd.append(el.name, el.files[0]);
                    }
                } else if (el.type === 'checkbox') {
                    if (el.checked) fd.append(el.name, el.value);
                } else if (el.tagName === 'SELECT' && el.multiple) {
                    Array.from(el.selectedOptions).forEach(o => {
                        if (o.value) fd.append(el.name, o.value);
                    });
                } else if (el.value) fd.append(el.name, el.value);
            });
            let url;
            if (panelMode === 'edit') {
                fd.append('_method', 'PUT');
                url = URLS.update(panelPersonId);
            } else url = URLS.store;

            const res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: fd
            });
            const json = await res.json();
            if (json.success) {
                showToast(json.message || 'Berhasil disimpan!');
                closePanel(true);
                // Simpan node_id ke sessionStorage agar tidak hilang saat reload
                if (json.node_id) {
                    sessionStorage.setItem('pendingFocusNodeId', json.node_id);
                }
                setTimeout(() => window.location.reload(), 800);
            } else {
                const errs = json.errors ? Object.values(json.errors).flat().join('\n') : (json.message ||
                    'Terjadi kesalahan');
                showToast(errs, true);
            }
        } catch (err) {
            showToast('Terjadi kesalahan. Coba lagi.', true);
        } finally {
            spinner.style.display = 'none';
            icon.style.display = '';
            btn.disabled = false;
        }
    };

    // ═════════════════════════════════════════════════════════════════════
    // DELETE
    // ═════════════════════════════════════════════════════════════════════
    async function confirmDelete(id, name) {
        const result = await Swal.fire({
            title: 'Hapus Anggota?',
            html: `Yakin hapus <b>${name}</b>?<br><small>Semua relasi akan ikut terhapus.</small>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#ef4444'
        });
        if (!result.isConfirmed) return;
        fetch(URLS.destroy(id), {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'Content-Type': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: JSON.stringify({
                    _method: 'DELETE'
                })
            })
            .then(r => r.json())
            .then(json => {
                if (json.success) {
                    showToast(json.message || 'Berhasil dihapus', false);
                    setTimeout(() => window.location.reload(), 900);
                } else showToast(json.message || 'Gagal menghapus', true);
            })
            .catch(() => showToast('Terjadi kesalahan server', true));
    }

    // ═════════════════════════════════════════════════════════════════════
    // TOGGLE DIVORCE
    // ═════════════════════════════════════════════════════════════════════
    document.getElementById('mp-toggle-divorce').onclick = async function() {
        if (!activeMarriage) return;
        document.getElementById('marriage-popup').classList.remove('open');
        try {
            const res = await fetch(URLS.toggleDivorce(activeMarriage.relId), {
                method: 'PATCH',
                headers: {
                    'X-CSRF-TOKEN': CSRF,
                    'X-Requested-With': 'XMLHttpRequest',
                    'Content-Type': 'application/json'
                }
            });
            const json = await res.json();
            if (json.success) {
                showToast(json.message);
                setTimeout(() => window.location.reload(), 800);
            } else showToast('Gagal', true);
        } catch (e) {
            showToast('Terjadi kesalahan', true);
        }
    };

    // ═════════════════════════════════════════════════════════════════════
    // SEARCH (desktop)
    // ═════════════════════════════════════════════════════════════════════
    const searchInput = document.getElementById('search-input'),
        searchDropdown = document.getElementById('search-dropdown');
    searchInput.addEventListener('input', function() {
        const q = this.value.toLowerCase().trim();
        searchDropdown.innerHTML = '';
        if (!q) {
            searchDropdown.style.display = 'none';
            return;
        }
        const hits = NODES.filter(n => n.name.toLowerCase().includes(q)).slice(0, 7);
        if (!hits.length) {
            searchDropdown.style.display = 'none';
            return;
        }
        hits.forEach(n => {
            const el = document.createElement('div');
            el.className = 'search-item';
            el.innerHTML =
                `<span style="font-size:16px">${n.gender === 'male' ? '👨' : '👩'}</span>${n.name}`;
            el.onclick = () => {
                searchDropdown.style.display = 'none';
                searchInput.value = '';
                zoomToNode(n);
            };
            searchDropdown.appendChild(el);
        });
        searchDropdown.style.display = 'block';
    });
    document.addEventListener('click', e => {
        if (!e.target.closest('.search-wrap')) searchDropdown.style.display = 'none';
    });

    // ═════════════════════════════════════════════════════════════════════
    // TOAST
    // ═════════════════════════════════════════════════════════════════════
    function showToast(msg, isError = false) {
        const t = document.getElementById('toast');
        document.getElementById('toast-msg').textContent = msg;
        t.className = 'show' + (isError ? ' error' : '');
        setTimeout(() => t.className = '', 3500);
    }
    // ── Mobile search toggle ──────────────────────────────────────────────
    const nbSearchToggle = document.getElementById('nb-search-toggle');
    const nbSearchBar = document.getElementById('nb-search-bar');
    const canvas = document.getElementById('canvas');

    function adjustCanvasTop() {
        canvas.style.top = document.getElementById('navbar').offsetHeight + 'px';
    }

    adjustCanvasTop();

    // Fungsi untuk menutup search bar mobile dengan rapi
    function closeMobileSearchBar() {
        if (nbSearchBar && nbSearchBar.style.display === 'block') {
            nbSearchBar.style.display = 'none';
            if (typeof adjustCanvasTop === 'function') adjustCanvasTop();

            // Reset nilai input dan sembunyikan dropdown hasil pencarian
            const searchInputMobile = document.getElementById('search-input-mobile');
            if (searchInputMobile) searchInputMobile.value = '';
            if (searchDropdownMobile) searchDropdownMobile.style.display = 'none';
        }
    }

    // 1. Logika Klik Tombol Toggle Search Mobile
    nbSearchToggle?.addEventListener('click', (e) => {
        e.stopPropagation(); // Mencegah event klik langsung dianggap sebagai "klik di luar"
        const isOpen = nbSearchBar.style.display === 'block';
        nbSearchBar.style.display = isOpen ? 'none' : 'block';

        if (typeof adjustCanvasTop === 'function') adjustCanvasTop();

        if (!isOpen) {
            setTimeout(() => {
                document.getElementById('search-input-mobile')?.focus();
            }, 50);
        }
    });

    // 2. Fitur Utama: Deteksi Klik di Luar Search Bar untuk Menyembunyikan (Hide)
    document.addEventListener('click', (e) => {
        // Jika search bar sedang terbuka, periksa apakah area yang diklik berada di luar search bar & tombol toggle
        if (nbSearchBar && nbSearchBar.style.display === 'block') {
            const isClickInsideSearch = nbSearchBar.contains(e.target);
            const isClickOnToggle = nbSearchToggle?.contains(e.target);

            if (!isClickInsideSearch && !isClickOnToggle) {
                closeMobileSearchBar();
            }
        }
    });

    // Sync mobile search input — pakai logika yang sama dengan desktop
    const searchInputMobile = document.getElementById('search-input-mobile');
    const searchDropdownMobile = document.getElementById('search-dropdown-mobile');

    // Mencegah penutupan ketika user mengetuk area di dalam dropdown hasil pencarian
    searchDropdownMobile?.addEventListener('click', (e) => {
        e.stopPropagation();
    });

    function handleSearchInput(q, dropdownEl) {
        dropdownEl.innerHTML = '';
        if (!q) {
            dropdownEl.style.display = 'none';
            return;
        }
        const hits = NODES.filter(n => n.name.toLowerCase().includes(q)).slice(0, 7);
        if (!hits.length) {
            dropdownEl.style.display = 'none';
            return;
        }
        hits.forEach(n => {
            const el = document.createElement('div');
            el.className = 'search-item';
            el.innerHTML = `<span style="font-size:16px">${n.gender==='male'?'👨':'👩'}</span>${n.name}`;
            el.onclick = () => {
                dropdownEl.style.display = 'none';
                searchInputMobile.value = '';
                // tutup search bar mobile
                nbSearchBar.style.display = 'none';
                adjustCanvasTop();
                zoomToNode(n);
            };
            dropdownEl.appendChild(el);
        });
        dropdownEl.style.display = 'block';
    }

    searchInputMobile?.addEventListener('input', function() {
        handleSearchInput(this.value.toLowerCase().trim(), searchDropdownMobile);
    });

    document.addEventListener('click', e => {
        if (!e.target.closest('#nb-search-bar')) {
            searchDropdownMobile.style.display = 'none';
        }
    });

    // ── User dropdown ─────────────────────────────────────────────────────
    const userTrigger = document.getElementById('nb-user-trigger');
    const userDropdown = document.getElementById('nb-dropdown');
    if (userTrigger && userDropdown) {
        userTrigger.addEventListener('click', e => {
            e.stopPropagation();
            userDropdown.classList.toggle('open');
        });
        document.addEventListener('click', e => {
            if (!e.target.closest('#nb-user-menu')) {
                userDropdown.classList.remove('open');
            }
        });
    }

    // Fungsi pembantu untuk toggle buka/tutup konten list accordion
    window.toggleDmAccordion = function(rowElement, listId) {
        const listEl = document.getElementById(listId);
        const chevron = rowElement.querySelector('.accordion-chevron');

        if (listEl.classList.contains('hidden')) {
            listEl.classList.remove('hidden');
            if (chevron) chevron.classList.add('rotate-180');
        } else {
            listEl.classList.add('hidden');
            if (chevron) chevron.classList.remove('rotate-180');
        }
    };

    // Fungsi "Sakti": Klik nama di modal, langsung lompat ke node target di canvas!
    window.zoomToNodeFromModal = function(nodeId) {
        closeDetail(); // Tutup modal detail terlebih dahulu

        // PERBAIKAN: Gunakan '==' bukan '===' agar tipe data integer dan string bisa cocok
        const targetNode = NODES.find(n => n.id == nodeId);

        if (targetNode && typeof zoomToNode === 'function') {
            setTimeout(() => {
                zoomToNode(targetNode); // Panggil fungsi zoom bawaan aplikasi kamu
            }, 150); // Delay tipis agar transisi modal tutup selesai dulu
        }
    };

    // --- TRIGGER OTOMATIS JIKA KOSONG ---
    if (NODES.length === 0 && IS_ADMIN) {
        openPanel('first_add');
    }
    // ------------------------------------

    // ══════════════════════════════════════════════════════════════════
    // FAMILY TREE NAVIGATOR — panel kanan, struktur hierarki folder
    // ══════════════════════════════════════════════════════════════════
    (function() {

        const navToggle = document.getElementById('nav-toggle');
        const navTogIcon = document.getElementById('nav-tog-icon');
        const navPanel = document.getElementById('nav-panel');
        const npScroll = document.getElementById('np-scroll');
        const canvasEl = document.getElementById('canvas');

        let navIsOpen = false;
        let navActive = null;
        let navOpenSet = new Set();
        let navQuery = '';

        // ── Build maps sekali pakai ──────────────────────────────────
        function buildMaps() {
            const childrenOf = {}; // parentId → [childId]
            const parentsOf = {}; // childId  → [parentId]
            const spouseOf = {}; // personId → [spouseId]
            const nodeMap = {};  // Peta data node (untuk mencari tanggal lahir)

            // Petakan semua node agar mudah dicari datanya
            NODES.forEach(n => nodeMap[n.id] = n);

            LINKS.forEach(l => {
                if (l.type === 'parent_child') {
                    (childrenOf[l.parent_id] = childrenOf[l.parent_id] || []).push(l.child_id);
                    (parentsOf[l.child_id] = parentsOf[l.child_id] || []).push(l.parent_id);
                } else if (l.type === 'spouse') {
                    (spouseOf[l.person1_id] = spouseOf[l.person1_id] || []).push(l.person2_id);
                    (spouseOf[l.person2_id] = spouseOf[l.person2_id] || []).push(l.person1_id);
                }
            });

            // ─────────────────────────────────────────────────────────────
            // JURUS AMPUH: URUTKAN SEMUA ANAK BERDASARKAN TANGGAL LAHIR
            // ─────────────────────────────────────────────────────────────
            Object.keys(childrenOf).forEach(parentId => {
                childrenOf[parentId].sort((idA, idB) => {
                    const nodeA = nodeMap[idA];
                    const nodeB = nodeMap[idB];
                    // Jika tgl lahir kosong, ditaruh di bawah (dianggap paling muda)
                    const dateA = (nodeA && nodeA.birth_date) ? new Date(nodeA.birth_date).getTime() : Date.now();
                    const dateB = (nodeB && nodeB.birth_date) ? new Date(nodeB.birth_date).getTime() : Date.now();
                    return dateA - dateB; // Dari tua ke muda (Atas ke Bawah)
                });
            });

            return {
                childrenOf,
                parentsOf,
                spouseOf
            };
        }

        // ── Apakah seseorang adalah "menantu"? ───────────────────────
        // Menantu = tidak punya parent DI TREE INI,
        // tapi punya spouse yang punya parent di tree ini
        function isMenantu(id, parentsOf, spouseOf) {
            if (parentsOf[id] && parentsOf[id].length > 0) return false; // punya parent sendiri → bukan menantu
            const spouses = spouseOf[id] || [];
            return spouses.some(sid => parentsOf[sid] && parentsOf[sid].length > 0);
        }

        // ── Query match ──────────────────────────────────────────────
        function subtreeMatches(id, childrenOf, nodeMap, q, _seen = new Set()) {
            if (!q) return true;
            if (_seen.has(id)) return false;
            _seen.add(id);
            const n = nodeMap[id];
            if (!n) return false;
            if (n.name.toLowerCase().includes(q)) return true;
            return (childrenOf[id] || []).some(cid => subtreeMatches(cid, childrenOf, nodeMap, q, _seen));
        }

        // ── Render satu node (anchor atau anak) ──────────────────────
        // isAnchor: true = node utama (laki/perempuan yang punya anak atau root)
        // Spouse dirender via renderSpouse, bukan rekursif ke sini
        function renderNode(node, container, depth, maps, nodeMap, globalVisited) {
            if (globalVisited.has(node.id)) return;
            globalVisited.add(node.id);

            const {
                childrenOf,
                parentsOf,
                spouseOf
            } = maps;

            // Kumpulkan pasangan node ini yang belum visited
            const mySpouses = (spouseOf[node.id] || [])
                .filter(sid => nodeMap[sid] && !globalVisited.has(sid));

            // Tandai semua spouse ke visited SEKARANG agar tidak muncul di tempat lain
            mySpouses.forEach(sid => globalVisited.add(sid));

            // Anak dari node ini (union dengan anak dari spouse)
            // Tapi kita render per-pasangan: setiap pasangan punya kelompok anaknya sendiri
            const hasSpouses = mySpouses.length > 0;
            const directKids = (childrenOf[node.id] || []).filter(cid => nodeMap[cid]);
            const hasContent = hasSpouses || directKids.length > 0;
            const folderOpen = navOpenSet.has(node.id);

            const wrap = document.createElement('div');
            wrap.className = 'np-node';
            container.appendChild(wrap);

            // ── Row utama ──
            const row = makeRow(node, depth, hasContent, folderOpen);
            wrap.appendChild(row);

            const kidWrap = document.createElement('div');
            kidWrap.className = 'np-children' + (folderOpen ? ' open' : '');
            wrap.appendChild(kidWrap);

            row.addEventListener('click', (e) => {
                e.stopPropagation();
                navActive = node.id;
                if (hasContent) {
                    navOpenSet.has(node.id) ? navOpenSet.delete(node.id) : navOpenSet.add(node.id);
                }
                zoomTo(node.id);
                renderNavTree();
            });
            row.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    row.click();
                }
            });

            if (!folderOpen || !hasContent) return;

            // ── Isi folder: pasangan + anak per pasangan ──
            if (hasSpouses) {
                mySpouses.forEach(sid => {
                    const spouse = nodeMap[sid];

                    // Anak bersama (punya kedua orang tua: node.id dan sid)
                    const sharedKids = (childrenOf[node.id] || []).filter(cid => {
                        const cp = parentsOf[cid] || [];
                        return cp.includes(node.id) && cp.includes(sid) && nodeMap[cid];
                    });

                    // Anak hanya dari node.id (bukan dari pasangan ini)
                    // → akan ditampilkan di bawah pasangan lain atau di luar blok pasangan

                    // Render baris pasangan
                    renderSpouseRow(spouse, kidWrap, depth + 1, sharedKids, maps, nodeMap, globalVisited);
                });

                // Anak yang tidak punya pasangan yang diketahui (single parent)
                // atau anak yang hanya dari node ini (parent tunggal)
                const allSpouseIds = mySpouses;
                const kidsWithoutThisSpouse = directKids.filter(cid => {
                    const cp = parentsOf[cid] || [];
                    // anak ini TIDAK memiliki pasangan manapun dari mySpouses sebagai parent
                    return !allSpouseIds.some(sid => cp.includes(sid));
                });
                kidsWithoutThisSpouse.forEach(cid => {
                    renderNode(nodeMap[cid], kidWrap, depth + 2, maps, nodeMap, globalVisited);
                });

            } else {
                // Tidak punya pasangan → langsung render anak
                directKids.forEach(cid => {
                    renderNode(nodeMap[cid], kidWrap, depth + 1, maps, nodeMap, globalVisited);
                });
            }
        }

        // ── Render baris pasangan + anak bersama ────────────────────
        function renderSpouseRow(spouse, container, depth, sharedKids, maps, nodeMap, globalVisited) {
            const {
                childrenOf,
                parentsOf,
                spouseOf
            } = maps;
            const folderOpen = navOpenSet.has(spouse.id);
            const hasContent = sharedKids.length > 0;

            const wrap = document.createElement('div');
            wrap.className = 'np-node';
            container.appendChild(wrap);

            const row = makeRow(spouse, depth, hasContent, folderOpen, true);
            wrap.appendChild(row);

            const kidWrap = document.createElement('div');
            kidWrap.className = 'np-children' + (folderOpen ? ' open' : '');
            wrap.appendChild(kidWrap);

            row.addEventListener('click', (e) => {
                e.stopPropagation();
                navActive = spouse.id;
                if (hasContent) {
                    navOpenSet.has(spouse.id) ? navOpenSet.delete(spouse.id) : navOpenSet.add(spouse.id);
                }
                zoomTo(spouse.id);
                renderNavTree();
            });
            row.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    row.click();
                }
            });

            if (!folderOpen || !hasContent) return;

            // Render anak bersama, tiap anak bisa punya pasangan dan cucu
            sharedKids.forEach(cid => {
                renderNode(nodeMap[cid], kidWrap, depth + 1, maps, nodeMap, globalVisited);
            });
        }

        // ── Buat elemen baris ────────────────────────────────────────
        function makeRow(node, depth, hasContent, folderOpen, isSpouse = false) {
            const row = document.createElement('div');
            row.className = 'np-row' + (node.id === navActive ? ' active' : '');
            row.dataset.nid = node.id;
            row.setAttribute('role', 'button');
            row.setAttribute('tabindex', '0');

            const ind = document.createElement('div');
            ind.className = 'np-indent';
            ind.style.cssText = `width:${depth * 14 + 6}px;flex-shrink:0`;

            const arr = document.createElement('div');
            arr.className = 'np-arrow' + (hasContent ? (folderOpen ? ' open' : '') : ' leaf');
            arr.innerHTML = '<i class="ti ti-chevron-right" aria-hidden="true"></i>';

            const ico = document.createElement('div');
            ico.className = 'np-icon';
            if (isSpouse) {
                ico.innerHTML = node.gender === 'male' ?
                    '<i class="ti ti-user" style="font-size:12px;color:#3b82f6"></i>' :
                    '<i class="ti ti-user" style="font-size:12px;color:#ec4899"></i>';
            } else {
                ico.textContent = node.gender === 'male' ? '👨' : '👩';
            }

            const nm = document.createElement('div');
            nm.className = 'np-name';
            if (isSpouse) nm.style.color = '#6b7280';
            nm.innerHTML = node.name + (node.is_root ? '<span class="np-root-star">★</span>' : '');

            row.appendChild(ind);
            row.appendChild(arr);
            row.appendChild(ico);
            row.appendChild(nm);
            return row;
        }

        // ── Zoom helper ──────────────────────────────────────────────
        function zoomTo(id) {
            const target = NODES.find(n => n.id === id);
            if (target && typeof zoomToNode === 'function') zoomToNode(target);
        }

        // ── Render seluruh tree ──────────────────────────────────────
        function renderNavTree() {
            npScroll.innerHTML = '';

            const maps = buildMaps();
            const {
                childrenOf,
                parentsOf,
                spouseOf
            } = maps;
            const nodeMap = {};
            NODES.forEach(n => nodeMap[n.id] = n);

            // Root = tidak punya parent DAN bukan menantu
            const roots = NODES.filter(n =>
                (!parentsOf[n.id] || parentsOf[n.id].length === 0) &&
                !isMenantu(n.id, parentsOf, spouseOf)
            );

            // Dari roots, jika ada dua yang saling spouse → pilih satu sebagai anchor
            const rootSet = new Set(roots.map(n => n.id));
            const excludeRoots = new Set();
            roots.forEach(r => {
                if (excludeRoots.has(r.id)) return;
                (spouseOf[r.id] || []).forEach(sid => {
                    if (rootSet.has(sid) && !excludeRoots.has(sid)) {
                        // Prioritas: is_root → male → id kecil
                        const me = r,
                            them = nodeMap[sid];
                        const iWin = (me.is_root && !them.is_root) ||
                            (!me.is_root && !them.is_root && me.gender === 'male' && them.gender !==
                                'male') ||
                            (!me.is_root && !them.is_root && me.gender === them.gender && me.id <
                                them.id);
                        excludeRoots.add(iWin ? sid : r.id);
                    }
                });
            });

            const finalRoots = roots.filter(n => !excludeRoots.has(n.id));

            const q = navQuery.toLowerCase().trim();
            const visibleRoots = finalRoots.filter(n =>
                subtreeMatches(n.id, childrenOf, nodeMap, q)
            );

            if (!visibleRoots.length) {
                npScroll.innerHTML = `<div class="np-empty-nav">
                <i class="ti ti-search" aria-hidden="true"></i>Tidak ditemukan
            </div>`;
                return;
            }

            const globalVisited = new Set();
            visibleRoots.forEach(root => {
                renderNode(root, npScroll, 0, maps, nodeMap, globalVisited);
            });
        }

        // ── Toggle panel ─────────────────────────────────────────────
        function toggleNav() {
            navIsOpen = !navIsOpen;
            navPanel.classList.toggle('open', navIsOpen);
            navToggle.classList.toggle('open', navIsOpen);
            // navToggle.style.right = navIsOpen ? '300px' : '0';
            navTogIcon.className = navIsOpen ?
                'ti ti-chevron-compact-right' :
                'ti ti-chevron-compact-left';
            // canvasEl.style.right = navIsOpen ? '300px' : '0';
            if (navIsOpen) renderNavTree();
        }

        navToggle.addEventListener('click', toggleNav);

        document.addEventListener('click', function(e) {
            if (!navIsOpen) return;
            if (e.target.closest('#nav-panel')) return;
            if (e.target.closest('#nav-toggle')) return;
            toggleNav();
        });

        // Buka root di awal
        const _hp = new Set();
        LINKS.filter(l => l.type === 'parent_child').forEach(l => _hp.add(l.child_id));
        NODES.filter(n => !_hp.has(n.id)).forEach(n => navOpenSet.add(n.id));

    })();

    // =========================================================================
    // FITUR CETAK EXCEL-STYLE (VIEWBOX SLICING) - FIX POSISI & ZOOM
    // =========================================================================
    window.printTree = () => {
        const size = document.getElementById('paper-size')?.value || 'A4';
        const ori = document.getElementById('paper-ori')?.value || 'landscape';

        let pw, ph;

        if (size === 'custom') {
            const cw = parseFloat(document.getElementById('custom-w').value) || 21;
            const ch = parseFloat(document.getElementById('custom-h').value) || 29.7;
            pw = Math.round(cw * 37.79527);
            ph = Math.round(ch * 37.79527);
        } else {
            const papers = {
                'A4': { w: 794, h: 1123 },
                'F4': { w: 816, h: 1248 },
                'A3': { w: 1123, h: 1587 },
                'A2': { w: 1587, h: 2245 },
                'A1': { w: 2245, h: 3179 }
            };
            pw = papers[size].w;
            ph = papers[size].h;
        }

        if (ori === 'landscape') [pw, ph] = [ph, pw];

        const rootNode = NODES.find(n => n.is_root) || NODES[0];
        const rootPos = lastNodePos[rootNode?.id] || {
            x: 0,
            y: 0
        };
        const startX = rootPos.x - (pw / 2);
        const startY = rootPos.y - 80;

        const printContainer = document.createElement('div');
        printContainer.id = 'print-container';
        document.body.appendChild(printContainer);

        // --- PERBAIKAN 1: Ambil Elemen SVG-nya utuh, bukan cuma text HTML-nya ---
        const originalSvg = document.getElementById('tree-svg');

        for (let r = 0; r < 3; r++) {
            for (let c = -1; c <= 1; c++) {
                const x = startX + (c * pw);
                const y = startY + (r * ph);

                const pageDiv = document.createElement('div');
                pageDiv.className = 'print-page';
                pageDiv.style.width = `${pw}px`;
                pageDiv.style.height = `${ph}px`;

                // --- PERBAIKAN 2: Gunakan cloneNode ---
                const svgClone = originalSvg.cloneNode(true);
                svgClone.setAttribute('width', '100%');
                svgClone.setAttribute('height', '100%');

                // Potong sesuai ukuran kertas pada koordinat yang tepat
                svgClone.setAttribute('viewBox', `${x} ${y} ${pw} ${ph}`);

                // --- PERBAIKAN 3: KUNCI UTAMA! ---
                // D3.js membungkus semua pan/zoom di dalam tag <g> pertama.
                // Kita harus menghapus efek zoom/pan itu agar posisinya kembali ke titik absolut (0,0)
                const mainG = svgClone.querySelector('g');
                if (mainG) {
                    mainG.setAttribute('transform', 'translate(0,0) scale(1)');
                }

                // --- PERBAIKAN 4: FIX FOTO KOTAK (Membuat ID ClipPath jadi Unik) ---
                const clipPaths = svgClone.querySelectorAll('clipPath');
                clipPaths.forEach((clip) => {
                    const oldId = clip.getAttribute('id');
                    const newId = `${oldId}-print-${r}-${c}`; // Buat ID unik per halaman
                    clip.setAttribute('id', newId);

                    // Cari gambar yang pakai clip path ini, lalu perbarui link-nya
                    const images = svgClone.querySelectorAll(`[clip-path="url(#${oldId})"]`);
                    images.forEach(img => {
                        img.setAttribute('clip-path', `url(#${newId})`);
                    });
                });

                // Sembunyikan garis bantu putus-putus di hasil cetak
                const paperLayer = svgClone.querySelector('#paper-layer');
                if (paperLayer) paperLayer.style.display = 'none';

                // Hapus efek kotak menyala (selected) jika sedang diklik
                const selectedCards = svgClone.querySelectorAll('.selected');
                selectedCards.forEach(card => card.classList.remove('selected'));

                pageDiv.appendChild(svgClone);
                printContainer.appendChild(pageDiv);
            }
        }

        window.print();

        setTimeout(() => {
            printContainer.remove();
        }, 1000);
    };

    window.switchTemplate = (templateId) => {
        window.activeTemplateId = templateId || null;
        if (templateId && window.dbTemplates[templateId]) {
            // Load posisi dari database
            window.customPositions = window.dbTemplates[templateId].positions || {};
        } else {
            // Kembali ke susunan otomatis
            window.customPositions = {};
        }
        renderTree(true);
        updateDefaultButtonUI();
    };

    // Fungsi mengubah warna & teks tombol default
    function updateDefaultButtonUI() {
        const btn = document.getElementById('btn-toggle-default');
        const icon = document.getElementById('icon-toggle-default');
        const text = document.getElementById('text-toggle-default');
        if (!btn) return;

        if (!window.activeTemplateId) {
            // Jika di mode Susunan Otomatis D3 (Disabled)
            btn.style.background = '#d1d5db';
            btn.style.cursor = 'not-allowed';
            btn.disabled = true;
            text.innerText = 'Jadikan Utama';
            icon.className = 'ti ti-star';
        } else {
            btn.disabled = false;
            btn.style.cursor = 'pointer';

            // Cek apakah template yang dipilih saat ini adalah template default
            const isDefault = window.dbTemplates[window.activeTemplateId].is_default;

            if (isDefault) {
                btn.style.background = '#64748b'; // Warna Abu-abu gelap
                text.innerText = 'Hapus Default';
                icon.className = 'ti ti-star-off';
                btn.title = "Hapus status utama, kembali ke susunan otomatis";
            } else {
                btn.style.background = '#f59e0b'; // Warna Oranye
                text.innerText = 'Jadikan Utama';
                icon.className = 'ti ti-star';
                btn.title = "Jadikan layout ini otomatis terbuka pertama kali";
            }
        }
    }

    // Panggil saat halaman pertama kali selesai dimuat
    document.addEventListener("DOMContentLoaded", updateDefaultButtonUI);

    // Fungsi Update (Menimpa template yang sedang aktif)
    window.saveTemplate = () => {
        if (!window.activeTemplateId) {
            return window.saveAsNewTemplate(); // Jika sedang di mode otomatis, alihkan ke Simpan Baru
        }
        sendTemplateToServer(window.activeTemplateId, window.dbTemplates[window.activeTemplateId].name);
    };

    // Fungsi Create Baru dengan UI Input Modal dari SweetAlert2
    window.saveAsNewTemplate = () => {
        if (typeof Swal !== 'undefined') {
            Swal.fire({
                title: 'Buat Layout Baru',
                input: 'text',
                inputLabel: 'Masukkan nama untuk layout baru ini:',
                inputValue: 'Layout Baru',
                inputPlaceholder: 'Misal: Layout Kertas A3 Merenggang',
                showCancelButton: true,
                confirmButtonText: '<i class="ti ti-device-floppy"></i> Simpan',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#2563eb', // Warna biru primer
                cancelButtonColor: '#6b7280', // Warna abu-abu
                inputValidator: (value) => {
                    if (!value || value.trim() === '') {
                        return 'Nama layout tidak boleh kosong, Bro!';
                    }
                }
            }).then((result) => {
                // Jika user klik simpan dan inputan valid
                if (result.isConfirmed && result.value) {
                    sendTemplateToServer(null, result.value.trim());
                }
            });
        } else {
            // Jaga-jaga kalau internet putus & SweetAlert2 gagal load, pakai fallback prompt jadul
            let name = prompt("Masukkan nama untuk layout baru ini:", "Layout Baru");
            if (name && name.trim() !== "") {
                sendTemplateToServer(null, name.trim());
            }
        }
    };

    // Fungsi AJAX ke Server
    function sendTemplateToServer(templateId, templateName) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        if (typeof showToast === 'function') showToast('Menyimpan ke server...', false);

        fetch(`/family-admin/${window.familyId}/template`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    template_id: templateId,
                    name: templateName,
                    positions: window.customPositions
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (typeof showToast === 'function') showToast(data.message, false);
                    // Reload halaman sejenak agar dropdown select HTML terupdate otomatis dari database
                    setTimeout(() => window.location.reload(), 800);
                }
            })
            .catch(err => alert('Terjadi kesalahan jaringan!'));
    }

    // Fungsi Hapus Template
    window.deleteTemplate = () => {
        if (!window.activeTemplateId) {
            alert("Anda sedang berada di mode susunan otomatis. Tidak ada yang perlu dihapus.");
            return;
        }

        if (confirm(
                `Yakin ingin menghapus layout "${window.dbTemplates[window.activeTemplateId].name}" secara permanen?`
            )) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

            fetch(`/family-admin/template/${window.activeTemplateId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': csrfToken,
                        'Accept': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        if (typeof showToast === 'function') showToast(data.message, false);
                        setTimeout(() => window.location.reload(), 800);
                    }
                });
        }
    };

    // Fungsi untuk menembak API AJAX "Toggle Default"
    window.toggleDefaultTemplate = () => {
        if (!window.activeTemplateId) return;

        const template = window.dbTemplates[window.activeTemplateId];
        const isCurrentlyDefault = template.is_default; // true jika sudah jadi default
        const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        // Pesan konfirmasi dinamis
        const confirmMsg = isCurrentlyDefault
            ? `Hapus "${template.name}" dari status layout utama?\n(Web akan kembali ke susunan otomatis D3)`
            : `Jadikan layout "${template.name}" sebagai tampilan utama otomatis?`;

        if (confirm(confirmMsg)) {
            if (typeof showToast === 'function') showToast('Memproses...', false);

            fetch(`/family-admin/template/${window.activeTemplateId}/set-default`, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Content-Type': 'application/json',
                    'Accept': 'application/json'
                },
                // Kirim niat kita: kebalikan dari status saat ini
                body: JSON.stringify({
                    is_default: !isCurrentlyDefault
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    if (typeof Swal !== 'undefined') {
                        Swal.fire({ icon: 'success', title: 'Berhasil!', text: data.message, timer: 1500, showConfirmButton: false });
                    } else {
                        alert(data.message);
                    }
                    setTimeout(() => window.location.reload(), 1000);
                }
            })
            .catch(err => alert('Terjadi kesalahan jaringan!'));
        }
    };
</script>
</body>

</html>
