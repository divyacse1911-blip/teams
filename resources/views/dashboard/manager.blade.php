@extends('layouts.app')

@section('title', 'Manager Dashboard')

@section('content')
<div class="py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Manager Dashboard</h1>
        <p class="mt-2 text-sm text-gray-600">Overview of team performance, action items, and meetings</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Open Action Items</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $openActionItems->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-red-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Overdue Items</dt>
                            <dd class="text-lg font-medium text-red-600">{{ $overdueItems->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <svg class="h-6 w-6 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Recent Meetings</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $recentMeetings->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Overdue Action Items</h3>
                @if($overdueItems->count() > 0)
                    <div class="space-y-4">
                        @foreach($overdueItems->take(5) as $item)
                            <div class="border-l-4 border-red-500 bg-red-50 p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">{{ $item->description }}</p>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Owner: {{ $item->owner->name }} | Due: {{ $item->due_date->format('M d, Y') }}
                                        </p>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        {{ ucfirst($item->status) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">No overdue items</p>
                @endif
            </div>
        </div>

        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Recent Meetings</h3>
                @if($recentMeetings->count() > 0)
                    <div class="space-y-4">
                        @foreach($recentMeetings as $meeting)
                            <div class="border-l-4 border-blue-500 bg-blue-50 p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <a href="{{ route('meetings.show', $meeting) }}" class="text-sm font-medium text-blue-900 hover:text-blue-700">
                                            {{ ucfirst($meeting->meeting_type) }} Meeting
                                        </a>
                                        <p class="text-sm text-gray-500 mt-1">
                                            {{ $meeting->meeting_date->format('M d, Y') }} by {{ $meeting->creator->name }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">No recent meetings</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection







