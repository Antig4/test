<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Student & Faculty Profile Management System</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white shadow-lg rounded-lg w-full max-w-md p-8 text-center border border-gray-200">
        <!-- Logo -->
        <div class="flex justify-center mb-4">
            <div class="w-14 h-14 bg-gray-800 rounded-full flex items-center justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0v7m0-7l-9-5m9 5l9-5" />
                </svg>
            </div>
        </div>

        <!-- Title -->
        <h2 class="text-lg font-semibold text-gray-800 mb-1">Student & Faculty Profile Management System</h2>
        <p class="text-gray-500 text-sm mb-8">Sign in to continue</p>

        <!-- Form -->
        <form method="POST" action="{{ route('login.submit') }}">

            @csrf
            <div class="text-left mb-4">
                <label for="username" class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                <input type="text" id="username" name="username" placeholder="Enter your username"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-800">
            </div>
            <div class="text-left mb-6">
                <label for="password" class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                <input type="password" id="password" name="password" placeholder="Enter your password"
                       class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-gray-800">
            </div>
            <button type="submit"
                    class="w-full bg-gray-800 text-white font-medium py-2 rounded-md hover:bg-gray-900 transition">
                Sign in
            </button>
        </form>
    </div>

</body>
</html>
