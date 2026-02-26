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

        <!-- Sidebar -->
        <div class="selection_tab">
            <a href="{{ route('admin.dashboard') }}">Dashboard</a>
            <a href="{{ route('admin.users') }}">Users</a>
            <a href="{{ route('admin.products') }}" class="active">Products</a>
        </div>

        <!-- Main Section -->
        <div class="section">
            <div class="top_bar">
            <p>Admin Dashboard</p>
                <form method="POST" action="{{route('admin.logout')}}">
                <button>Logout</button>
                @csrf
                </form>
            </div>

            <!-- CSV Upload -->
            <form class="upload_csv" action="{{ route('admin.add') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label for="csv_file">Upload CSV File:</label>
                <input type="file" name="csv_file" accept=".csv" required>
                <button type="submit">Upload</button>
            </form>

            <!-- DataTable -->
            <div class="section_content">
                <table id="products-table" width="100%">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Price($)</th>
                           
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
        $('#products-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('products.data') }}",
            pageLength: 5,
            columns: [
                { data: 'id', name: 'id' },
                { data: 'name', name: 'name' },
                { data: 'description', name: 'description' },
                { data: 'price', name: 'price' },
               
            ]
        });
    });
    </script>
<script src="{{ asset('js/admin.js') }}"></script>
</body>
</html>
