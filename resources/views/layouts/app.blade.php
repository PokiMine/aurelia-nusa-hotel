<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Aurelia Nusa Hotel</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .navbar {
            height: 70px;
            background: rgba(0,0,0,0.85);
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 60px;
            color: white;
        }

        .nav-left {
            font-weight: 300;
            letter-spacing: 2px;
            font-size: 16px;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .nav-right a {
            color: #fff;
            text-decoration: none;
            font-size: 14px;
        }

        .nav-right a:hover {
            opacity: .8;
        }

        .logout-btn {
            background: #bfa76f;
            color: #000;
            border: none;
            padding: 6px 14px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 13px;
        }
    </style>
</head>
<body>

<nav class="navbar">
    <div class="nav-left">
        Aurelia Nusa Hotel
    </div>

    <div class="nav-right">
        <a href="{{ url('/') }}">Home</a>
        <a href="{{ url('/rooms') }}">Reserve</a>

        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ url('/admin/reservations') }}" style="color:#bfa76f;">
                    Admin
                </a>
            @endif

            <a href="{{ route('my.reservations') }}">
                {{ auth()->user()->name }}
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="logout-btn">
                    Logout
                </button>
            </form>
        @else
            <a href="{{ route('login') }}">Login</a>
        @endauth
    </div>
</nav>

@yield('content')

</body>
</html>
