<!DOCTYPE html>
<html>
<head>
    <title>Welcome</title>
  <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">


</head>
<body>
    
    <div class="container">
        <h1>Shop Now!</h1>
        <img src="{{ asset('images/welcome_img.jpg') }}" alt="img" class="welcome_img" />
        <a href="{{ route('login') }}" class="btn">Login</a>
        <a href="{{ route('register') }}" class="btn signup">Signup</a>
        <a href="{{ route('admin_login_page') }}" class="btn signup">Admin</a>
    </div>

</body>
</html>
