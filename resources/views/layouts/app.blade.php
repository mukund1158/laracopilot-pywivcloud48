<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Simple Todo App</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white shadow">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <a href="{{ route('todos.index') }}" class="text-xl font-bold">Todo App</a>
                <div class="flex space-x-4">
                    <a href="{{ route('todos.index') }}" class="hover:underline">Todos</a>
                    <a href="{{ route('todos.create') }}" class="hover:underline">Add Todo</a>
                </div>
            </div>
        </div>
    </nav>
    
    <main class="py-8">
        @yield('content')
    </main>
    
    <footer class="bg-gray-800 text-white mt-12">
        <div class="container mx-auto px-4 py-6 text-center">
            <p>© {{ date('Y') }} Simple Todo App. All rights reserved.</p>
            <p class="mt-2 text-sm">Made with ❤️ by <a href="https://laracopilot.com/" target="_blank" class="hover:underline">LaraCopilot</a></p>
        </div>
    </footer>
</body>
</html>
