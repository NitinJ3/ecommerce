<!DOCTYPE html>
<html>
<head>
    <title>panel blade</title>
    <link rel="stylesheet" href="{{ asset('css/admin/panel.css') }}">
</head>
<body>
    <div class="main_page">
    <div class="selection_tab">
        <a href="{{ route('admin.dashboard') }}" class="active">Dashboard</a>
        <a href="{{ route('admin.users') }}">Users</a>
        <a href="{{ route('admin.products') }}">Products</a>
    </div>

    <div class="section">
                <div class="top_bar">
                <p>Admin Dashboard</p>
                <form method="POST" action="{{route('admin.logout')}}">
                <button>Logout</button>
                @csrf
                </form>
                </div>
        <div class="section_content">
           <div class="card">
            <p>Total Products<p>
            <h3>{{$totalproducts}}</h3>
           </div>
           <div class="card">
            <p>Total Users<p>
            <h3>{{$totalusers}}</h3>
           </div>
            <div class="card">
            <p>Total Orders<p>
            <h3>{{$totalorders}}</h3>
           </div>
           <div class="card">
            <p>Total Revenue<p>
            <h3>${{$revenue}}</h3>
           </div>
        </div>
        
    </div>
</div>

</body>
</html>
