<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Leave Requests</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; background: #f7f7f7; }
        .container { max-width: 1100px; margin: 0 auto; background: #fff; padding: 1.5rem; border-radius: 8px; }
        h1, h2 { margin-top: 0; }
        .filter-bar { display: grid; grid-template-columns: 2fr 1fr 1fr auto; gap: 0.7rem; align-items: end; margin-bottom: 1rem; }
        .filter-bar input, .filter-bar select { width: 100%; padding: 0.55rem; box-sizing: border-box; }
        .filter-bar label { display: block; margin-bottom: 0.3rem; font-size: 0.9rem; }
        table { width: 100%; border-collapse: collapse; margin-top: 1rem; }
        th, td { border: 1px solid #ddd; padding: 0.6rem; text-align: left; }
        th { background: #f0f0f0; }
        .actions { display: flex; gap: 0.5rem; }
        .btn { border: none; color: #fff; cursor: pointer; border-radius: 4px; padding: 0.5rem 0.7rem; }
        .btn-approve { background: #1f7a1f; }
        .btn-reject { background: #b22222; }
        .btn-submit { background: #1a56db; }
        .error-box { background: #fee2e2; border: 1px solid #f87171; color: #991b1b; padding: 0.7rem; margin-bottom: 1rem; }
        .success-box { background: #dcfce7; border: 1px solid #4ade80; color: #166534; padding: 0.7rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
        <h1>Admin Leave Requests</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-submit" type="submit">Logout</button>
        </form>
    </div>

    @if (session('success'))
        <div class="success-box">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div class="error-box">
            <strong>Validation failed:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <h2>All Leave Requests</h2>
    <form class="filter-bar" method="GET" action="{{ route('admin.leave-requests.index') }}">
        <div>
            <label for="name">Search Name</label>
            <input id="name" name="name" type="text" value="{{ request('name') }}" placeholder="e.g. John">
        </div>
        <div>
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="">All</option>
                <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                <option value="rejected" @selected(request('status') === 'rejected')>Rejected</option>
            </select>
        </div>
        <div>
            <label for="date_order">Date Sequence</label>
            <select id="date_order" name="date_order">
                <option value="nearest" @selected(request('date_order', 'nearest') === 'nearest')>Nearest to Today</option>
                <option value="farthest" @selected(request('date_order') === 'farthest')>Farthest from Today</option>
            </select>
        </div>
        <div>
            <button class="btn btn-submit" type="submit">Filter</button>
        </div>
    </form>

    <table>
        <thead>
        <tr>
            <th>Name</th>
            <th>Start Date</th>
            <th>End Date</th>
            <th>Reason</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($leaveRequests as $request)
            <tr>
                <td>{{ $request->name }}</td>
                <td>{{ $request->start_date }}</td>
                <td>{{ $request->end_date }}</td>
                <td>{{ $request->reason }}</td>
                <td>{{ ucfirst($request->status) }}</td>
                <td>
                    <div class="actions">
                        <form method="POST" action="{{ route('leave-requests.status', $request) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="approved">
                            <button class="btn btn-approve" type="submit">Approve</button>
                        </form>
                        <form method="POST" action="{{ route('leave-requests.status', $request) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="rejected">
                            <button class="btn btn-reject" type="submit">Reject</button>
                        </form>
                    </div>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">No leave requests found.</td>
            </tr>
        @endforelse
        </tbody>
    </table>
</div>
</body>
</html>
