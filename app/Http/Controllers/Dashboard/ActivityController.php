<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\ContactInquiry;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'activity');
        $subject = $request->query('subject', '');

        $logs = ActivityLog::with('user')
            ->when($subject !== '', fn ($q) => $q->where('subject_type', $subject))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $inquiries = $request->user()->isAdmin()
            ? ContactInquiry::latest()->paginate(10, ['*'], 'inquiries_page')->withQueryString()
            : collect();

        $subscribers = $request->user()->isAdmin()
            ? NewsletterSubscriber::latest('subscribed_at')->paginate(15, ['*'], 'subscribers_page')->withQueryString()
            : collect();

        return view('dashboard.activity.index', compact('tab', 'subject', 'logs', 'inquiries', 'subscribers'));
    }
}
