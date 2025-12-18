<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MeetingController extends Controller
{

    public function index()
    {
        $meetings = Meeting::with(['creator', 'memberReviews.user', 'actionItems'])
            ->orderBy('meeting_date', 'desc')
            ->paginate(15);
        
        return view('meetings.index', compact('meetings'));
    }

  
    public function create()
    {
        $users = User::where('status', 'active')->orderBy('name')->get();
        return view('meetings.create', compact('users'));
    }

   
    public function store(Request $request)
    {
        $validated = $request->validate([
            'meeting_date' => 'required|date|before_or_equal:today',
            'meeting_type' => 'required|in:weekly,review,client',
            'notes' => 'nullable|string|max:5000',
        ], [
            'meeting_date.required' => 'Meeting date is required.',
            'meeting_date.date' => 'Please enter a valid date.',
            'meeting_date.before_or_equal' => 'Meeting date cannot be in the future.',
            'meeting_type.required' => 'Meeting type is required.',
            'meeting_type.in' => 'Meeting type must be weekly, review, or client.',
            'notes.max' => 'Notes cannot exceed 5000 characters.',
        ]);

        $validated['created_by'] = Auth::id();
        $meeting = Meeting::create($validated);

        return redirect()->route('meetings.show', $meeting)->with('success', 'Meeting created successfully.');
    }

  
    public function show(string $id)
    {
        $meeting = Meeting::with(['creator', 'memberReviews.user', 'actionItems.owner', 'actionItems.relatedUser'])
            ->findOrFail($id);
        
        return view('meetings.show', compact('meeting'));
    }

  
    public function edit(string $id)
    {
        $meeting = Meeting::findOrFail($id);
        return view('meetings.edit', compact('meeting'));
    }

    
    public function update(Request $request, string $id)
    {
        $meeting = Meeting::findOrFail($id);
        
        $validated = $request->validate([
            'meeting_date' => 'required|date|before_or_equal:today',
            'meeting_type' => 'required|in:weekly,review,client',
            'notes' => 'nullable|string|max:5000',
        ], [
            'meeting_date.required' => 'Meeting date is required.',
            'meeting_date.date' => 'Please enter a valid date.',
            'meeting_date.before_or_equal' => 'Meeting date cannot be in the future.',
            'meeting_type.required' => 'Meeting type is required.',
            'meeting_type.in' => 'Meeting type must be weekly, review, or client.',
            'notes.max' => 'Notes cannot exceed 5000 characters.',
        ]);

        $meeting->update($validated);

        return redirect()->route('meetings.show', $meeting)->with('success', 'Meeting updated successfully.');
    }


    public function destroy(string $id)
    {
        $meeting = Meeting::findOrFail($id);
        $meeting->delete();

        return redirect()->route('meetings.index')->with('success', 'Meeting deleted successfully.');
    }
}
