<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 2rem; background: #f7f7f7; }
        .card { max-width: 420px; margin: 3rem auto; background: #fff; padding: 1.5rem; border-radius: 8px; }
        h1 { margin-top: 0; }
        label { display: block; margin-bottom: 0.4rem; }
        input, button { width: 100%; padding: 0.6rem; box-sizing: border-box; margin-bottom: 0.9rem; }
        .password-wrap { position: relative; margin-bottom: 0.9rem; }
        .password-wrap input { margin-bottom: 0; padding-right: 2.6rem; }
        .toggle-eye { position: absolute; right: 0.4rem; top: 50%; transform: translateY(-50%); border: none; background: transparent; cursor: pointer; width: auto; padding: 0.2rem; margin: 0; color: #333; }
        .toggle-eye svg { width: 18px; height: 18px; display: block; }
        .hint { font-size: 0.9rem; color: #555; margin-top: -0.5rem; margin-bottom: 0.9rem; }
        .btn { border: none; background: #1a56db; color: #fff; border-radius: 4px; cursor: pointer; }
        .error-box { background: #fee2e2; border: 1px solid #f87171; color: #991b1b; padding: 0.7rem; margin-bottom: 1rem; }
    </style>
</head>
<body>
<div class="card">
    <h1>Register</h1>

    @if ($errors->any())
        <div class="error-box">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register.store') }}" novalidate>
        @csrf
        <label for="username">Username</label>
        <input id="username" name="username" type="text" value="{{ old('username') }}">

        <label for="password">Password</label>
        <div class="password-wrap">
            <input id="password" name="password" type="password">
            <button class="toggle-eye" type="button" data-target="password" aria-label="Show password"></button>
        </div>
        <p class="hint">Minimum 8 characters and at least 1 symbol.</p>

        <label for="password_confirmation">Confirm Password</label>
        <div class="password-wrap">
            <input id="password_confirmation" name="password_confirmation" type="password">
            <button class="toggle-eye" type="button" data-target="password_confirmation" aria-label="Show password"></button>
        </div>

        <button class="btn" type="submit">Register</button>
    </form>

    <p>Already have an account? <a href="{{ route('login') }}">Login</a></p>
</div>
<script>
    var eyeOpen = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-7 11-7 11 7 11 7-4 7-11 7-11-7-11-7z"></path><circle cx="12" cy="12" r="3"></circle></svg>';
    var eyeClosed = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.94 17.94A10.9 10.9 0 0 1 12 19c-7 0-11-7-11-7a21.8 21.8 0 0 1 5.06-5.94"></path><path d="M9.9 4.24A10.94 10.94 0 0 1 12 4c7 0 11 8 11 8a21.76 21.76 0 0 1-3.17 4.55"></path><path d="M1 1l22 22"></path></svg>';

    document.querySelectorAll('.toggle-eye').forEach(function (button) {
        button.innerHTML = eyeOpen;
        button.addEventListener('click', function () {
            var input = document.getElementById(button.getAttribute('data-target'));
            var isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            button.innerHTML = isPassword ? eyeClosed : eyeOpen;
            button.setAttribute('aria-label', isPassword ? 'Hide password' : 'Show password');
        });
    });
</script>
</body>
</html>
