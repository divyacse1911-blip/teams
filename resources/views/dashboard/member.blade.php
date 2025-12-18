@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')
<div class="py-6">
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-900">My Dashboard</h1>
        <p class="mt-2 text-sm text-gray-600">Your action items, learning tasks, and deadlines</p>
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
                            <dt class="text-sm font-medium text-gray-500 truncate">My Action Items</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $myActionItems->count() }}</dd>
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
                            <dt class="text-sm font-medium text-gray-500 truncate">Overdue</dt>
                            <dd class="text-lg font-medium text-red-600">{{ $myOverdueItems->count() }}</dd>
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Recent Reviews</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $myReviews->count() }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">My Action Items</h3>
                    <a href="{{ route('action-items.index') }}" class="text-sm text-blue-600 hover:text-blue-800">View all</a>
                </div>
                @if($myActionItems->count() > 0)
                    <div class="space-y-4">
                        @foreach($myActionItems->take(5) as $item)
                            <div class="border-l-4 {{ $item->isOverdue() ? 'border-red-500 bg-red-50' : 'border-blue-500 bg-blue-50' }} p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <a href="{{ route('action-items.show', $item) }}" class="text-sm font-medium text-gray-900 hover:text-blue-700">
                                            {{ $item->description }}
                                        </a>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Due: {{ $item->due_date->format('M d, Y') }}
                                            @if($item->meeting)
                                                | Meeting: {{ $item->meeting->meeting_date->format('M d') }}
                                            @endif
                                        </p>
                                    </div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 ml-2">
                                        {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">No action items assigned</p>
                @endif
            </div>
        </div>

        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Recent Reviews</h3>
                @if($myReviews->count() > 0)
                    <div class="space-y-4">
                        @foreach($myReviews as $review)
                            <div class="border-l-4 border-green-500 bg-green-50 p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <p class="text-sm font-medium text-gray-900">
                                            {{ $review->meeting->meeting_date->format('M d, Y') }} - {{ ucfirst($review->meeting->meeting_type) }} Meeting
                                        </p>
                                        @if($review->member_status)
                                            <p class="text-sm text-gray-500 mt-1">
                                                Status: {{ ucfirst(str_replace('_', ' ', $review->member_status)) }}
                                            </p>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">No recent reviews</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection







