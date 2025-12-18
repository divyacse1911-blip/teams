@extends('layouts.app')

@section('title', 'Create Member Review')

@section('content')
<div class="py-6">
    <h1 class="text-3xl font-bold text-gray-900 mb-6">Create Member Review</h1>

    <div class="bg-white shadow rounded-lg p-6">
        <form id="memberReviewForm" action="{{ route('member-reviews.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="meeting_id" class="block text-sm font-medium text-gray-700">Meeting</label>
                <select name="meeting_id" id="meeting_id" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    @if($meeting)
                        <option value="{{ $meeting->id }}" selected>
                            {{ ucfirst($meeting->meeting_type) }} - {{ $meeting->meeting_date->format('M d, Y') }}
                        </option>
                    @else
                        <option value="">Select a meeting</option>
                    @endif
                </select>
            </div>

            <div class="mb-4">
                <label for="user_id" class="block text-sm font-medium text-gray-700">Team Member</label>
                <select name="user_id" id="user_id" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" required>
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                            {{ $user->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="current_focus" class="block text-sm font-medium text-gray-700">Current Focus</label>
                <textarea name="current_focus" id="current_focus" rows="3"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('current_focus') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="client_issues" class="block text-sm font-medium text-gray-700">Client Issues</label>
                    <textarea name="client_issues" id="client_issues" rows="3"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('client_issues') }}</textarea>
                </div>

                <div>
                    <label for="team_issues" class="block text-sm font-medium text-gray-700">Team Issues</label>
                    <textarea name="team_issues" id="team_issues" rows="3"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('team_issues') }}</textarea>
                </div>
            </div>

            <div class="mb-4">
                <label for="assigned_focus" class="block text-sm font-medium text-gray-700">Assigned Focus / Role</label>
                <textarea name="assigned_focus" id="assigned_focus" rows="2"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('assigned_focus') }}</textarea>
            </div>

            <div class="grid grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="learning_plan" class="block text-sm font-medium text-gray-700">Learning Plan</label>
                    <textarea name="learning_plan" id="learning_plan" rows="3"
                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('learning_plan') }}</textarea>
                </div>

                <div>
                    <label for="learning_deadline" class="block text-sm font-medium text-gray-700">Learning Deadline</label>
                    <input type="date" name="learning_deadline" id="learning_deadline" value="{{ old('learning_deadline') }}"
                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
            </div>

            <div class="mb-4">
                <label for="member_status" class="block text-sm font-medium text-gray-700">Member Status</label>
                <select name="member_status" id="member_status" 
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Select status</option>
                    <option value="meeting_expectations" {{ old('member_status') == 'meeting_expectations' ? 'selected' : '' }}>Meeting Expectations</option>
                    <option value="exceeding" {{ old('member_status') == 'exceeding' ? 'selected' : '' }}>Exceeding</option>
                    <option value="needs_improvement" {{ old('member_status') == 'needs_improvement' ? 'selected' : '' }}>Needs Improvement</option>
                    <option value="at_risk" {{ old('member_status') == 'at_risk' ? 'selected' : '' }}>At Risk</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="tool_suggestions" class="block text-sm font-medium text-gray-700">Tool Suggestions</label>
                <textarea name="tool_suggestions" id="tool_suggestions" rows="2"
                          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('tool_suggestions') }}</textarea>
            </div>

            <div class="flex items-center justify-end space-x-4">
                <a href="{{ $meeting ? route('meetings.show', $meeting) : route('member-reviews.index') }}" class="text-gray-600 hover:text-gray-900">Cancel</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Create Review
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

