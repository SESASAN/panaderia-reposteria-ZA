<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">

    <title>Panel de empleados - Panadería y Repostería Zhandra Araujo</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logoconnegro.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Merriweather:wght@400;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="m-0 flex min-h-screen flex-col bg-cafe-50 bg-[url(/images/fondotrigo-removebg-preview.png)] bg-top bg-no-repeat font-serif bg-[length:min(900px,80%)_auto] p-0 max-480:text-[14px]">
    <x-HdEmpleado />

    <main class="flex flex-1 flex-col items-center justify-center p-4 max-768:p-8 max-480:px-2 max-480:py-6">
        {{ $slot }}
    </main>

    <x-Footer />

    @stack('scripts')
</body>

</html>
