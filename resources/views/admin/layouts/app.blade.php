

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'Admin Portal Orang Tua') - SIAKAD SMAN 1</title>

    {{-- Font untuk sidebar --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    >

    {{-- CSS utama aplikasi --}}
    @vite([
        'resources/css/app.css',
        'resources/css/portal-orang-tua.css',
        'resources/css/admin.css',
        'resources/css/sidebar.css',
        'resources/js/app.js'
    ])

    @stack('styles')
</head>


<body style="display: flex; margin: 0; min-height: 100vh;">

    {{-- SIDEBAR ADMIN: menggunakan komponen yang sama dengan Portal Orang Tua --}}
    <x-sidebar
    />

    
<main style="flex: 1; min-width: 0; margin-left: 220px;">

    {{-- TOPBAR: disamakan dengan layout A1, A2, A3 --}}
    <x-topbar
        :role="config('siakad.roles')[\App\Support\AcademicAccess::peranAktif()] ?? (auth()->user()?->role ?? '')"
        :academic-year="$academicYear ?? '2026/2027 · Ganjil'"
        :search-mode="in_array(\App\Support\AcademicAccess::peranAktif(), ['SISWA', 'ORANG_TUA'], true) ? 'menu' : 'siswa'"
        :profile-url="route('password.change')"
    />

    {{-- WRAPPER KONTEN ADMIN TETAP DIPERTAHANKAN --}}
    <div class="pt pt--admin">

        <div class="pt-page pt-admin-page">

            @if (session('success'))
                <div class="pt-admin-alert pt-admin-alert--success" role="status">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="pt-admin-alert pt-admin-alert--error" role="alert">
                    {{ session('error') }}
                </div>
            @endif

            @yield('content')

        </div>

    </div>

</main>

</body>
</html>
