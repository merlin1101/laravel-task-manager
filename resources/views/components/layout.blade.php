<!-- resources/views/components/layout.blade.php -->

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Simplify task management with our intuitive app designed for teams. Organize projects, assign tasks, and achieve goals faster—all in one place.">
        <title>{{ $title ?? 'Dashboard' }}</title>
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    </head>
    <body>
        <header>
            @include('components.header')
        </header>
        <main>
            {{ $slot }}
        </main>
        <footer>
            @include('components.footer')
        </footer>
        <!-- Javascript files -->
        <script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
        @stack('scripts')
    </body>
</html>