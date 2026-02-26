<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
</head>
<body>

<div class="container form-container">
    <h1>Create Account</h1>
   @if ($errors->any())
    <div class="error-messages">
        <ul class="errorMsg">

        <ul>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif
    <form method="POST" id="registerForm" action="{{ route('user.register') }}">
        @csrf

        <div class="input-group">
            <label>Name</label>
            <input type="text" name="name" placeholder="name" required>
        </div>

        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="email" required>
        </div>

        <div class="input-group password-group">
            <label>Password</label>
            <input type="password" class="password-input" placeholder="password" name="password" required>
            <button type="button" class="toggle-password">👁</button>
        </div>
        <div class="input-group">
            <label>Mobile</label>
            <input type="string" name="mobile" placeholder="mobile number" required>
        </div>

        <button type="submit" class="btn full-btn">Register</button>
    </form>

    <p class="bottom-text">
        Already have an account?
        <a href="{{ route('login') }}">Login</a>
    </p>
</div>
<script src="{{ asset('js/register.js') }}"></script>

</body>
</html>
