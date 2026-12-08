<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIAKAD SMAN 1 Malang - BK' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Plus Jakarta Sans', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    @vite(['resources/css/app.css', 'resources/css/sidebar.css', 'resources/css/topbar.css', 'resources/js/app.js', 'resources/js/topbar.js', 'resources/js/bk/layout.js', 'resources/css/bk/bk.css'])
</head>
@php
    $account = auth()->user();
    $roles = config('siakad.roles');
    $activeRole = \App\Support\AcademicAccess::peranAktif();
    $semester = \App\Models\Semester::aktif()?->loadMissing('tahunAjaran');
    $academicYear = $semester
        ? $semester->tahunAjaran->nama.' · '.ucfirst(strtolower($semester->nama))
        : '2026/2027 · Ganjil';
@endphp
<body class="bg-[#f8fafc] text-slate-800 antialiased font-['Plus_Jakarta_Sans',sans-serif]">
    <div class="flex min-h-screen">
        <x-sidebar :academic-year="$academicYear" />
        <div class="flex-1 flex flex-col min-w-0 min-[769px]:ml-[220px] overflow-x-hidden">
            <x-topbar
                :role="$roles[$activeRole] ?? ($account?->role ?? '')"
                :academic-year="$academicYear"
                :search-mode="in_array($activeRole, ['SISWA', 'ORANG_TUA'], true) ? 'menu' : 'siswa'"
                :profile-url="route('password.change')" />
            <main class="bk-main flex-1 p-4 sm:p-6 md:p-8 w-full">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
