<?php

namespace App\Http\Controllers;

use App\Models\ActionItem;
use App\Models\Meeting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isManager()) {
            // Manager/Admin Dashboard
            $openActionItems = ActionItem::where('status', '!=', 'resolved')
                ->with(['owner', 'meeting', 'relatedUser'])
                ->orderBy('due_date')
                ->get();
            
            $overdueItems = ActionItem::where('status', '!=', 'resolved')
                ->where('due_date', '<', now())
                ->with(['owner', 'meeting'])
                ->get();

            $recentMeetings = Meeting::with('creator')
                ->orderBy('meeting_date', 'desc')
                ->limit(5)
                ->get();

            return view('dashboard.manager', compact('openActionItems', 'overdueItems', 'recentMeetings'));
        } else {
            // Team Member Dashboard
            $myActionItems = ActionItem::where('owner_id', $user->id)
                ->where('status', '!=', 'resolved')
                ->with(['meeting', 'relatedUser'])
                ->orderBy('due_date')
                ->get();

            $myOverdueItems = ActionItem::where('owner_id', $user->id)
                ->where('status', '!=', 'resolved')
                ->where('due_date', '<', now())
                ->with(['meeting'])
                ->get();

            $myReviews = $user->memberReviews()
                ->with('meeting')
                ->orderBy('created_at', 'desc')
                ->limit(5)
                ->get();

            return view('dashboard.member', compact('myActionItems', 'myOverdueItems', 'myReviews'));
        }
    }
}
