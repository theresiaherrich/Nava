<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SIAKAD SMAN 1 Malang - BK' }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/sidebar.css', 'resources/css/topbar.css', 'resources/js/app.js', 'resources/js/topbar.js', 'resources/css/bk/bk.css'])
</head>
<body class="bg-[#f8fafc] text-slate-800 antialiased font-['Plus_Jakarta_Sans',sans-serif]">
    <div class="flex min-h-screen">
        <x-sidebar :context="$shell ?? null" />

        <div class="flex-1 flex flex-col min-w-0 md:ml-[220px]">
            <x-topbar :context="$shell ?? null" />

            <main class="flex-1 p-6 md:p-8 max-w-7xl w-full mx-auto">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>

