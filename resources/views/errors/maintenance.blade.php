<!doctype html>
<html><head><meta charset="utf-8"><title>Maintenance</title>
<script src="https://cdn.tailwindcss.com"></script></head>
<body class="bg-black text-white min-h-screen flex items-center justify-center p-6">
<div class="text-center max-w-md">
    <div class="text-6xl mb-4">🛠️</div>
    <h1 class="text-3xl font-bold">Maintenance Mode</h1>
    <p class="mt-3 text-slate-300">{{ $settings['maintenance_message'] ?? 'Website sedang dalam perbaikan. Coba beberapa saat lagi.' }}</p>
</div></body></html>
