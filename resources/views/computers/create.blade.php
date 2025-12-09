@extends('layouts.master')

@section('content')
<div class="max-w-lg mx-auto mt-20 p-6 bg-white rounded-xl shadow-md space-y-6">
    <h1 class="text-2xl font-bold text-center text-gray-800">Create Computer</h1>

    <form action="{{ route('computers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="space-y-4">
            <!-- Name -->
            <div>
                <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                <input
                    type="text"
                    id="computer_name"
                    name="computer_name"
                    placeholder="Enter computer name"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    required
                >
            </div>

            <!-- Origin -->
            <div>
                <label for="origin" class="block text-sm font-medium text-gray-700 mb-1">Origin</label>
                <input
                    type="text"
                    id="origin"
                    name="computer_origin"
                    placeholder="e.g. USA, Japan, etc."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    required
                >
            </div>

            <!-- Price -->
            <div>
                <label for="price" class="block text-sm font-medium text-gray-700 mb-1">Price ($)</label>
                <input
                    type="number"
                    id="price"
                    name="computer_price"
                    placeholder="0.00"
                    min="0"
                    step="0.01"
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition"
                    required
                >
            </div>
            <input type="file" name="computer_image">
            @error('computer_image')
                {{$message}}
            @enderror
            <!-- Submit Button -->
            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-lg shadow-sm transition duration-200"
                >
                    Create Computer
                </button>
            </div>
        </div>
    </form>
</div>
@endsection