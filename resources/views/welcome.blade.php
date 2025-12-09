@extends('layouts.master')

@section('content')
<div class="min-h-screen flex items-center justify-center bg-gradient-to-b from-blue-50 to-white py-20">
    <div class="max-w-5xl w-full px-6">
      <!-- Hero card -->
      <div class="bg-white rounded-2xl shadow-lg overflow-hidden grid grid-cols-1 lg:grid-cols-2">
        <!-- left: text -->
        <div class="p-8 lg:p-12">
          <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-800 mb-4">
            Welcome — This is My First Laravel Application
          </h1>
  
          <p class="text-gray-600 mb-6 leading-relaxed">
            A small application to practice Laravel, Blade, and Tailwind.  
            You can add computers, view the list, and later expand the features with search, filters, or image uploads.
          </p>
        </div>
      </div>
    </div>
</div>
@endsection
