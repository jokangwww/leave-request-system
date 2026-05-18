<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Leave Form</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; background: #f7f7f7; }
        .container { max-width: 900px; margin: 0 auto; background: #fff; padding: 1.5rem; border-radius: 8px; }
        h1, h2 { margin-top: 0; }
        form { margin-bottom: 1.5rem; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem; }
        .full { grid-column: 1 / -1; }
        input, textarea, button { width: 100%; padding: 0.6rem; box-sizing: border-box; }
        .btn { border: none; color: #fff; cursor: pointer; border-radius: 4px; }
        .btn-submit { background: #1a56db; }
        .error-box { background: #fee2e2; border: 1px solid #f87171; color: #991b1b; padding: 0.7rem; margin-bottom: 1rem; }
        .success-box { background: #dcfce7; border: 1px solid #4ade80; color: #166534; padding: 0.7rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="container">
    <div style="display: flex; justify-content: space-between; align-items: center; gap: 1rem;">
        <h1>User Leave Request</h1>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="btn btn-submit" type="submit" style="width: auto; padding: 0.5rem 1rem;">Logout</button>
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

    <h2>Submit Leave Request</h2>
    <form method="POST" action="{{ route('leave-requests.store') }}" novalidate>
        @csrf
        <div class="grid">
            <div>
                <label for="name">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}">
            </div>
            <div>
                <label for="start_date">Start Date</label>
                <input id="start_date" name="start_date" type="date" value="{{ old('start_date') }}">
            </div>
            <div>
                <label for="end_date">End Date</label>
                <input id="end_date" name="end_date" type="date" value="{{ old('end_date') }}">
            </div>
            <div class="full">
                <label for="reason">Reason</label>
                <textarea id="reason" name="reason" rows="3">{{ old('reason') }}</textarea>
            </div>
            <div class="full">
                <button class="btn btn-submit" type="submit">Submit Request</button>
            </div>
        </div>
    </form>
</div>
</body>
</html>
