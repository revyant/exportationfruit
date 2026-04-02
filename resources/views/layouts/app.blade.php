<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Tredla Foods Co.')</title>
    @vite('resources/css/app.css')
</head>
<body>
<div class="page-bg">
    <div class="bg-orb one"></div>
    <div class="bg-orb two"></div>
    <div class="bg-orb three"></div>
</div>

<header>
    <div class="container navbar">
        <a href="/" class="logo">Tredla Foods Co.</a>

        <nav>
            <ul class="nav-links">
                <li><a href="/">Home</a></li>
                <li><a href="/products">Products</a></li>
                <li><a href="/about">About</a></li>
                <li><a href="/contact" class="nav-cta">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>

<main>
    @yield('content')
</main>

<footer>
    <div class="container footer-row">
        <p class="footer-brand">Tredla Foods Co.</p>
        <p class="footer-text">© 2026 Tredla Foods Co. All rights reserved.</p>
    </div>
</footer>
</body>
</html>
