<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login - {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="font-sans text-gray-900 antialiased bg-slate-100">
    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 px-4">
        <div class="text-center mb-4">
            <div class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-emerald-600 text-white font-bold text-2xl shadow-md mb-2">
                BS
            </div>
            <h1 class="text-xl font-bold text-slate-800">Sistem Informasi Bank Sampah</h1>
            <p class="text-xs text-slate-500 mt-1">Muhammad Akbari Hidayah &bull; 07TPLP023</p>
        </div>

        <div class="w-full sm:max-w-md mt-2 px-6 py-6 bg-white shadow-md overflow-hidden sm:rounded-xl border border-slate-200">
            {{ $slot }}
        </div>
    </div>
</body>
</html>