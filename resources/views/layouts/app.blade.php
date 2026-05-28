<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Haikal</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #0B0F19;
        }
    </style>
</head>
<body class="text-slate-200 antialiased selection:bg-indigo-500 selection:text-white">

    @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    <footer class="bg-[#070a10] text-slate-500 py-8 text-center text-sm border-t border-slate-900">
        <p>&copy; {{ date('Y') }} Portfolio Pribadi. Built with Laravel & Tailwind.</p>
    </footer>

</body>
</html>
