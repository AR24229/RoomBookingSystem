<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('My Bookings') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                @if($bookings->isEmpty())
                    <div class="text-center py-10">
                        <p class="text-gray-500 text-lg">You have no bookings yet.</p>
                        <a href="{{ route('dashboard') }}" class="inline-block mt-4 text-indigo-600 hover:underline">
                            &larr; Go back to Dashboard to book a room
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full bg-white border border-gray-200">
                            <thead>
                                <tr class="bg-gray-100 text-gray-600 uppercase text-sm leading-normal">
                                    <th class="py-3 px-6 text-left">Room</th>
                                    <th class="py-3 px-6 text-left">From</th>
                                    <th class="py-3 px-6 text-left">To</th>
                                    <th class="py-3 px-6 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="text-gray-600 text-sm font-light">
                                @foreach($bookings as $booking)
                                    <tr class="border-b border-gray-200 hover:bg-gray-100">
                                        <td class="py-3 px-6 text-left font-bold">{{ $booking->room->name }}</td>
                                        <td class="py-3 px-6 text-left">{{ \Carbon\Carbon::parse($booking->start_time)->format('Y-m-d H:i') }}</td>
                                        <td class="py-3 px-6 text-left">{{ \Carbon\Carbon::parse($booking->end_time)->format('Y-m-d H:i') }}</td>
                                        <td class="py-3 px-6 text-center flex justify-center space-x-2">
                                            
                                            <a href="{{ route('bookings.edit', $booking) }}" class="bg-yellow-500 text-white py-1 px-3 rounded text-xs hover:bg-yellow-600">
                                                Edit
                                            </a>

                                            <form action="{{ route('bookings.destroy', $booking) }}" method="POST" onsubmit="return confirm('Are you sure you want to cancel this booking?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="bg-red-500 text-white py-1 px-3 rounded text-xs hover:bg-red-600">
                                                    Cancel
                                                </button>
                                            </form>

                                        </td>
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