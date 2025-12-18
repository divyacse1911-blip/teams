@extends('layouts.app')

@section('title', 'Member Review Details')

@section('content')
<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Member Review</h1>
        @auth
            @if(auth()->user()->isManager())
                <a href="{{ route('member-reviews.edit', $review) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
            @endif
        @endauth
    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <div class="mb-4">
            <h2 class="text-lg font-medium text-gray-900 mb-2">Team Member</h2>
            <p class="text-gray-700">{{ $review->user->name }}</p>
        </div>

        <div class="mb-4">
            <h2 class="text-lg font-medium text-gray-900 mb-2">Meeting</h2>
            <a href="{{ route('meetings.show', $review->meeting) }}" class="text-blue-600 hover:text-blue-800">
                {{ ucfirst($review->meeting->meeting_type) }} Meeting - {{ $review->meeting->meeting_date->format('M d, Y') }}
            </a>
        </div>

        @if($review->current_focus)
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500 mb-2">Current Focus</h3>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $review->current_focus }}</p>
            </div>
        @endif

        @if($review->assigned_focus)
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500 mb-2">Assigned Focus / Role</h3>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $review->assigned_focus }}</p>
            </div>
        @endif

        <div class="grid grid-cols-2 gap-4 mb-4">
            @if($review->client_issues)
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Client Issues</h3>
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $review->client_issues }}</p>
                </div>
            @endif

            @if($review->team_issues)
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Team Issues</h3>
                    <p class="text-gray-700 whitespace-pre-wrap">{{ $review->team_issues }}</p>
                </div>
            @endif
        </div>

        @if($review->learning_plan)
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500 mb-2">Learning Plan</h3>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $review->learning_plan }}</p>
            </div>
        @endif

        <div class="grid grid-cols-2 gap-4 mb-4">
            @if($review->learning_deadline)
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Learning Deadline</h3>
                    <p class="text-gray-700">{{ $review->learning_deadline->format('M d, Y') }}</p>
                </div>
            @endif

            @if($review->member_status)
                <div>
                    <h3 class="text-sm font-medium text-gray-500 mb-2">Member Status</h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                        {{ ucfirst(str_replace('_', ' ', $review->member_status)) }}
                    </span>
                </div>
            @endif
        </div>

        @if($review->tool_suggestions)
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500 mb-2">Tool Suggestions</h3>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $review->tool_suggestions }}</p>
            </div>
        @endif
    </div>
</div>
@endsection







