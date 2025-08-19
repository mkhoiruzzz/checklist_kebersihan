<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checklist Kebersihan</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 font-sans antialiased">

    <div class="max-w-5xl mx-auto py-6 px-4">
        {{-- Header --}}
        <div class="flex justify-between items-center border-b pb-4 mb-6">
            <h1 class="text-2xl font-bold text-brown-700">📋 Checklist Kebersihan</h1>
            <div class="text-right">
                <p class="text-sm text-gray-500">Tanggal</p>
                <p class="font-semibold text-orange-600">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</p>
            </div>
        </div>
    </div>

</body>
</html>
