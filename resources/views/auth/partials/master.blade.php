<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
    <title>Itelo Events - Gestion d'Événements</title>
    <!-- General CSS Files -->
    <link rel="stylesheet" href="{{ asset('assets/dashboard/assets/css/app.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dashboard/assets/bundles/izitoast/css/iziToast.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dashboard/assets/bundles/jqvmap/dist/jqvmap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dashboard/assets/bundles/flag-icon-css/css/flag-icon.min.css') }}">
    <!-- Template CSS -->
    <link rel="stylesheet" href="{{ asset('assets/dashboard/assets/css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dashboard/assets/css/components.css') }}">
    <!-- Custom style CSS -->
    <link rel="stylesheet" href="{{ asset('assets/dashboard/assets/css/custom.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/itelo-logo.svg') }}" />
</head>

<body>
    <div class="loader"></div>
    <div id="app">
        <!-- main @s -->
        <main class="content">
            @yield('content')
        </main>
        <!-- main @e -->
    </div>

    <!-- General JS Scripts -->
    <script src="{{ asset('assets/dashboard/assets/js/app.min.js') }}"></script>
    <!-- JS Libraies -->
    <!-- Page Specific JS File -->
    <!-- Template JS File -->
    <script src="{{ asset('assets/dashboard/assets/js/scripts.js') }}"></script>
    <!-- Custom JS File -->
    <script src="{{ asset('assets/dashboard/assets/js/custom.js') }}"></script>
</body>

</html>
