<!DOCTYPE html>
<html>
<head>
    <title>panel blade</title>
    <link rel="stylesheet" href="{{ asset('css/admin/panel.css') }}">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
</head>
<body>
    <div class="main_page">
    <div class="selection_tab">
        <a href="{{ route('admin.dashboard') }}" >Dashboard</a>
        <a href="{{ route('admin.users') }} "  class="active"  >Users</a>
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
            <table id="users-table" width="100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Mobile</th>
                           
                        </tr>
                    </thead>
                </table>
        </div>
    </div>
</div>

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
     
     <script>
    $(document).ready(function() {
        $('#users-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('users.data') }}",
            pageLength: 5,
            columns: [
                { data: 'id', name: 'id' },
                { data: 'name', name: 'name' },
                { data: 'email', name: 'email' },
                { data: 'mobile', name: 'mobile' },
               
            ]
        });
    });
    </script>

</body>
</html>
