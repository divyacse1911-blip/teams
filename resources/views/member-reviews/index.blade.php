@extends('layouts.app')

@section('title', 'Member Reviews')

@section('content')
<div class="py-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Member Reviews</h1>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($reviews as $review)
                <li>
                    <a href="{{ route('member-reviews.show', $review) }}" class="block hover:bg-gray-50">
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center">
                                    <p class="text-sm font-medium text-blue-600 truncate">
                                        {{ $review->user->name }}
                                    </p>
                                    <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                        {{ $review->meeting->meeting_date->format('M d, Y') }}
                                    </span>
                                    @if($review->member_status)
                                        <span class="ml-2 inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ ucfirst(str_replace('_', ' ', $review->member_status)) }}
                                        </span>
                                    @endif
                                </div>
                                <div class="ml-2 flex-shrink-0 flex">
                                    <p class="text-sm text-gray-500">
                                        {{ ucfirst($review->meeting->meeting_type) }} Meeting
                                    </p>
                                </div>
                            </div>
                            @if($review->current_focus)
                                <div class="mt-2">
                                    <p class="text-sm text-gray-600 truncate">{{ $review->current_focus }}</p>
                                </div>
                            @endif
                        </div>
                    </a>
                </li>
            @empty
                <li class="px-4 py-4 text-center text-gray-500">No reviews found</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $reviews->links() }}
    </div>
</div>
@endsection







