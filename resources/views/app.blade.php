<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Bloodly')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <nav class="navbar">
            <div class="nav-left">
                <a href="{{ route('home') }}" class="brand">Bloodly</a>
            </div>
            <div class="nav-right">
    <ul class="nav-links">
        <li><a href="{{ route('home') }}">Home</a></li>
        <li><a href="{{ route('services') }}">Services</a></li>
        <li><a href="{{ route('about') }}">About Us</a></li>
    </ul>

    <!-- Auth-aware Navbar -->
@guest
    <a href="{{ route('login') }}" class="btn">Login</a>
    <a href="{{ route('register') }}" class="btn">Register</a>
@else
    

    <a href="{{ route('logout') }}"
       onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
       class="btn logout-btn">
       Logout
    </a>

    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display:none;">
        @csrf
    </form>
@endguest

    

</div>

        </nav>
    </header>

    <main class="content">
        @yield('content')
    </main>

    <footer>
        <p>&copy; {{ date('Y') }} Bloodly - Blood Bank Management System</p>
    </footer>
</body>
</html>
