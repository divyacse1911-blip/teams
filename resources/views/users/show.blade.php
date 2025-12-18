@extends('layouts.app')

@section('title', 'User Details')

@section('content')
<div class="py-6">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ $user->name }}</h1>
        @auth
            @if(auth()->user()->isManager())
                <a href="{{ route('users.edit', $user) }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Edit
                </a>
            @endif
        @endauth
    </div>

    <div class="bg-white shadow rounded-lg p-6 mb-6">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <h3 class="text-sm font-medium text-gray-500">Email</h3>
                <p class="text-gray-900">{{ $user->email }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Role</h3>
                <p class="text-gray-900">{{ $user->role }}</p>
            </div>
            <div>
                <h3 class="text-sm font-medium text-gray-500">Status</h3>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium 
                    {{ $user->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ ucfirst($user->status) }}
                </span>
            </div>
            @if($user->skills)
                <div>
                    <h3 class="text-sm font-medium text-gray-500">Skills</h3>
                    <p class="text-gray-900">{{ $user->skills }}</p>
                </div>
            @endif
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Action Items</h2>
                @if($actionItems->count() > 0)
                    <div class="space-y-4">
                        @foreach($actionItems->take(10) as $item)
                            <div class="border-l-4 border-blue-500 bg-blue-50 p-4">
                                <a href="{{ route('action-items.show', $item) }}" class="text-sm font-medium text-gray-900 hover:text-blue-700">
                                    {{ $item->description }}
                                </a>
                                <p class="text-sm text-gray-500 mt-1">
                                    Status: {{ ucfirst(str_replace('_', ' ', $item->status)) }} | Due: {{ $item->due_date->format('M d, Y') }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">No action items</p>
                @endif
            </div>
        </div>

        <div class="bg-white shadow rounded-lg">
            <div class="px-4 py-5 sm:p-6">
                <h2 class="text-lg font-medium text-gray-900 mb-4">Reviews</h2>
                @if($reviews->count() > 0)
                    <div class="space-y-4">
                        @foreach($reviews->take(10) as $review)
                            <div class="border-l-4 border-green-500 bg-green-50 p-4">
                                <p class="text-sm font-medium text-gray-900">
                                    {{ $review->meeting->meeting_date->format('M d, Y') }} - {{ ucfirst($review->meeting->meeting_type) }}
                                </p>
                                @if($review->member_status)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800 mt-2">
                                        {{ ucfirst(str_replace('_', ' ', $review->member_status)) }}
                                    </span>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-500">No reviews</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

