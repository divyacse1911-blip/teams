@extends('layouts.app')

@section('title', 'Edit Action Item')

@section('content')
<div class="py-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Action Item</h1>

    <div class="bg-white shadow rounded-lg p-6">
        <form id="actionItemForm" action="{{ route('action-items.update', $actionItem) }}" method="POST">
            @csrf
            @method('PUT')

            @auth
                @if(auth()->user()->isManager())
                    <div class="mb-4">
                        <label for="meeting_id" class="block text-sm font-medium text-gray-700">Meeting</label>
                        <select name="meeting_id" id="meeting_id" 
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                            @foreach($meetings as $meeting)
                                <option value="{{ $meeting->id }}" {{ (old('meeting_id', $actionItem->meeting_id) == $meeting->id) ? 'selected' : '' }}>
                                    {{ ucfirst($meeting->meeting_type) }} - {{ $meeting->meeting_date->format('M d, Y') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                        <textarea name="description" id="description" rows="3" required
                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $actionItem->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="owner_id" class="block text-sm font-medium text-gray-700">Owner</label>
                            <select name="owner_id" id="owner_id" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('owner_id', $actionItem->owner_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label for="related_user_id" class="block text-sm font-medium text-gray-700">Related User (Optional)</label>
                            <select name="related_user_id" id="related_user_id" 
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">None</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('related_user_id', $actionItem->related_user_id) == $user->id ? 'selected' : '' }}>
                                        {{ $user->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label for="due_date" class="block text-sm font-medium text-gray-700">Due Date</label>
                            <input type="date" name="due_date" id="due_date" value="{{ old('due_date', $actionItem->due_date->format('Y-m-d')) }}" 
                                   class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                        </div>
                    </div>
                @endif
            @endauth

            <div class="mb-4">
                <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
                <select name="status" id="status" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="pending" {{ old('status', $actionItem->status) == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="in_progress" {{ old('status', $actionItem->status) == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="blocked" {{ old('status', $actionItem->status) == 'blocked' ? 'selected' : '' }}>Blocked</option>
                    <option value="resolved" {{ old('status', $actionItem->status) == 'resolved' ? 'selected' : '' }}>Resolved</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="resolution_notes" class="block text-sm font-medium text-gray-700">Resolution Notes</label>
                <textarea name="resolution_notes" id="resolution_notes" rows="4"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('resolution_notes', $actionItem->resolution_notes) }}</textarea>
            </div>

            <div class="flex items-center justify-end space-x-4">
                <a href="{{ route('action-items.show', $actionItem) }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Update Action Item
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

