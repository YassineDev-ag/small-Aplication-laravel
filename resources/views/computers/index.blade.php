@extends('layouts.master')

@section('content')
<div class="p-6 ">

    <div class="bg-white">
        <div class="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24">
            
            <h2 class="text-2xl font-bold tracking-tight text-gray-900">
                Les clients ont également acheté
            </h2>

            <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-2 lg:grid-cols-4 xl:gap-x-8">

                @foreach($computers as $computer)
                <div class="group relative bg-white p-2 rounded-md shadow">

                    <img src="{{ asset('storage/' . $computer->image) }}" alt=""
                         class="aspect-square w-full rounded-md bg-gray-200 object-cover group-hover:opacity-75 lg:h-80">

                    <div class="mt-4 flex justify-between">

                        <div>
                            <h3 class="text-sm text-gray-700">
                                <a href="#">
                                    <span aria-hidden="true" class="absolute inset-0"></span>
                                    {{ $computer->name }}
                                </a>
                            </h3>
                            <p class="mt-1 text-sm text-gray-500">{{ $computer->origin }}</p>
                        </div>

                        <p class="text-sm font-medium text-gray-900">
                            {{ $computer->price }}$
                        </p>

                    </div>
                </div>
                @endforeach

            </div> 

        </div>
    </div>
</div>
@endsection
