<?php

namespace App\Http\Controllers;

use App\Models\MemberReview;
use App\Models\Meeting;
use App\Models\User;
use Illuminate\Http\Request;

class MemberReviewController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $reviews = MemberReview::with(['meeting', 'user'])
            ->orderBy('created_at', 'desc')
            ->paginate(20);
        
        return view('member-reviews.index', compact('reviews'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $meetingId = $request->get('meeting_id');
        $meeting = $meetingId ? Meeting::findOrFail($meetingId) : null;
        $users = User::where('status', 'active')->orderBy('name')->get();
        
        return view('member-reviews.create', compact('meeting', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'meeting_id' => 'required|exists:meetings,id',
            'user_id' => 'required|exists:users,id',
            'current_focus' => 'nullable|string|max:2000',
            'client_issues' => 'nullable|string|max:2000',
            'team_issues' => 'nullable|string|max:2000',
            'assigned_focus' => 'nullable|string|max:1000',
            'learning_plan' => 'nullable|string|max:2000',
            'learning_deadline' => 'nullable|date',
            'member_status' => 'nullable|in:meeting_expectations,exceeding,needs_improvement,at_risk',
            'tool_suggestions' => 'nullable|string|max:1000',
        ], [
            'meeting_id.required' => 'Please select a meeting.',
            'meeting_id.exists' => 'Selected meeting does not exist.',
            'user_id.required' => 'Please select a team member.',
            'user_id.exists' => 'Selected user does not exist.',
            'current_focus.max' => 'Current focus cannot exceed 2000 characters.',
            'client_issues.max' => 'Client issues cannot exceed 2000 characters.',
            'team_issues.max' => 'Team issues cannot exceed 2000 characters.',
            'assigned_focus.max' => 'Assigned focus cannot exceed 1000 characters.',
            'learning_plan.max' => 'Learning plan cannot exceed 2000 characters.',
            'learning_deadline.date' => 'Please enter a valid date.',
            'member_status.in' => 'Member status must be meeting_expectations, exceeding, needs_improvement, or at_risk.',
            'tool_suggestions.max' => 'Tool suggestions cannot exceed 1000 characters.',
        ]);

        MemberReview::create($validated);

        return redirect()->route('meetings.show', $validated['meeting_id'])->with('success', 'Member review created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $review = MemberReview::with(['meeting', 'user'])->findOrFail($id);
        return view('member-reviews.show', compact('review'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $review = MemberReview::findOrFail($id);
        $users = User::where('status', 'active')->orderBy('name')->get();
        return view('member-reviews.edit', compact('review', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $review = MemberReview::findOrFail($id);
        
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'current_focus' => 'nullable|string|max:2000',
            'client_issues' => 'nullable|string|max:2000',
            'team_issues' => 'nullable|string|max:2000',
            'assigned_focus' => 'nullable|string|max:1000',
            'learning_plan' => 'nullable|string|max:2000',
            'learning_deadline' => 'nullable|date',
            'member_status' => 'nullable|in:meeting_expectations,exceeding,needs_improvement,at_risk',
            'tool_suggestions' => 'nullable|string|max:1000',
        ], [
            'user_id.required' => 'Please select a team member.',
            'user_id.exists' => 'Selected user does not exist.',
            'current_focus.max' => 'Current focus cannot exceed 2000 characters.',
            'client_issues.max' => 'Client issues cannot exceed 2000 characters.',
            'team_issues.max' => 'Team issues cannot exceed 2000 characters.',
            'assigned_focus.max' => 'Assigned focus cannot exceed 1000 characters.',
            'learning_plan.max' => 'Learning plan cannot exceed 2000 characters.',
            'learning_deadline.date' => 'Please enter a valid date.',
            'member_status.in' => 'Member status must be meeting_expectations, exceeding, needs_improvement, or at_risk.',
            'tool_suggestions.max' => 'Tool suggestions cannot exceed 1000 characters.',
        ]);

        $review->update($validated);

        return redirect()->route('meetings.show', $review->meeting_id)->with('success', 'Member review updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $review = MemberReview::findOrFail($id);
        $meetingId = $review->meeting_id;
        $review->delete();

        return redirect()->route('meetings.show', $meetingId)->with('success', 'Member review deleted successfully.');
    }
}
