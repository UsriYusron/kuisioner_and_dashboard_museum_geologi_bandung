<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Terima Kasih - Museum Geologi</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Tailwind CSS CDN -->
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <!-- Icon -->
    <link rel="icon" href="{{ asset('/img/logo-mg.png') }}">
</head>

<body class="bg-orange-500 text-center text-white min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-blue-900 py-3">
        <div class="container mx-auto flex flex-col items-center">
            <div class="flex justify-center items-center gap-6">
                <img src="{{ asset('img/logo-esdm.png') }}" alt="Logo ESDM" class="h-12">
                <img src="{{ asset('img/logo-mg.png') }}" alt="Logo Museum Geologi" class="h-12">
            </div>
            <h1 class="text-sm md:text-base font-semibold">SURVEI KEPUASAN MASYARAKAT DAN INDEKS PERSEPSI KORUPSI -
                MUSEUM GEOLOGI</h1>
        </div>
    </header>

    <!-- Konten utama -->
    <main class="flex-1 flex flex-col items-center justify-center px-4">
        <svg class="w-20 h-20 text-green-400 mb-4" fill="none" stroke="currentColor" stroke-width="2"
            viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
        </svg>
        <p class="text-lg font-bold mb-2 text-black">Terima kasih atas partisipasi Anda.</p>
        <p class="text-base max-w-md text-gray-500">Data Anda telah berhasil terkirim. Masukan Anda sangat berarti bagi
            peningkatan layanan Museum Geologi Bandung.</p>
    </main>

    <!-- Footer -->
    <!-- Footer -->
    <footer class="bg-blue-900 text-white py-2 text-sm">
        <div class="flex justify-center space-x-6">
            <!-- Instagram -->
            <a href="https://www.instagram.com/museum_geologi?igsh=MTkwaHhqMDFuMnNneg==" target="_blank"
                class="hover:text-pink-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path
                        d="M7.75 2h8.5A5.75 5.75 0 0 1 22 7.75v8.5A5.75 5.75 0 0 1 16.25 22h-8.5A5.75 5.75 0 0 1 2 16.25v-8.5A5.75 5.75 0 0 1 7.75 2zm0 1.5A4.25 4.25 0 0 0 3.5 7.75v8.5A4.25 4.25 0 0 0 7.75 20.5h8.5a4.25 4.25 0 0 0 4.25-4.25v-8.5A4.25 4.25 0 0 0 16.25 3.5h-8.5zM12 7a5 5 0 1 1 0 10 5 5 0 0 1 0-10zm0 1.5a3.5 3.5 0 1 0 0 7 3.5 3.5 0 0 0 0-7zm5.25-.88a1.12 1.12 0 1 1 0 2.25 1.12 1.12 0 0 1 0-2.25z" />
                </svg>
            </a>

            <!-- Facebook -->
            <a href="https://www.facebook.com/share/g/16MxMFC6F8/" target="_blank" class="hover:text-blue-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path
                        d="M22 12a10 10 0 1 0-11.5 9.87v-6.99h-2.3V12h2.3V9.8c0-2.28 1.35-3.54 3.42-3.54.99 0 2.04.18 2.04.18v2.25h-1.15c-1.14 0-1.5.71-1.5 1.43V12h2.56l-.41 2.88h-2.15v6.99A10 10 0 0 0 22 12z" />
                </svg>
            </a>

            <!-- YouTube -->
            <a href="https://www.youtube.com/channel/UCAsCH8dLiXoo3sHXoHQyYEQ" target="_blank"
                class="hover:text-red-500">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path
                        d="M21.8 8.001a2.75 2.75 0 0 0-1.94-1.94C18.25 6 12 6 12 6s-6.25 0-7.86.061a2.75 2.75 0 0 0-1.94 1.94C2 9.601 2 12.001 2 12.001s0 2.4.2 4.001a2.75 2.75 0 0 0 1.94 1.94C5.75 18 12 18 12 18s6.25 0 7.86-.058a2.75 2.75 0 0 0 1.94-1.94c.14-1.601.2-4.001.2-4.001s0-2.4-.2-4.001zM10 14.65v-5.3l4.5 2.65-4.5 2.65z" />
                </svg>
            </a>

            <!-- Twitter / X -->
            <a href="https://x.com/museum_geologi" target="_blank" class="hover:text-gray-300">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                    <path
                        d="M22 4.01c-.77.35-1.6.58-2.47.69a4.2 4.2 0 0 0 1.83-2.33 8.18 8.18 0 0 1-2.6.99A4.12 4.12 0 0 0 16.11 2c-2.28 0-4.13 1.85-4.13 4.13 0 .32.04.64.1.94A11.69 11.69 0 0 1 3.15 3.1a4.13 4.13 0 0 0 1.28 5.51 4.03 4.03 0 0 1-1.87-.52v.05c0 2.01 1.43 3.68 3.32 4.06a4.15 4.15 0 0 1-1.86.07 4.14 4.14 0 0 0 3.86 2.87A8.3 8.3 0 0 1 2 18.57a11.7 11.7 0 0 0 6.29 1.84c7.55 0 11.68-6.25 11.68-11.67l-.01-.53A8.18 8.18 0 0 0 22 4.01z" />
                </svg>
            </a>
        </div>

        <p class="mt-2">&copy; {{ date('Y') }} Museum Geologi Bandung</p>
    </footer>


</body>

</html>
