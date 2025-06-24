<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Favicon base -->
        <link rel="icon" type="image/png" sizes="16x16" href="images/favicon-16x16.png">
        <link rel="icon" type="image/png" sizes="32x32" href="images/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="48x48" href="images/favicon-48x48.png">
        <link rel="icon" type="image/png" sizes="96x96" href="images/favicon-96x96.png">
        <link rel="icon" type="image/png" sizes="192x192" href="images/favicon-192x192.png">
        <link rel="icon" type="image/svg+xml" href="images/favicon.svg">
        <link rel="shortcut icon" href="images/favicon.ico" type="image/x-icon">

        <!-- Apple Touch Icon -->
        <link rel="apple-touch-icon" sizes="180x180" href="images/favicon-180x180.png">

        <!-- Manifest (opzionale se hai un PWA) -->
        <!-- <link rel="manifest" href="/site.webmanifest"> -->

        <!-- Tema per browser Windows -->
        <meta name="msapplication-TileColor" content="#ffffff">
        <meta name="msapplication-TileImage" content="images/favicon-192x192.png">
        <meta name="theme-color" content="#ffffff">        

        {{-- ziggy routes --}}
        @routes        

        <!-- Scripts -->
        @vite(['resources/js/app.ts', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia

        <script src="https://js.stripe.com/basil/stripe.js"></script>
    </body>
</html>
