<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

<div class="container form-container">
    <h1>Log In</h1>
   @if ($errors->any())
    <div class="error-messages">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form method="POST" action="{{ route('user.login') }}">
        @csrf


        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required>
        </div>

        <div class="input-group password-group">
            <label>Password</label>
            <input type="password" placeholder="password" class="password-input" name="password" required>
            <button type="button" class="toggle-password">👁</button>
        </div>
        <button type="submit" class="btn full-btn">Log In</button>
    </form>
<p class="bottom-text">
       
        <a href="http://localhost:8000/forgot-password">Reset Password</a>
    </p>
</div>
<script src="{{ asset('js/register.js') }}"></script>
</body>
</html>
