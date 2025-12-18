<?php

namespace App\Http\Controllers;

use App\Models\ActionItem;
use App\Models\Meeting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ActionItemController extends Controller
{

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $query = ActionItem::with(['meeting', 'owner', 'relatedUser']);

        if (!$user->isManager()) {
            $query->where('owner_id', $user->id);
        }

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $actionItems = $query->orderBy('due_date')->paginate(20);
        
        return view('action-items.index', compact('actionItems'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $meetingId = $request->get('meeting_id');
        $meeting = $meetingId ? Meeting::findOrFail($meetingId) : null;
        $meetings = Meeting::orderBy('meeting_date', 'desc')->get();
        $users = User::where('status', 'active')->orderBy('name')->get();
        
        return view('action-items.create', compact('meeting', 'meetings', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'meeting_id' => 'required|exists:meetings,id',
            'related_user_id' => 'nullable|exists:users,id',
            'description' => 'required|string|min:10|max:1000',
            'owner_id' => 'required|exists:users,id',
            'due_date' => 'required|date|after_or_equal:today',
            'status' => 'required|in:pending,in_progress,resolved,blocked',
        ], [
            'meeting_id.required' => 'Please select a meeting.',
            'meeting_id.exists' => 'Selected meeting does not exist.',
            'related_user_id.exists' => 'Selected user does not exist.',
            'description.required' => 'Description is required.',
            'description.min' => 'Description must be at least 10 characters.',
            'description.max' => 'Description cannot exceed 1000 characters.',
            'owner_id.required' => 'Please select an owner.',
            'owner_id.exists' => 'Selected owner does not exist.',
            'due_date.required' => 'Due date is required.',
            'due_date.date' => 'Please enter a valid date.',
            'due_date.after_or_equal' => 'Due date cannot be in the past.',
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be pending, in_progress, resolved, or blocked.',
        ]);

        ActionItem::create($validated);

        return redirect()->route('meetings.show', $validated['meeting_id'])->with('success', 'Action item created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $actionItem = ActionItem::with(['meeting', 'owner', 'relatedUser'])->findOrFail($id);
        return view('action-items.show', compact('actionItem'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $actionItem = ActionItem::findOrFail($id);
        $meetings = Meeting::orderBy('meeting_date', 'desc')->get();
        $users = User::where('status', 'active')->orderBy('name')->get();
        return view('action-items.edit', compact('actionItem', 'meetings', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $actionItem = ActionItem::findOrFail($id);
        $user = Auth::user();

        // Allow owners to update status, resolution notes, but not other fields
        if (!$user->isManager() && $actionItem->owner_id !== $user->id) {
            abort(403, 'You can only update your own action items.');
        }

        $rules = [
            'status' => 'required|in:pending,in_progress,resolved,blocked',
            'resolution_notes' => 'nullable|string|max:2000',
        ];

        $messages = [
            'status.required' => 'Status is required.',
            'status.in' => 'Status must be pending, in_progress, resolved, or blocked.',
            'resolution_notes.max' => 'Resolution notes cannot exceed 2000 characters.',
        ];

        if ($user->isManager()) {
            $rules = array_merge($rules, [
                'meeting_id' => 'required|exists:meetings,id',
                'related_user_id' => 'nullable|exists:users,id',
                'description' => 'required|string|min:10|max:1000',
                'owner_id' => 'required|exists:users,id',
                'due_date' => 'required|date',
            ]);
            
            $messages = array_merge($messages, [
                'meeting_id.required' => 'Please select a meeting.',
                'meeting_id.exists' => 'Selected meeting does not exist.',
                'related_user_id.exists' => 'Selected user does not exist.',
                'description.required' => 'Description is required.',
                'description.min' => 'Description must be at least 10 characters.',
                'description.max' => 'Description cannot exceed 1000 characters.',
                'owner_id.required' => 'Please select an owner.',
                'owner_id.exists' => 'Selected owner does not exist.',
                'due_date.required' => 'Due date is required.',
                'due_date.date' => 'Please enter a valid date.',
            ]);
        }

        $validated = $request->validate($rules, $messages);

        // If status is resolved, set resolved_at
        if ($validated['status'] === 'resolved' && !$actionItem->resolved_at) {
            $validated['resolved_at'] = now();
        } elseif ($validated['status'] !== 'resolved') {
            $validated['resolved_at'] = null;
        }

        $actionItem->update($validated);

        $redirectRoute = $user->isManager() ? 'action-items.index' : 'dashboard';
        return redirect()->route($redirectRoute)->with('success', 'Action item updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $actionItem = ActionItem::findOrFail($id);
        $meetingId = $actionItem->meeting_id;
        $actionItem->delete();

        return redirect()->route('meetings.show', $meetingId)->with('success', 'Action item deleted successfully.');
    }
}
