@extends('layouts.app')

@section('title', 'Edit Meeting')

@section('content')
<div class="py-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Edit Meeting</h1>

    <div class="bg-white shadow rounded-lg p-6">
        <form id="meetingForm" action="{{ route('meetings.update', $meeting) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="meeting_date" class="block text-sm font-medium text-gray-700">Meeting Date</label>
                <input type="date" name="meeting_date" id="meeting_date" value="{{ old('meeting_date', $meeting->meeting_date->format('Y-m-d')) }}" 
                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
            </div>

            <div class="mb-4">
                <label for="meeting_type" class="block text-sm font-medium text-gray-700">Meeting Type</label>
                <select name="meeting_type" id="meeting_type" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    <option value="weekly" {{ old('meeting_type', $meeting->meeting_type) == 'weekly' ? 'selected' : '' }}>Weekly</option>
                    <option value="review" {{ old('meeting_type', $meeting->meeting_type) == 'review' ? 'selected' : '' }}>Review</option>
                    <option value="client" {{ old('meeting_type', $meeting->meeting_type) == 'client' ? 'selected' : '' }}>Client</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="notes" class="block text-sm font-medium text-gray-700">Notes</label>
                <textarea name="notes" id="notes" rows="4" 
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('notes', $meeting->notes) }}</textarea>
            </div>

            <div class="flex items-center justify-end space-x-4">
                <a href="{{ route('meetings.show', $meeting) }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Update Meeting
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

