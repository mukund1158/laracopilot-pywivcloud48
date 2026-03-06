@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold">My Todos</h1>
        <a href="{{ route('todos.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Add Todo</a>
    </div>
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">{{ session('success') }}</div>
    @endif
    <div class="bg-white rounded-lg shadow overflow-hidden">
        <table class="min-w-full">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left">Title</th>
                    <th class="px-6 py-3 text-left">Description</th>
                    <th class="px-6 py-3 text-left">Status</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($todos as $todo)
                <tr class="border-t">
                    <td class="px-6 py-4">{{ $todo->title }}</td>
                    <td class="px-6 py-4">{{ $todo->description }}</td>
                    <td class="px-6 py-4">
                        <span class="px-2 py-1 rounded text-sm {{ $todo->completed ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                            {{ $todo->completed ? 'Completed' : 'Pending' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('todos.edit', $todo->id) }}" class="text-blue-600 hover:underline mr-3">Edit</a>
                        <form action="{{ route('todos.destroy', $todo->id) }}" method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline" onclick="return confirm('Delete this todo?')">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection