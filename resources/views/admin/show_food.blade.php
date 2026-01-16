<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Items - TastyBytes Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    
    
    <style>
        /* 1. Global Reset & Body */
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #121212; /* Black Background */
            display: flex;
            min-height: 100vh;
            color: #f5f6fa;
        }

        /* 2. Side Navigation Bar */
        .sidebar {
            width: 260px;
            background-color: #1f1f1f; /* Dark Grey */
            color: white;
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100%;
            top: 0;
            left: 0;
            z-index: 100;
            border-right: 1px solid #333;
        }

        .brand-logo {
            padding: 25px;
            font-size: 22px;
            font-weight: 700;
            color: #f1c40f; /* Yellow */
            text-decoration: none;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .nav-links {
            list-style: none;
            padding: 0;
            margin: 20px 0;
            flex-grow: 1;
        }

        .nav-links li a {
            display: flex;
            align-items: center;
            padding: 15px 25px;
            color: #dcdde1;
            text-decoration: none;
            font-size: 15px;
            transition: 0.3s;
            border-left: 4px solid transparent;
        }

        .nav-links li a:hover {
            background-color: rgba(241, 196, 15, 0.1);
            color: #f1c40f;
            border-left-color: #f1c40f;
        }

        .logout-section { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .btn-logout {
            width: 100%;
            padding: 12px;
            background-color: #f1c40f;
            color: #2f3640;
            border: none;
            border-radius: 8px;
            font-weight: 600;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-logout:hover { background-color: #f39c12; }

        /* 3. Main Content Area */
        .main-content {
            margin-left: 260px;
            padding: 40px;
            width: 100%;
        }

        /* Header Section */
        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
        }
        .page-header h2 { margin: 0; color: #f1c40f; font-size: 24px; }

        .btn-add {
            background-color: #f1c40f;
            color: #2f3640;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 30px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 4px 10px rgba(241, 196, 15, 0.3);
            transition: 0.3s;
        }
        .btn-add:hover { background-color: #f39c12; transform: translateY(-2px); }

        /* 4. Table Styling */
        .table-card {
            background: #1f1f1f;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border-top: 5px solid #f1c40f;
            overflow-x: auto;
            border: 1px solid #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead {
            background-color: #2f3542;
            color: #f1c40f;
        }

        th {
            text-align: left;
            padding: 15px;
            font-weight: 600;
            border-bottom: 2px solid #333;
        }
        
        td {
            padding: 15px;
            border-bottom: 1px solid #333;
            vertical-align: middle;
            color: #dcdde1;
        }

        tr:hover { background-color: #2f3542; }

        /* Images */
        .food-img {
            width: 60px;
            height: 60px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #333;
        }

        /* Price */
        .price-tag {
            font-weight: 700;
            color: #f1c40f;
            font-size: 15px;
        }

        /* Action Buttons */
        .action-container {
            display: flex;
            gap: 8px; /* Space between buttons */
        }

        .btn-edit, .btn-delete {
            border: none;
            padding: 6px 12px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            font-family: inherit;
            transition: 0.3s;
        }

        .btn-edit {
            background-color: #2f3542;
            color: #f1c40f;
            border: 1px solid #f1c40f;
        }
        .btn-edit:hover { background-color: #f1c40f; color: #2f3542; }

        .btn-delete {
            background-color: #333;
            color: #ff6b81;
            border: 1px solid #ff6b81;
        }
        .btn-delete:hover { background-color: #ff6b81; color: white; }

        /* Alert Styling */
        .alert-success {
            background-color: #2ecc71;
            color: #0b3d1d;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 25px;
            border: 1px solid #27ae60;
            display: flex;
            justify-content: space-between;
        }

        /* DataTables Dark Theme Customization - Enhanced */
        .dataTables_wrapper {
            color: #e9ecef;
            padding: 20px 0;
        }
        
        /* Top Controls Container */
        .dataTables_wrapper .dataTables_length,
        .dataTables_wrapper .dataTables_filter {
            color: #e9ecef;
            margin-bottom: 20px;
        }
        
        .dataTables_wrapper .dataTables_length {
            float: left;
        }
        
        .dataTables_wrapper .dataTables_filter {
            float: right;
        }
        
        .dataTables_wrapper .dataTables_filter label,
        .dataTables_wrapper .dataTables_length label {
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        /* Enhanced Input and Select Styling */
        .dataTables_wrapper .dataTables_filter input {
            background-color: #2f3542;
            color: #e9ecef;
            border: 2px solid #444;
            border-radius: 8px;
            padding: 8px 15px;
            margin-left: 10px;
            transition: all 0.3s ease;
            min-width: 250px;
        }
        
        .dataTables_wrapper .dataTables_filter input:focus {
            outline: none;
            border-color: #f1c40f;
            box-shadow: 0 0 0 3px rgba(241, 196, 15, 0.1);
        }
        
        .dataTables_wrapper .dataTables_length select {
            background-color: #2f3542;
            color: #e9ecef;
            border: 2px solid #444;
            border-radius: 8px;
            padding: 8px 12px;
            margin: 0 10px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .dataTables_wrapper .dataTables_length select:focus {
            outline: none;
            border-color: #f1c40f;
        }
        
        /* Table Styling Improvements */
        table.dataTable {
            border-collapse: separate !important;
            border-spacing: 0;
        }
        
        table.dataTable thead th {
            border-bottom: 2px solid #f1c40f !important;
            font-weight: 600;
            color: #f1c40f;
            padding: 15px !important;
        }
        
        table.dataTable tbody td {
            color: #e9ecef !important;
            padding: 15px !important;
            border-bottom: 1px solid #333 !important;
        }
        
        table.dataTable tbody tr {
            transition: background-color 0.2s ease;
        }
        
        table.dataTable tbody tr:hover {
            background-color: #2f3542 !important;
        }
        
        /* Sorting Icons */
        table.dataTable thead .sorting,
        table.dataTable thead .sorting_asc,
        table.dataTable thead .sorting_desc {
            cursor: pointer;
            position: relative;
        }
        
        table.dataTable thead .sorting:before,
        table.dataTable thead .sorting_asc:before,
        table.dataTable thead .sorting_desc:before,
        table.dataTable thead .sorting:after,
        table.dataTable thead .sorting_asc:after,
        table.dataTable thead .sorting_desc:after {
            opacity: 0.3;
            color: #f1c40f;
        }
        
        table.dataTable thead .sorting_asc:before,
        table.dataTable thead .sorting_desc:after {
            opacity: 1;
        }
        
        /* Bottom Info and Pagination Container */
        .dataTables_wrapper .dataTables_info,
        .dataTables_wrapper .dataTables_paginate {
            color: #e9ecef;
            margin-top: 20px;
        }
        
        .dataTables_wrapper .dataTables_info {
            float: left;
            padding-top: 8px;
            font-size: 14px;
        }
        
        .dataTables_wrapper .dataTables_paginate {
            float: right;
        }
        
        /* Enhanced Pagination Buttons */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            background: #2f3542;
            color: #e9ecef !important;
            border: 2px solid #444;
            border-radius: 8px;
            margin: 0 3px;
            padding: 6px 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #f1c40f !important;
            color: #2f3640 !important;
            border-color: #f1c40f !important;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(241, 196, 15, 0.3);
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current {
            background: #f1c40f !important;
            color: #2f3640 !important;
            border-color: #f1c40f !important;
            font-weight: 600;
            box-shadow: 0 2px 4px rgba(241, 196, 15, 0.2);
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            transform: none;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled,
        .dataTables_wrapper .dataTables_paginate .paginate_button.disabled:hover {
            opacity: 0.4;
            cursor: not-allowed;
            background: #2f3542 !important;
            color: #666 !important;
            border-color: #444 !important;
            transform: none;
            box-shadow: none;
        }
        
        /* Processing Indicator */
        .dataTables_wrapper .dataTables_processing {
            background: #2f3542;
            color: #f1c40f;
            border: 2px solid #f1c40f;
            border-radius: 8px;
            padding: 15px 25px;
            font-weight: 600;
        }
        
        /* Clear floats */
        .dataTables_wrapper:after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>

    <nav class="sidebar">
        <a href="{{ url('/redirect') }}" class="brand-logo">🍔 TastyBytes</a>
        
        <ul class="nav-links">
            <li><a href="{{ url('/redirect') }}">📊 Dashboard</a></li>
            <li><a href="{{ url('/orders') }}">🧾 Orders</a></li>
            <li><a href="{{ url('/view_food') }}">🍔 Food Menu</a></li>
            <li><a href="{{ url('/add_food') }}">➕ Add Food</a></li>
            <li><a href="{{ url('/view_category') }}">🏷️ Categories</a></li>
        </ul>

        <div class="logout-section">
            <form method="POST" action="{{ url('/logout') }}">
                @csrf
                <button class="btn-logout">Logout</button>
            </form>
        </div>
    </nav>

    <div class="main-content">
        
        <div class="page-header">
            <h2>All Food Items</h2>
            <a href="{{ url('/add_food') }}" class="btn-add">➕ Add New Item</a>
        </div>

        @if(session('success'))
            <div class="alert-success" role="alert">
                <span>{{ session('success') }}</span>
                <button type="button" onclick="this.parentElement.style.display='none'" style="background:none;border:none;cursor:pointer;color:#155724;">&times;</button>
            </div>
        @endif

        <div class="table-card">
            <table id="foodTable">
                <thead>
                    <tr>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Price</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $food)
                    <tr>
                        <td>
                            <img src="{{ asset('foodimage/' . $food->image) }}" class="food-img" alt="{{ $food->title }}">
                        </td>
                        <td style="font-weight: 600; color: #2f3542;">{{ $food->title }}</td>
                        <td style="color: #888; font-size: 13px; max-width: 250px;">
                            {{ Str::limit($food->description, 50) }}
                        </td>
                        <td class="price-tag">${{ $food->price }}</td>
                        <td>
                            <div class="action-container">
                                
                                <form action="{{ url('/edit_food') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $food->id }}">
                                    <button type="submit" class="btn-edit">Edit</button>
                                </form>

                                <form action="{{ url('/delete_food') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $food->id }}">
                                    <button type="submit" class="btn-delete" onclick="return confirm('Delete this item?')">Delete</button>
                                </form>

                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- jQuery (required for DataTables) -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#foodTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                "order": [[1, 'asc']], // Sort by Title column by default
                "columnDefs": [
                    { "orderable": false, "targets": [0, 4] } // Disable sorting on Image and Actions columns
                ],
                "language": {
                    "search": "Search:",
                    "lengthMenu": "Show _MENU_ items",
                    "info": "Showing _START_ to _END_ of _TOTAL_ items",
                    "paginate": {
                        "first": "First",
                        "last": "Last",
                        "next": "Next",
                        "previous": "Previous"
                    }
                }
            });
        });
    </script>

</body>
</html>