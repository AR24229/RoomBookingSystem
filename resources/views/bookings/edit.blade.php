<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Edit Booking: {{ $booking->room->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form action="{{ route('bookings.update', $booking) }}" method="POST">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Start Time</label>
                        <input type="datetime-local" name="start_time" 
                               value="{{ \Carbon\Carbon::parse($booking->start_time)->format('Y-m-d\TH:i') }}" 
                               class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">End Time</label>
                        <input type="datetime-local" name="end_time" 
                               value="{{ \Carbon\Carbon::parse($booking->end_time)->format('Y-m-d\TH:i') }}" 
                               class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="flex space-x-4">
                        <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                            Update Booking
                        </button>
                        
                        <a href="{{ route('bookings.mine') }}" class="bg-gray-300 text-gray-700 px-4 py-2 rounded hover:bg-gray-400">
                            Back
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>