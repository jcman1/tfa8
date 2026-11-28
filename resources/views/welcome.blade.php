
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS System</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-white shadow p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">POS System</h1>

            <div>
                @auth
                    <a href="{{ route('dashboard') }}" class="mr-4">Dashboard</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit">Log Out</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="mr-4">Log In</a>
                    <a href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-7xl mx-auto p-6">
        <h2 class="text-3xl font-bold mb-4">Welcome to the POS System</h2>
        <p>Manage your customers and users through the dashboard.</p>

        @auth
            <div class="mt-6">
                <a href="{{ route('customers.index') }}"
                   class="bg-blue-600 text-white px-4 py-2 rounded mr-2">
                    Manage Customers
                </a>

                <a href="{{ route('users.index') }}"
                   class="bg-green-600 text-white px-4 py-2 rounded">
                    Manage Users
                </a>
            </div>
        @endauth
    </main>

</body>
</html>
