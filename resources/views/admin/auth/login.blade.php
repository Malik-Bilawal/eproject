<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-gray-900 via-gray-800 to-black">

    <div class="bg-gray-900/80 backdrop-blur-md p-8 rounded-2xl shadow-2xl w-full max-w-md border border-gray-700">
        <!-- Heading -->
        <h2 class="text-3xl font-bold text-center text-white mb-8">
            Admin Login
        </h2>

        <!-- Login Form -->
        <form method="POST" action="{{ route('admin.login.submit') }}" class="space-y-6">
            @csrf
            <!-- Email -->
            <div>
                <input type="email" name="email" placeholder="Email"
                    class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white placeholder-gray-400 
                           focus:outline-none focus:ring-2 focus:ring-amber-500 border border-gray-700"
                    required>
            </div>

            <!-- Password -->
            <div>
                <input type="password" name="password" placeholder="Password"
                    class="w-full px-4 py-3 rounded-lg bg-gray-800 text-white placeholder-gray-400 
                           focus:outline-none focus:ring-2 focus:ring-amber-500 border border-gray-700"
                    required>
            </div>

            <!-- Submit Button -->
            <div>
                <button type="submit"
                    class="w-full bg-amber-500 hover:bg-amber-600 text-black font-bold py-3 rounded-lg 
                           transition duration-300 shadow-md hover:shadow-lg">
                    Login
                </button>
            </div>
        </form>

    </div>

</body>
</html>
