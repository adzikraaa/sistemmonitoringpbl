<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Pilih Semester') -- SIM-PBL</title>
    <meta name="description" content="@yield('meta_description', 'Pilih Semester Dosen Pengampu - SIM-PBL')">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=Inter:opsz,wght@14..32,400;14..32,500;14..32,600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
    <style>
        .dosen-ps-header {
            background: #fff;
            border-bottom: 1px solid #CFC7BC;
            padding: 0 32px;
            height: 60px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 100;
            gap: 16px;
        }
        @media (max-width: 768px) {
            .dosen-ps-header {
                padding: 0 16px;
            }
            .dosen-ps-sub {
                display: none !important;
            }
            .dosen-ps-user-info {
                display: none !important;
            }
        }
        @media (max-width: 480px) {
            .dosen-ps-header {
                padding: 0 12px;
                gap: 8px;
            }
            .dosen-ps-notif {
                display: none !important;
            }
        }
    </style>
</head>
<body style="margin:0;padding:0;font-family:'Inter',ui-sans-serif,system-ui,sans-serif;background:#FAF8F4;color:#2D2621;min-height:100vh;display:flex;flex-direction:column;">

    {{-- ═══════════════════════════════════════════
         HEADER DOSEN
    ═══════════════════════════════════════════ --}}
    <header class="dosen-ps-header">

        {{-- Kiri: Logo + Identitas Institusi --}}
        <div style="display:flex;align-items:center;gap:14px;flex-shrink:0;">
            <div style="width:36px;height:36px;background:#3B7454;border-radius:8px;display:flex;align-items:center;justify-content:center;font-family:'DM Serif Display',serif;font-size:18px;font-weight:400;color:#fff;letter-spacing:-0.5px;">S</div>
            <div>
                <div style="font-size:14px;font-weight:700;color:#2D2621;letter-spacing:0.01em;line-height:1.1;">SIM-PBL</div>
                <div class="dosen-ps-sub" style="font-size:10.5px;color:#A3978A;font-weight:500;letter-spacing:0.02em;line-height:1.1;">POLITEKNIK NEGERI MALANG</div>
            </div>
        </div>

        {{-- Kanan: Notif + Identitas Dosen + Keluar --}}
        <div style="display:flex;align-items:center;gap:12px;flex-shrink:0;">
            {{-- Ikon Notifikasi --}}
            <form action="{{ route('dosen.notifikasi.baca-semua') }}" method="POST" style="margin:0;">
                @csrf
                <input type="hidden" name="buka_notifikasi" value="1">
                <button type="submit" class="dosen-ps-notif" style="border:0;padding:0;position:relative;width:36px;height:36px;display:flex;align-items:center;justify-content:center;border-radius:50%;cursor:pointer;color:#A3978A;transition:background 0.15s;text-decoration:none;" title="{{ $unreadDosenNotifCount ?? 0 }} notifikasi belum dibaca" aria-label="Buka notifikasi">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8A6 6 0 0 0 6 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 0 1-3.46 0"/></svg>
                    @if(($unreadDosenNotifCount ?? 0) > 0)
                        <span aria-label="{{ $unreadDosenNotifCount }} notifikasi belum dibaca" style="position:absolute;top:0;right:-2px;min-width:17px;height:17px;padding:0 4px;display:flex;align-items:center;justify-content:center;background:#DC2626;color:#fff;border:2px solid #fff;border-radius:999px;font-size:9px;font-weight:700;line-height:1;box-sizing:border-box;">
                            {{ $unreadDosenNotifCount > 99 ? '99+' : $unreadDosenNotifCount }}
                        </span>
                    @endif
                </button>
            </form>

            {{-- Avatar Inisial --}}
            <div style="width:36px;height:36px;background:#3B7454;border-radius:50%;display:flex;align-items:center;justify-content:center;font-size:13px;font-weight:700;color:#fff;flex-shrink:0;letter-spacing:0.5px;">
                {{ strtoupper(substr($userName ?? 'DS', 0, 2)) }}
            </div>

            {{-- Nama & Role --}}
            <div class="dosen-ps-user-info" style="line-height:1.25;">
                <div style="font-size:13.5px;font-weight:600;color:#2D2621;white-space:nowrap;max-width:200px;overflow:hidden;text-overflow:ellipsis;">{{ $userName ?? 'Dosen Pengampu' }}</div>
                <div style="font-size:11.5px;color:#A3978A;font-weight:500;">{{ $userRole ?? 'Dosen Pengampu' }}</div>
            </div>

            {{-- Tombol Keluar --}}
            <form method="POST" action="{{ route('logout') }}" style="margin:0;">
                @csrf
                <button type="submit" title="Keluar" style="width:34px;height:34px;border:1px solid #CFC7BC;border-radius:8px;background:#fff;cursor:pointer;display:flex;align-items:center;justify-content:center;color:#A3978A;transition:all 0.15s;">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                </button>
            </form>
        </div>
    </header>

    {{-- Content --}}
    <main style="flex:1;">
        @yield('content')
    </main>

    @stack('scripts')
</body>
</html>
