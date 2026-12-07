<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"  @class(['dark' => ($appearance ?? 'system') == 'dark'])>
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="theme-color" content="#059669">

        {{-- Inline script to detect system dark mode preference and apply it immediately --}}
        <script>
            (function() {
                const appearance = '{{ $appearance ?? "system" }}';

                if (appearance === 'system') {
                    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

                    if (prefersDark) {
                        document.documentElement.classList.add('dark');
                    }
                }
            })();
        </script>

        {{-- Inline style to set the HTML background color based on our theme in app.css --}}
        <style>
            html {
                background-color: oklch(1 0 0);
            }

            html.dark {
                background-color: oklch(0.145 0 0);
            }
        </style>

        <link rel="icon" href="/favicon.ico" sizes="any">
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">

        @fonts

        @vite(['resources/css/app.css', 'resources/js/app.ts', "resources/js/pages/{$page['component']}.vue"])
        <x-inertia::head>
            <title>{{ config('app.name', 'BikriPOS') }}</title>
        </x-inertia::head>
        @if (request()->routeIs('home'))
            <script type="application/ld+json">
                {!! json_encode([
                    '@context' => 'https://schema.org',
                    '@type' => 'SoftwareApplication',
                    'name' => 'BikriPOS',
                    'applicationCategory' => 'BusinessApplication',
                    'operatingSystem' => 'Web',
                    'url' => url('/'),
                    'description' => 'Multi-tenant cloud POS, Due (Baki) ledger, inventory, and cash register software built for Bangladeshi retail shops and super shops.',
                    'offers' => [
                        '@type' => 'Offer',
                        'priceCurrency' => 'BDT',
                        'price' => '499',
                    ],
                    'publisher' => [
                        '@type' => 'Organization',
                        'name' => 'BikriPOS Technologies',
                        'url' => url('/'),
                        'logo' => url('/images/bikripos-logo.svg'),
                        'address' => [
                            '@type' => 'PostalAddress',
                            'addressLocality' => 'Banani, Dhaka',
                            'addressCountry' => 'BD',
                        ],
                    ],
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
            </script>
            <script type="application/ld+json">
                {!! json_encode([
                    '@context' => 'https://schema.org',
                    '@type' => 'FAQPage',
                    'mainEntity' => [
                        [
                            '@type' => 'Question',
                            'name' => 'What happens to my data if I do not subscribe right after the 7-day trial?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'All your products, sales, and Due records stay completely safe. Whenever you are ready to continue, submit payment via bKash or Nagad to resume selling immediately.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Which thermal printers and barcode scanners are supported?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Any standard 58mm or 80mm thermal receipt printer and any plug-and-play USB or Bluetooth barcode scanner works right out of the box.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Can I sell if my shop internet is slow or drops?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'BikriPOS is a lightweight cloud POS that runs smoothly over standard 4G mobile data or shop Wi-Fi from any phone, tablet, or desktop browser.',
                            ],
                        ],
                        [
                            '@type' => 'Question',
                            'name' => 'Does it support VAT and proper customer invoices?',
                            'acceptedAnswer' => [
                                '@type' => 'Answer',
                                'text' => 'Yes. Set your shop VAT rate in Shop Settings and every sale generates a sequential invoice number and itemized thermal receipt.',
                            ],
                        ],
                    ],
                ], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
            </script>
        @endif
    </head>
    <body class="font-sans antialiased">
        <x-inertia::app />
    </body>
</html>
