<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1">

    <meta
        name="csrf-token"
        content="{{ csrf_token() }}">

    <title>
        SIMDIS UINSI
    </title>

    <link
        rel="icon"
        type="image/x-icon"
        href="{{ asset('favicon.ico') }}">

    <link
        rel="preconnect"
        href="https://fonts.bunny.net">

    <link
        href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap"
        rel="stylesheet" />

    @vite([
        'resources/css/app.css',
        'resources/js/app.js'
    ])

</head>

<body class="font-sans antialiased">

    {{-- Latar hijau + partikel --}}
    <div id="tsparticles"
         class="fixed inset-0 z-0"
         style="background: linear-gradient(135deg, #3CA35D, #2e8a4b);"></div>

    <div class="relative z-10 min-h-screen flex items-center justify-center px-4">

        <div class="w-full max-w-md">

            {{-- Branding --}}
            <div class="text-center mb-6">

                <img
                    src="{{ asset('images/simdis-logo.png') }}"
                    alt="Logo UINSI"
                    class="mx-auto h-37 w-auto">

                <h1 class="mt-4 text-2xl font-bold text-slate-800">
                    SIMDIS UINSI
                </h1>

                <p class="mt-1 text-sm font-bold text-slate-800">
                    Sistem Informasi Manajemen Disposisi Surat
                </p>

            </div>


            {{-- Login Card --}}
            <div
                class="overflow-hidden rounded-2xl bg-white px-7 py-7 shadow-2xl">

                {{ $slot }}

            </div>


            {{-- Footer --}}
            <div
                class="mt-6 text-center text-xs text-white/80">

                SIMDIS UINSI
                &copy; {{ date('Y') }}

            </div>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/tsparticles-slim@2.12.0/tsparticles.slim.bundle.min.js"></script>
    <script>
        tsParticles.load("tsparticles", {
            fpsLimit: 60,
            detectRetina: true,
            particles: {
                number: { value: 70, density: { enable: true, area: 900 } },
                color: { value: "#ffffff" },
                opacity: { value: 0.5 },
                size: { value: { min: 1, max: 4 } },
                links: {
                    enable: true,
                    distance: 140,
                    color: "#ffffff",
                    opacity: 0.3,
                    width: 1
                },
                move: { enable: true, speed: 1.2, outModes: "out" }
            },
            interactivity: {
                events: {
                    onHover: { enable: true, mode: "grab" },
                    onClick: { enable: true, mode: "push" }
                },
                modes: {
                    grab: { distance: 160, links: { opacity: 0.6 } },
                    push: { quantity: 3 }
                }
            }
        });
    </script>

</body>