<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIAKAD SMAN 1 Malang - BK' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/sidebar.css', 'resources/js/app.js', 'resources/css/bk/bk.css'])
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased font-['Plus_Jakarta_Sans',sans-serif]">
    <div class="flex min-h-screen">
        <x-sidebar :context="$shell ?? null" :academic-year="$shell['academicYear'] ?? '2026/2027 · Ganjil'" />

        <div class="flex-1 flex flex-col min-w-0 min-[769px]:ml-[220px] overflow-x-hidden">
            <x-topbar :context="$shell ?? null" :academic-year="$shell['academicYear'] ?? '2026/2027 · Ganjil'" />

            <main class="bk-main flex-1 w-full">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>

