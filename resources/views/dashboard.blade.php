<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Available Rooms') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($rooms as $room)
                            <div class="flex flex-col justify-between border border-gray-300 rounded-lg p-6 bg-gray-50 hover:shadow-lg transition-shadow duration-300">
                                <div>
                                    <h3 class="text-xl font-bold text-gray-900">{{ $room->name }}</h3>
                                    <p class="text-sm text-gray-600 mt-2 font-semibold">
                                        Capacity: {{ $room->capacity }} people
                                    </p>
                                    <p class="mt-3 text-gray-700 text-sm leading-relaxed">
                                        {{ $room->description }}
                                    </p>
                                </div>
                                
                                <div class="mt-6 pt-4 border-t border-gray-200">
                                    <a href="{{ route('bookings.create', $room) }}" 
                                       class="block w-full text-center bg-gray-800 hover:bg-gray-700 text-white font-bold py-3 px-4 rounded transition ease-in-out duration-150">
                                        Book This Room
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>