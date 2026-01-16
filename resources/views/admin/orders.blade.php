<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders - TastyBytes Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">
    
    <style>
        /* 1. Global Reset & Body */
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #121212;
            display: flex;
            min-height: 100vh;
            color: #f5f6fa;
        }

        /* 2. Side Navigation Bar */
        .sidebar {
            width: 260px;
            background-color: #1f1f1f;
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
            color: #f1c40f;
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
            padding: 30px; /* Reduced padding slightly for better fit */
            width: calc(100% - 260px);
            overflow-x: hidden; /* Prevent body scroll */
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .page-header h2 { margin: 0; color: #f1c40f; }

        /* 4. Table Styling & Container */
        .table-card {
            background: #1f1f1f;
            padding: 20px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            border-top: 5px solid #f1c40f;
            border: 1px solid #333;
            width: 100%;
            /* Important: Allows internal scroll if absolutely necessary, but we try to fit it first */
            overflow-x: auto; 
        }

        table {
            width: 100% !important; /* Force full width */
            border-collapse: collapse;
            font-size: 13px; /* Slightly smaller font to fit screen */
        }

        thead {
            background-color: #2f3542;
            color: #f1c40f;
        }

        th {
            text-align: left;
            padding: 12px 10px; /* Tighter padding */
            font-weight: 600;
            white-space: nowrap; /* Headers stay on one line */
        }
        
        td {
            padding: 12px 10px;
            border-bottom: 1px solid #333;
            vertical-align: middle;
            color: #dcdde1;
        }

        tr:hover { background-color: #262b33; }

        /* Image Styling */
        .food-img {
            width: 40px;
            height: 40px;
            border-radius: 6px;
            object-fit: cover;
            border: 1px solid #444;
        }

        /* Status Badges */
        .status-badge, .payment-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 10px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            min-width: 85px;
            white-space: nowrap;
        }

        /* Status Colors */
        .status-processing { background: rgba(241, 196, 15, 0.15); color: #f1c40f; border: 1px solid rgba(241, 196, 15, 0.3); }
        .status-ontheway { background: rgba(52, 152, 219, 0.15); color: #3498db; border: 1px solid rgba(52, 152, 219, 0.3); }
        .status-delivered { background: rgba(46, 213, 115, 0.15); color: #2ed573; border: 1px solid rgba(46, 213, 115, 0.3); }
        .status-canceled { background: rgba(255, 71, 87, 0.15); color: #ff4757; border: 1px solid rgba(255, 71, 87, 0.3); }
        .payment-cash { background: rgba(230, 126, 34, 0.15); color: #e67e22; border: 1px solid rgba(230, 126, 34, 0.3); }
        .payment-paid { background: rgba(46, 213, 115, 0.15); color: #2ed573; border: 1px solid rgba(46, 213, 115, 0.3); }

        /* Address Tooltip & Constraint */
        .address-cell {
            max-width: 140px; /* Limits width to prevent horizontal stretch */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            cursor: help;
        }

        /* ------------------------------------------- */
        /* FIX: Compact Assign Delivery Controls      */
        /* ------------------------------------------- */
        .assign-container {
            display: flex;
            align-items: stretch; /* Makes button and select same height */
            gap: 5px;
            width: 100%;
            min-width: 180px; /* Minimum space for controls */
        }

        .assign-select {
            flex-grow: 1;
            background-color: #2f3542;
            color: #fff;
            border: 1px solid #444;
            padding: 6px 10px;
            border-radius: 4px; /* Squared corners look cleaner in tables */
            font-size: 12px;
            outline: none;
            cursor: pointer;
            height: 32px; /* Fixed height */
        }
        
        .assign-select:focus { border-color: #f1c40f; }

        .assign-btn {
            background-color: #f1c40f;
            color: #1e272e;
            border: none;
            padding: 0 12px;
            border-radius: 4px;
            font-size: 11px;
            font-weight: 700;
            cursor: pointer;
            text-transform: uppercase;
            height: 32px; /* Match select height */
            transition: background 0.2s;
            white-space: nowrap;
        }

        .assign-btn:hover { background-color: #d4ac0d; }

        /* ------------------------------------------- */
        /* FIX: DataTables Dark Theme Overrides       */
        /* ------------------------------------------- */
        
        /* Text Color for Info/Search/Pagination */
        .dataTables_wrapper { color: #dcdde1; font-size: 13px; }
        
        /* Search & Length Inputs */
        .dataTables_wrapper .dataTables_filter input,
        .dataTables_wrapper .dataTables_length select {
            background-color: #2f3542;
            border: 1px solid #444;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            outline: none;
        }
        .dataTables_wrapper .dataTables_filter input:focus { border-color: #f1c40f; }

        /* Pagination Buttons */
        .dataTables_wrapper .dataTables_paginate .paginate_button {
            color: #fff !important;
            border: 1px solid transparent;
            border-radius: 4px;
            padding: 4px 10px;
        }
        
        .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
            background: #2f3542 !important;
            color: #f1c40f !important;
            border: 1px solid #444 !important;
        }

        .dataTables_wrapper .dataTables_paginate .paginate_button.current,
        .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover {
            background: #f1c40f !important;
            color: #222 !important;
            border: none !important;
        }

        .dataTables_wrapper .dataTables_length, 
        .dataTables_wrapper .dataTables_filter, 
        .dataTables_wrapper .dataTables_info, 
        .dataTables_wrapper .dataTables_processing, 
        .dataTables_wrapper .dataTables_paginate {
            margin-bottom: 10px;
            color: #bbb;
        }

        /* Responsive Design for Mobile */
        @media (max-width: 992px) {
            .sidebar { width: 0; overflow: hidden; }
            .main-content { margin-left: 0; padding: 15px; width: 100%; }
            .table-card { padding: 10px; border-top: none; }
            table { display: none; } /* Hide Table on Mobile */
            
            .mobile-order-list { display: block; }
            .mobile-order-card {
                background: #262b33;
                border-radius: 8px;
                padding: 15px;
                margin-bottom: 15px;
                border: 1px solid #333;
                box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            }
            .mobile-order-header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-bottom: 1px solid #333;
                padding-bottom: 10px;
                margin-bottom: 10px;
            }
            .mobile-order-row {
                display: flex;
                justify-content: space-between;
                margin-bottom: 8px;
                font-size: 13px;
            }
            .mobile-order-label { color: #888; }
            .mobile-order-value { color: #eee; text-align: right; }
            .btn-action {
                width: 100%;
                background: #f1c40f;
                border: none;
                padding: 10px;
                border-radius: 5px;
                color: #222;
                font-weight: 600;
                margin-top: 10px;
            }
        }
        
        @media (min-width: 993px) {
            .mobile-order-list { display: none; }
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
            <h2>Customer Orders</h2>
        </div>

        <div class="table-card">
            <table id="ordersTable">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Address</th>
                        <th>Food</th>
                        <th>Qty/Price</th>
                        <th>Total</th>
                        <th>Img</th>
                        <th>Pay</th>
                        <th>Status</th>
                        <th>Assign Delivery</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($data as $order)
                    <tr>
                        <td style="min-width: 120px;">
                            <div style="font-weight: 500; color: #fff;">{{ $order->name }}</div>
                            <div style="font-size: 11px; color: #888;">{{ $order->phone }}</div>
                        </td>
                        
                        <td>
                            <div class="address-cell" title="{{ $order->address }}">
                                {{ $order->address }}
                            </div>
                        </td>

                        <td>{{ $order->foodname }}</td>
                        
                        <td style="white-space: nowrap;">${{ $order->price }} × {{ $order->quantity }}</td>
                        
                        <td style="color: #f1c40f; font-weight: bold;">${{ $order->price * $order->quantity }}</td>
                        
                        <td>
                            @if($order->image)
                                <img src="{{ asset('foodimage/' . $order->image) }}" class="food-img" alt="Food">
                            @else
                                <span style="color:#666; font-size:10px;">No Img</span>
                            @endif
                        </td>
                        
                        <td>
                            @if($order->payment_status == 'Paid')
                                <span class="payment-badge payment-paid">Paid</span>
                            @else
                                <span class="payment-badge payment-cash">Cash</span>
                            @endif
                        </td>
                        
                        <td>
                            @php $status = strtolower($order->delivery_status); @endphp

                            @if($status == 'processing')
                                <span class="status-badge status-processing">Processing</span>
                            @elseif(str_contains($status, 'way'))
                                <span class="status-badge status-ontheway">On Way</span>
                            @elseif(str_contains($status, 'cancel'))
                                <span class="status-badge status-canceled">Canceled</span>
                            @else
                                <span class="status-badge status-delivered">{{ ucfirst($order->delivery_status) }}</span>
                            @endif
                        </td>

                        <td>
                            @if($order->delivery_status == 'processing')
                                <form action="{{ url('/assign_order') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="order_id" value="{{ $order->id }}">
                                    
                                    <div class="assign-container">
                                        <select name="delivery_boy_id" required class="assign-select">
                                            <option value="" disabled selected>Select...</option>
                                            @foreach($delivery_boys as $boy)
                                                <option value="{{ $boy->id }}">{{ $boy->name }}</option>
                                            @endforeach
                                        </select>
                                        
                                        <button type="submit" class="assign-btn">Assign</button>
                                    </div>
                                </form>
                            @else
                                <span style="font-size: 12px; color: #2ed573; font-weight: 500;">
                                    ✓ Assigned
                                </span>
                            @endif
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mobile-order-list">
                @foreach($data as $order)
                <div class="mobile-order-card">
                    <div class="mobile-order-header">
                        <span style="color: #f1c40f; font-weight: 600;">#{{ $order->id }}</span>
                        <span style="color: #ccc; font-size: 12px;">{{ $order->foodname }}</span>
                    </div>
                    <div class="mobile-order-body">
                        <div class="mobile-order-row"><span>Customer:</span> <span class="mobile-order-value">{{ $order->name }}</span></div>
                        <div class="mobile-order-row"><span>Phone:</span> <span class="mobile-order-value">{{ $order->phone }}</span></div>
                        <div class="mobile-order-row"><span>Address:</span> <span class="mobile-order-value">{{ Str::limit($order->address, 20) }}</span></div>
                        <div class="mobile-order-row"><span>Total:</span> <span style="color:#f1c40f">${{ $order->price * $order->quantity }}</span></div>
                    </div>
                    @if($order->delivery_status == 'processing')
                        <form action="{{ url('/assign_order') }}" method="POST" style="margin-top: 10px;">
                            @csrf
                            <input type="hidden" name="order_id" value="{{ $order->id }}">
                            <select name="delivery_boy_id" required style="width: 100%; padding: 8px; margin-bottom: 8px; background: #333; color: white; border: 1px solid #555; border-radius: 4px;">
                                <option value="" disabled selected>Select Delivery Boy</option>
                                @foreach($delivery_boys as $boy)
                                    <option value="{{ $boy->id }}">{{ $boy->name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn-action">Assign Order</button>
                        </form>
                    @endif
                </div>
                @endforeach
            </div>

        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    
    <script>
        $(document).ready(function() {
            $('#ordersTable').DataTable({
                "pageLength": 10,
                "lengthMenu": [[10, 25, 50, -1], [10, 25, 50, "All"]],
                "order": [[0, 'asc']], 
                "autoWidth": false, /* Helps with responsiveness */
                "columnDefs": [
                    { "orderable": false, "targets": [5, 8] }
                ],
                "language": {
                    "search": "_INPUT_",
                    "searchPlaceholder": "Search orders...",
                    "paginate": {
                        "next": "→",
                        "previous": "←"
                    }
                }
            });
        });
    </script>

</body>
</html>