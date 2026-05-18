<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Carbon\Carbon;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    /** Show user page for submitting leave requests. */
    public function userPage(Request $request): View
    {
        if ($request->user()?->role === 'admin') {
            throw new HttpResponseException(redirect()->route('admin.leave-requests.index'));
        }

        return view('leave_requests.user');
    }

    /** Show admin page with filtered leave requests list. */
    public function adminPage(Request $request): View
    {
        if ($request->user()?->role !== 'admin') {
            throw new HttpResponseException(redirect()->route('leave-requests.index'));
        }

        $validated = $request->validate([
            'name' => ['nullable', 'string', 'max:255'],
            'status' => ['nullable', 'in:pending,approved,rejected'],
            'date_order' => ['nullable', 'in:nearest,farthest'],
        ]);

        $query = LeaveRequest::query();

        if (! empty($validated['name'])) {
            $query->where('name', 'like', '%'.$validated['name'].'%');
        }

        if (! empty($validated['status'])) {
            $query->where('status', $validated['status']);
        }

        $today = Carbon::today();
        $orderType = $validated['date_order'] ?? 'nearest';
        $leaveRequests = $query->get()->sortBy(function (LeaveRequest $leaveRequest) use ($today) {
            return $today->diffInDays(Carbon::parse($leaveRequest->start_date), true);
        });

        if ($orderType === 'farthest') {
            $leaveRequests = $leaveRequests->reverse()->values();
        } else {
            $leaveRequests = $leaveRequests->values();
        }

        return view('leave_requests.admin', [
            'leaveRequests' => $leaveRequests,
        ]);
    }

    /** Validate and store a new leave request from user. */
    public function store(Request $request): RedirectResponse
    {
        if ($request->user()?->role === 'admin') {
            throw new HttpResponseException(
                redirect()->route('leave-requests.index')->withErrors([
                    'access' => 'Admin cannot submit leave requests.',
                ])
            );
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['required', 'string'],
        ], [
            'name.required' => 'Name is required.',
            'start_date.required' => 'Start date is required.',
            'end_date.required' => 'End date is required.',
            'end_date.after_or_equal' => 'End date must be greater than or equal to start date.',
            'reason.required' => 'Reason is required.',
        ]);

        LeaveRequest::query()->create($validated + ['status' => 'pending']);

        return redirect()
            ->route('leave-requests.index')
            ->with('success', 'Leave request submitted successfully.');
    }

    /** Update leave request status by admin action. */
    public function updateStatus(Request $request, LeaveRequest $leaveRequest): RedirectResponse
    {
        if ($request->user()?->role !== 'admin') {
            throw new HttpResponseException(
                redirect()->route('admin.leave-requests.index')->withErrors([
                    'access' => 'Only admin can update leave request status.',
                ])
            );
        }

        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected'],
        ]);

        $leaveRequest->update(['status' => $validated['status']]);

        return back()->with('success', 'Leave request status updated to '.ucfirst($validated['status']).'.');
    }
}
