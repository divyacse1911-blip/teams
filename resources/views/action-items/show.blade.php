@extends('layouts.app')

@section('title', 'Action Item Details')

@section('content')
<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Action Item</h1>
        @auth
            @if(auth()->user()->isManager() || auth()->user()->id == $actionItem->owner_id)
                <a href="{{ route('action-items.edit', $actionItem) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
            @endif
        @endauth
    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <div class="mb-4">
            <h2 class="text-lg font-medium text-gray-900 mb-2">Description</h2>
            <p class="text-gray-700">{{ $actionItem->description }}</p>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <h3 class="text-sm font-medium text-gray-500">Owner</h3>
                <p class="text-gray-900">{{ $actionItem->owner->name }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Status</h3>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                    @if($actionItem->status == 'resolved') bg-green-100 text-green-800
                    @elseif($actionItem->status == 'blocked') bg-red-100 text-red-800
                    @else bg-blue-100 text-blue-800
                    @endif">
                    {{ ucfirst(str_replace('_', ' ', $actionItem->status)) }}
                </span>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Due Date</h3>
                <p class="text-gray-900 {{ $actionItem->isOverdue() && $actionItem->status != 'resolved' ? 'text-red-600 font-bold' : '' }}">
                    {{ $actionItem->due_date->format('M d, Y') }}
                    @if($actionItem->isOverdue() && $actionItem->status != 'resolved')
                        (Overdue)
                    @endif
                </p>
            </div>
            @if($actionItem->relatedUser)
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Related User</h3>
                    <p class="text-gray-900">{{ $actionItem->relatedUser->name }}</p>
                </div>
            @endif
        </div>

        @if($actionItem->resolution_notes)
            <div class="mb-4">
                <h3 class="text-sm font-medium text-gray-500 mb-2">Resolution Notes</h3>
                <p class="text-gray-700 whitespace-pre-wrap">{{ $actionItem->resolution_notes }}</p>
            </div>
        @endif

        @if($actionItem->resolved_at)
            <div>
                <h3 class="text-sm font-medium text-gray-500">Resolved At</h3>
                <p class="text-gray-900">{{ $actionItem->resolved_at->format('M d, Y H:i') }}</p>
            </div>
        @endif
    </div>

    @if($actionItem->meeting)
        <div class="bg-white shadow rounded-lg p-6">
            <h2 class="text-lg font-medium text-gray-900 mb-2">Related Meeting</h2>
            <a href="{{ route('meetings.show', $actionItem->meeting) }}" class="text-blue-600 hover:text-blue-800">
                {{ ucfirst($actionItem->meeting->meeting_type) }} Meeting - {{ $actionItem->meeting->meeting_date->format('M d, Y') }}
            </a>
        </div>
    @endif
</div>
@endsection







