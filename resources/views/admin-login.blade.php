<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-sm">
        <h2 class="text-2xl text-center mb-6 text-gray-800">Admin Login</h2>
        @error('user')
            <div class="text-red-500">{{ $message }}</div>
        @enderror
        <form action="/admin-login" method="post" class="space-y-4">
            @csrf
            <div>
                <label for="" class="text-gray-600 mb-1">Admin name</label>
                <input type="text" placeholder="Enter Name" name="name"
                    class="w-full px-4 border border-gray-300 rounded-xl py-2 focus:outline-none"
                >
                @error('name')
                    <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>
            <div>
                <label for="" class="text-gray-600 mb-1">Password</label>
                <input type="pas sword" placeholder="Enter Password" name="password"
                    class="w-full px-4 border border-gray-300 rounded-xl py-2 focus:outline-none"
                >
                @error('password')
                    <div class="text-red-500">{{ $message }}</div>
                @enderror
            </div>
            <button type="submit" class="w-full bg-blue-500 rounded-2xl px-4 py-2 text-white">Login</button>
        </form>
    </div>
</body>
</html>