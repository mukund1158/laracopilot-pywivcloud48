@extends('layouts.app')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white">
    <div class="container mx-auto px-4 py-24 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-6">Organize Your Life with Simple Todo</h1>
        <p class="text-xl mb-8 max-w-3xl mx-auto">A powerful yet simple task management application that helps you stay organized, focused, and productive. Track your todos, set priorities, and accomplish more every day.</p>
        <div class="flex justify-center space-x-4 mb-12">
            <a href="{{ route('todos.index') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">View My Todos</a>
            <a href="{{ route('todos.create') }}" class="bg-green-500 text-white px-8 py-3 rounded-lg font-semibold hover:bg-green-600 transition">Add New Todo</a>
        </div>
        <div class="max-w-4xl mx-auto">
            <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1470&q=80" alt="Todo application interface" class="rounded-lg shadow-2xl mx-auto">
        </div>
    </div>
</div>

<div class="py-16 bg-gray-50">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800">Why Choose Simple Todo?</h2>
            <p class="text-gray-600 mt-2">Discover the features that make task management effortless</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-blue-600 mb-4">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Simple & Intuitive</h3>
                <p class="text-gray-600">Clean interface that makes task management effortless. No complicated setup or learning curve.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-blue-600 mb-4">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M4 4a2 2 0 00-2 2v4a2 2 0 002 2V6h10a2 2 0 00-2-2H4zm2 6a2 2 0 012-2h8a2 2 0 012 2v4a2 2 0 01-2 2H8a2 2 0 01-2-2v-4zm6 4a2 2 0 100-4 2 2 0 000 4z"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Organize Everything</h3>
                <p class="text-gray-600">Create, edit, and manage all your tasks in one place. Add descriptions and track completion status.</p>
            </div>
            <div class="bg-white p-6 rounded-lg shadow hover:shadow-lg transition">
                <div class="text-blue-600 mb-4">
                    <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"></path>
                    </svg>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Get Things Done</h3>
                <p class="text-gray-600">Mark tasks as complete and watch your productivity soar. Focus on what matters most.</p>
            </div>
        </div>
    </div>
</div>

<div class="py-16">
    <div class="container mx-auto px-4">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-800">How It Works</h2>
            <p class="text-gray-600 mt-2">Start managing your tasks in just a few simple steps</p>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
            <div class="text-center">
                <div class="bg-blue-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl font-bold text-blue-600">1</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Create Your Todo</h3>
                <p class="text-gray-600">Add a new task with a title and optional description. Set your priorities clearly.</p>
            </div>
            <div class="text-center">
                <div class="bg-blue-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl font-bold text-blue-600">2</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Manage Your Tasks</h3>
                <p class="text-gray-600">Edit, update, or delete tasks as needed. Keep your todo list current and relevant.</p>
            </div>
            <div class="text-center">
                <div class="bg-blue-100 w-24 h-24 rounded-full flex items-center justify-center mx-auto mb-4">
                    <span class="text-3xl font-bold text-blue-600">3</span>
                </div>
                <h3 class="text-xl font-semibold text-gray-800 mb-2">Complete & Succeed</h3>
                <p class="text-gray-600">Mark tasks as complete and celebrate your accomplishments. Watch your productivity grow.</p>
            </div>
        </div>
    </div>
</div>

<div class="bg-gray-800 text-white py-16">
    <div class="container mx-auto px-4 text-center">
        <h2 class="text-3xl font-bold mb-4">Ready to Get Organized?</h2>
        <p class="text-xl text-gray-300 mb-8">Start managing your tasks and boost your productivity today.</p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('todos.index') }}" class="bg-white text-gray-800 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition">View My Todos</a>
            <a href="{{ route('todos.create') }}" class="bg-blue-600 text-white px-8 py-3 rounded-lg font-semibold hover:bg-blue-700 transition">Add New Todo</a>
        </div>
    </div>
</div>
@endsection