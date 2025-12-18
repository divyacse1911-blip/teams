@extends('layouts.app')

@section('title', 'Meeting Details')

@section('content')
<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <div>
            <h1 class="text-3xl font-bold text-gray-900">
                {{ ucfirst($meeting->meeting_type) }} Meeting
            </h1>
            <p class="text-sm text-gray-600 mt-1">
                {{ $meeting->meeting_date->format('F d, Y') }} • Created by {{ $meeting->creator->name }}
            </p>
        </div>
        @auth
            @if(auth()->user()->isManager())
                <a href="{{ route('member-reviews.create', ['meeting_id' => $meeting->id]) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Add Review
                </a>
                <a href="{{ route('action-items.create', ['meeting_id' => $meeting->id]) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded ml-2">
                    Add Action Item
                </a>
            @endif
        @endauth
    </div>

    @if($meeting->notes)
        <div class="bg-white shadow rounded-lg p-6 mb-6">
            <h2 class="text-lg font-medium text-gray-900 mb-2">Notes</h2>
            <p class="text-gray-700 whitespace-pre-wrap">{{ $meeting->notes }}</p>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Member Reviews</h2>
                @if($meeting->memberReviews->count() > 0)
                    <div class="space-y-4">
                        @foreach($meeting->memberReviews as $review)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <h3 class="font-medium text-gray-900">{{ $review->user->name }}</h3>
                                @if($review->current_focus)
                                    <p class="text-sm text-gray-600 mt-1"><strong>Current Focus:</strong> {{ $review->current_focus }}</p>
                                @endif
                                @if($review->learning_plan)
                                    <p class="text-sm text-gray-600 mt-1"><strong>Learning Plan:</strong> {{ $review->learning_plan }}</p>
                                @endif
                                @if($review->member_status)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-2">
                                        {{ ucfirst(str_replace('_', ' ', $review->member_status)) }}
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">No reviews yet</p>
                @endif
            </div>
        </div>

        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Action Items</h2>
                @if($meeting->actionItems->count() > 0)
                    <div class="space-y-4">
                        @foreach($meeting->actionItems as $item)
                            <div class="border-l-4 {{ $item->isOverdue() ? 'border-red-500 bg-red-50' : 'border-blue-500 bg-blue-50' }} p-4">
                                <div class="flex items-center justify-between">
                                    <div class="flex-1">
                                        <a href="{{ route('action-items.show', $item) }}" class="text-sm font-medium text-gray-900 hover:text-blue-700">
                                            {{ $item->description }}
                                        </a>
                                        <p class="text-sm text-gray-500 mt-1">
                                            Owner: {{ $item->owner->name }} | Due: {{ $item->due_date->format('M d, Y') }}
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
                    <p class="text-sm text-gray-500">No action items yet</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection







