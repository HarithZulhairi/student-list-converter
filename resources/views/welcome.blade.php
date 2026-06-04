<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Scontex') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-gray-100 text-gray-900 min-h-screen py-10">
        
        <header class="max-w-6xl mx-auto pb-5 ">
            <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">
                <img src="{{ asset('scontext-icon.png') }}" alt="Scontex Logo" class="h-20 inline-block mr-3">
                Scontex Document Converter
            </h1>
        </header>

        <main class="px-4 sm:px-6 lg:px-8">
            <livewire:document-converter />
        </main>

    </body>
</html>