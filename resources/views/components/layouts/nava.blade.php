<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kerja Praktek</title>
    <link rel="stylesheet" href="{{asset('css/home.css')}}">
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div class="teks_navbar">
                <a href="{{ route('home') }}" class="active">Home</a>

                @guest
                    <a href="{{ route('login') }}">Login</a>
                @endguest

                @auth
                    <a href="{{ route('dashboard') }}">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <a href="{{ route('logout') }}"
                        onclick="event.preventDefault(); this.closest('form').submit();">
                            Log Out
                        </a>
                    </form>
                @endauth
            </div>
        </nav>
    </div>
</body>
</html>