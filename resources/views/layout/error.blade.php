<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @yield('icon')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <style>
        .img-head {
            width: 100%;
            max-width: 600px;
            min-width: 200px;
            height: auto;
        }

    </style>
    @yield('content')
</body>
</html>