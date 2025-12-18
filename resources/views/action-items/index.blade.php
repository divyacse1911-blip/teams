@extends('layouts.app')

@section('title', 'Action Items')

@section('content')
<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">Action Items</h1>
        @auth
            @if(auth()->user()->isManager())
                <a href="{{ route('action-items.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Create Action Item
                </a>
            @endif
        @endauth
    </div>

    <div class="mb-4">
        <form method="GET" action="{{ route('action-items.index') }}" class="flex items-center space-x-4">
            <select name="status" onchange="this.form.submit()" class="rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="all" {{ request('status') == 'all' ? 'selected' : '' }}>All Status</option>
                <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                <option value="resolved" {{ request('status') == 'resolved' ? 'selected' : '' }}>Resolved</option>
                <option value="blocked" {{ request('status') == 'blocked' ? 'selected' : '' }}>Blocked</option>
            </select>
        </form>
    </div>

    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul class="divide-y divide-gray-200">
            @forelse($actionItems as $item)
                <li>
                    <a href="{{ route('action-items.show', $item) }}" class="block hover:bg-gray-50">
                        <div class="px-4 py-4 sm:px-6">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center flex-1">
                                    <p class="text-sm font-medium text-gray-900">
                                        {{ $item->description }}
                                    </p>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                                        @if($item->status == 'resolved') bg-green-100 text-green-800
                                        @elseif($item->status == 'blocked') bg-red-100 text-red-800
                                        @elseif($item->isOverdue()) bg-red-100 text-red-800
                                        @else bg-blue-100 text-blue-800
                                        @endif">
                                        {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                                        @if($item->isOverdue() && $item->status != 'resolved') - Overdue
                                        @endif
                                    </span>
                                </div>
                            </div>
                            <div class="mt-2 flex items-center text-sm text-gray-500">
                                <span>Owner: {{ $item->owner->name }}</span>
                                <span class="mx-2">•</span>
                                <span>Due: {{ $item->due_date->format('M d, Y') }}</span>
                                @if($item->meeting)
                                    <span class="mx-2">•</span>
                                    <span>Meeting: {{ $item->meeting->meeting_date->format('M d') }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                </li>
            @empty
                <li class="px-4 py-4 text-center text-gray-500">No action items found</li>
            @endforelse
        </ul>
    </div>

    <div class="mt-4">
        {{ $actionItems->links() }}
    </div>
</div>
@endsection







