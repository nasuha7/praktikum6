<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'My App')</title>

    {{-- Tailwind CDN (tanpa Vite) --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex flex-col min-h-screen">

    {{-- Header --}}
    <header>
        @include('components.header')
    </header>

    {{-- Content --}}
    <main class="flex-grow container mx-auto p-6">
        <h1 class="text-2xl font-bold mb-4 text-gray-700">
            List Produk
        </h1>

        <div class="bg-white shadow-md rounded-lg p-4">
            @yield('content')
        </div>
    </main>

    {{-- Footer --}}
    <footer class="mt-6">
        @include('components.footer')
    </footer>

</body>
</html>