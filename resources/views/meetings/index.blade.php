@extends('layouts.app')

@section('title', 'Meetings')

@section('content')
<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Meetings</h1>
        @auth
            @if(auth()->user()->isManager())
                <a href="{{ route('meetings.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Create Meeting
                </a>
            @endif
        @endauth
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($meetings as $meeting)
                <li>
                    <a href="{{ route('meetings.show', $meeting) }}" class="block hover:bg-gray-50">
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <p class="text-sm font-medium text-blue-600 truncate">
                                        {{ ucfirst($meeting->meeting_type) }} Meeting
                                    </p>
                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $meeting->meeting_date->format('M d, Y') }}
                                    </span>
                                </div>
                                <div class="ml-2 flex-shrink-0 flex">
                                    <p class="text-sm text-gray-500">
                                        Created by {{ $meeting->creator->name }}
                                    </p>
                                </div>
                            </div>
                            @if($meeting->notes)
                                <div class="mt-2">
                                    <p class="text-sm text-gray-600 truncate">{{ $meeting->notes }}</p>
                                </div>
                            @endif
                            <div class="mt-2 flex items-center text-sm text-gray-500">
                                <span>{{ $meeting->memberReviews->count() }} reviews</span>
                                <span class="mx-2">•</span>
                                <span>{{ $meeting->actionItems->count() }} action items</span>
                            </div>
                        </div>
                    </a>
                </li>
            @empty
                <li class="px-4 py-4 text-center text-gray-500">No meetings found</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $meetings->links() }}
    </div>
</div>
@endsection







