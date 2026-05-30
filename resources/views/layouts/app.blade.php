<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ config('app.name', 'Kibaid Gereja') }}</title>

        <!-- Tailwind CSS CDN for immediate styling -->
        <script src="https://cdn.tailwindcss.com"></script>
        
        <style>
            html {
                scroll-behavior: smooth;
            }
            
            body {
                font-family: 'Instrument Sans', -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            }
            
            /* Smooth scroll link transitions */
            a[href^="#"] {
                scroll-behavior: smooth;
            }

            .hero-3d-container {
                perspective: 1800px;
                perspective-origin: top center;
            }

            .hero-3d-card {
                transform-style: preserve-3d;
                animation: float3D 12s ease-in-out infinite;
            }

            .hero-3d-card::before {
                content: '';
                position: absolute;
                inset: -1px;
                border-radius: inherit;
                background: linear-gradient(135deg, rgba(34, 211, 238, 0.18), rgba(168, 85, 247, 0.10));
                filter: blur(24px);
                z-index: -1;
            }

            .card-3d {
                perspective: 1000px;
                transform-style: preserve-3d;
                transition: transform 0.35s ease, box-shadow 0.35s ease;
            }

            .card-3d:hover {
                transform: translateZ(10px) rotateX(3deg) rotateY(-5deg);
                box-shadow: 0 40px 80px rgba(15, 23, 42, 0.18);
            }

            .auth-background {
                background: radial-gradient(circle at top left, rgba(56, 189, 248, 0.18), transparent 25%),
                            radial-gradient(circle at bottom right, rgba(168, 85, 247, 0.16), transparent 20%),
                            linear-gradient(160deg, #0f172a 0%, #111827 55%, #0f172a 100%);
            }

            .auth-card {
                min-width: 360px;
                max-width: 420px;
                background: rgba(15, 23, 42, 0.85);
                border: 1px solid rgba(148, 163, 184, 0.15);
                box-shadow: 0 30px 80px rgba(15, 23, 42, 0.4);
                backdrop-filter: blur(22px);
                transition: transform 0.4s ease, box-shadow 0.4s ease, border-color 0.3s ease;
            }

            .auth-card:hover {
                transform: translateY(-4px);
                border-color: rgba(56, 189, 248, 0.35);
                box-shadow: 0 40px 100px rgba(15, 23, 42, 0.5);
            }

            .auth-input {
                background: rgba(255,255,255,0.06);
                border: 1px solid rgba(148, 163, 184, 0.18);
                color: #e2e8f0;
            }

            .auth-input:focus {
                border-color: rgba(56, 189, 248, 0.8);
                box-shadow: 0 0 0 4px rgba(56, 189, 248, 0.12);
            }

            .auth-button {
                background: linear-gradient(135deg, #14b8a6 0%, #0ea5e9 100%);
                box-shadow: 0 20px 40px rgba(14, 165, 233, 0.25);
            }

            @keyframes float3D {
                0%, 100% {
                    transform: translate3d(0, 0, 0) rotateX(0deg) rotateY(0deg);
                }
                25% {
                    transform: translate3d(0, -14px, 8px) rotateX(1deg) rotateY(2deg);
                }
                50% {
                    transform: translate3d(0, -6px, 12px) rotateX(-1deg) rotateY(-2deg);
                }
                75% {
                    transform: translate3d(0, -10px, 6px) rotateX(0.5deg) rotateY(1deg);
                }
            }
        </style>

        @stack('styles')
    </head>
    <body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] antialiased">
        @include('partials.navbar')

        <div class="min-h-screen pt-20 lg:pt-24">
            @yield('content')
        </div>

        @include('partials.footer')

        @stack('scripts')
    </body>
</html>
