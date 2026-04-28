<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Categories</title>
    @vite('resources/css/app.css')
</head>
<body>
    <x-navbar name="{{ $name }}"></x-navbar>
    @if(session('category'))
    <div class="bg-green-700 text-white p-2">
        {{session('category')}}
    </div>
    @endif
    <div class="bg-gray-100 flex justify-center pt-10">
        <div class="bg-white p-8 rounded-2xl shadow-lg w-full max-w-sm">
            <h2 class="text-2xl text-center mb-6 text-gray-800">Add Category</h2>
            @error('user')
                <div class="text-red-500">{{ $message }}</div>
            @enderror
            <form action="add-category" method="post" class="space-y-4">
                @csrf
                <div>
                    <input type="text" placeholder="Enter Category" name="category"
                        class="w-full px-4 border border-gray-300 rounded-xl py-2 focus:outline-none"
                    >
                    @error('name')
                        <div class="text-red-500">{{ $message }}</div>
                    @enderror
                </div>
                <button type="submit" class="w-full bg-blue-500 rounded-2xl px-4 py-2 text-white">Add</button>
            </form>
        </div>
    </div>
</body>
</html>