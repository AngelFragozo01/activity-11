<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Menus App')</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 0; padding: 0; }
        .navbar { background-color: #2c3e50; padding: 15px; display: flex; gap: 20px; }
        .navbar a { color: white; text-decoration: none; font-size: 18px; padding: 5px 10px; border-radius: 5px; }
        .navbar a:hover { background-color: #34495e; }
        

        .navbar a.active { 
            background-color: #e74c3c; 
            font-weight: bold; 
        }
        
        .content { padding: 40px; min-height: 60vh; }
        .footer { background-color: #ecf0f1; text-align: center; padding: 20px; margin-top: auto; }
    </style>
</head>
<body style="display: flex; flex-direction: column; min-height: 100vh;">

    <nav class="navbar">
        <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
        <a href="{{ route('photos') }}" class="{{ request()->routeIs('photos') ? 'active' : '' }}">Photos</a>
        <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
    </nav>

    <main class="content">
        @yield('content')
    </main>

    <footer class="footer">
        <p>Proyecto de navegación en Laravel.</p>
    </footer>

</body>
</html>