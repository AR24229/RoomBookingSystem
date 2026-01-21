<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Book Room: {{ $room->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4">
                        <strong class="font-bold">Error!</strong>
                        <span class="block sm:inline">{{ $errors->first() }}</span>
                    </div>
                @endif

                <form action="{{ route('bookings.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="room_id" value="{{ $room->id }}">
                    
                    <div class="mb-4">
                        <label class="block text-gray-700">Start Time</label>
                        <input type="datetime-local" name="start_time" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-700">End Time</label>
                        <input type="datetime-local" name="end_time" class="w-full border-gray-300 rounded shadow-sm" required>
                    </div>

                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 transition">
                        Confirm Booking
                    </button>
                </form>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h3 class="text-lg font-bold mb-4">Existing Reservations for this Room</h3>
                
                @if($existingBookings->isEmpty())
                    <p class="text-gray-500">This room is free for upcoming dates.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100 text-gray-600 text-sm">
                                    <th class="py-2 px-4 text-left">Reserved By</th>
                                    <th class="py-2 px-4 text-left">From</th>
                                    <th class="py-2 px-4 text-left">To</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($existingBookings as $booking)
                                    <tr class="border-b border-gray-200">
                                        <td class="py-2 px-4">{{ $booking->user->name }}</td>
                                        <td class="py-2 px-4 text-red-600">{{ \Carbon\Carbon::parse($booking->start_time)->format('Y-m-d H:i') }}</td>
                                        <td class="py-2 px-4 text-red-600">{{ \Carbon\Carbon::parse($booking->end_time)->format('Y-m-d H:i') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>