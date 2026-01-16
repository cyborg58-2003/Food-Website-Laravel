<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* --- 1. BASIC RESET --- */
        * { box-sizing: border-box; }
        body {
            margin: 0; padding: 0;
            font-family: 'Poppins', sans-serif;
            background-color: #f4f6f9;
            display: flex;
            min-height: 100vh;
        }

        /* --- 2. SIDEBAR STYLING --- */
        .sidebar {
            width: 250px; background-color: #2f3542; color: white;
            display: flex; flex-direction: column; position: fixed;
            height: 100%; top: 0; left: 0;
        }

        .brand {
            font-size: 20px; font-weight: bold; text-align: center; padding: 25px 0;
            border-bottom: 1px solid rgba(255,255,255,0.1); background-color: #ff4757;
        }

        .menu { list-style: none; padding: 0; margin-top: 20px; flex-grow: 1; }
        .menu li a {
            display: block; padding: 15px 25px; color: #dfe6e9; text-decoration: none;
            transition: 0.3s; border-left: 4px solid transparent; cursor: pointer; /* Pointer add kiya */
        }
        .menu li a:hover { background-color: rgba(255, 71, 87, 0.1); color: #ff4757; border-left-color: #ff4757; }

        .logout-box { padding: 20px; border-top: 1px solid rgba(255,255,255,0.1); }
        .btn-logout { width: 100%; padding: 12px; background-color: #ff4757; color: white; border: none; border-radius: 5px; font-weight: bold; cursor: pointer; }

        /* --- 3. MAIN CONTENT AREA --- */
        .main-content { margin-left: 250px; padding: 30px; width: 100%; }

        /* --- 4. TABS & CARDS --- */
        .tabs { margin-bottom: 25px; display: flex; gap: 12px; }
        .tab-btn { padding: 12px 24px; border: none; background-color: white; font-weight: 600; cursor: pointer; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05); transition: 0.3s; }
        .tab-btn.active { background-color: #ff4757; color: white; box-shadow: 0 4px 10px rgba(255, 71, 87, 0.3); }

        .earn-card {
            background: linear-gradient(135deg, #2ed573 0%, #7bed9f 100%);
            color: white; padding: 25px; border-radius: 12px; margin-bottom: 30px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 10px 20px rgba(46, 213, 115, 0.2);
        }

        .card { background: white; padding: 25px; margin-top: 20px; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); border-top: 4px solid #ff4757; transition: transform 0.3s; }
        .card:hover { transform: translateY(-3px); }
        .history-card { border-top: 4px solid #2ed573; }
        
        /* Profile Professional Styling */
        .profile-header {
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1526628953301-3e589a6a8b74?auto=format&fit=crop&w=800&q=80');
            background-size: cover; background-position: center; border-radius: 12px;
            height: 180px; position: relative; margin-bottom: 80px;
        }
        .profile-avatar-container {
            position: absolute; bottom: -60px; left: 50%; transform: translateX(-50%);
            border: 5px solid white; border-radius: 50%; background: #fff; width: 120px; height: 120px;
            display: flex; align-items: center; justify-content: center; font-size: 60px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        .profile-name-tag { text-align: center; margin-bottom: 30px; }
        .profile-name-tag h2 { margin: 0; color: #2f3542; font-size: 24px; }
        .role-badge { background: #ff4757; color: white; padding: 4px 15px; border-radius: 20px; font-size: 13px; font-weight: 600; }

        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 30px; }
        .stat-item { background: white; padding: 20px; border-radius: 12px; text-align: center; box-shadow: 0 2px 8px rgba(0,0,0,0.05); }
        .stat-value { display: block; font-size: 20px; font-weight: 700; color: #2f3542; }
        .stat-label { font-size: 12px; color: #777; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px; }

        .info-section h4 { border-bottom: 1px solid #eee; padding-bottom: 10px; margin-bottom: 15px; color: #2f3542; }
        .profile-row { display: flex; align-items: center; padding: 12px 0; }
        .profile-row i { font-size: 18px; width: 30px; color: #ff4757; }
        .label { color: #777; font-weight: 500; min-width: 120px; }
        .value { color: #333; font-weight: 600; }

        .btn-action { width: 100%; padding: 12px; margin-top: 15px; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; font-size: 14px; transition: 0.3s; }
        .btn-call { background-color: #f1f2f6; color: #2f3542; text-decoration: none; display: block; text-align: center; border: 1px solid #e1e2e6; }
        .btn-done { background-color: #2ed573; color: white; box-shadow: 0 4px 10px rgba(46, 213, 115, 0.2); }
        .btn-save { background-color: #ff4757; color: white; box-shadow: 0 4px 10px rgba(255, 71, 87, 0.2); }

        .form-input { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 8px; font-family: inherit; font-size: 14px; transition: 0.3s; }
        .form-input:focus { outline: none; border-color: #ff4757; box-shadow: 0 0 0 3px rgba(255, 71, 87, 0.1); }

        .hidden { display: none; }
        .alert-success { background: #d4edda; color: #155724; padding: 18px; margin-bottom: 25px; border-radius: 10px; border-left: 5px solid #2ed573; display: flex; align-items: center; gap: 10px; font-weight: 500; }

        @media (max-width: 768px) {
            body { flex-direction: column; }
            .sidebar { width: 100%; height: auto; position: relative; }
            .main-content { margin-left: 0; padding: 20px; }
            .menu { display: flex; overflow-x: auto; margin: 0; padding: 0 10px; }
            .menu li a { padding: 12px 15px; font-size: 13px; white-space: nowrap; }
            .stats-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="sidebar">
        <div class="brand">🚴 TastyDelivery</div>
        
        <ul class="menu">
            <li><a onclick="showTab('current')">📦 Current Tasks</a></li>
            <li><a onclick="showTab('history')">📜 Order History</a></li>
            <li><a onclick="showTab('profile')">👤 My Profile</a></li>
        </ul>

        <div class="logout-box">
            <form action="{{ url('/logout') }}" method="POST">
                @csrf
                <button class="btn-logout">Logout</button>
            </form>
        </div>
    </div>

    <div class="main-content">
        
        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        <div id="current-tab">
            <div class="earn-card">
                <div><small>Total Earnings</small><h1 style="margin:0;">${{ $total_earnings }}</h1></div>
                <div style="font-size: 40px;">💰</div>
            </div>

            <div class="tabs">
                <button class="tab-btn active" onclick="showTab('current')">Active Orders</button>
                <button class="tab-btn" onclick="showTab('history')">Completed</button>
            </div>

            <h3>Pending Deliveries</h3>
            @foreach($orders as $order)
                @if($order->delivery_status != 'Delivered')
                <div class="card">
                    <h3>{{ $order->name }}</h3>
                    <p>📍 {{ $order->address }}</p>
                    <p>🍔 {{ $order->foodname }} (x{{ $order->quantity }})</p>
                    <p style="color:red;">Collect Cash: ${{ $order->price * $order->quantity }}</p>
                    <!-- <a href="tel:{{ $order->phone }}" class="btn-action btn-call">📞 Call Customer</a> -->
                    <form action="{{ url('/complete_delivery') }}" method="POST">
                        @csrf
                        <input type="hidden" name="id" value="{{ $order->id }}">
                        <button class="btn-action btn-done" onclick="return confirm('Order Delivered?')">✅ Mark Delivered</button>
                    </form>
                </div>
                @endif
            @endforeach
        </div>

        <div id="history-tab" class="hidden">
            <div class="earn-card">
                <div><small>Total Earnings</small><h1 style="margin:0;">${{ $total_earnings }}</h1></div>
                <div style="font-size: 40px;">💰</div>
            </div>
            
            <div class="tabs">
                <button class="tab-btn" onclick="showTab('current')">Active Orders</button>
                <button class="tab-btn active" onclick="showTab('history')">Completed</button>
            </div>

            <h3>Delivery History</h3>
            @foreach($orders as $order)
                @if($order->delivery_status == 'Delivered')
                <div class="card history-card">
                    <h3>{{ $order->name }} (Done)</h3>
                    <p>📍 {{ $order->address }}</p>
                    <p>💰 Cash Collected: ${{ $order->price * $order->quantity }}</p>
                    <p style="color:green; font-weight:bold;">+ ${{ $order->delivery_fee }} Fee Earned</p>
                    <small>Time: {{ $order->updated_at->diffForHumans() }}</small>
                </div>
                @endif
            @endforeach
        </div>

        <div id="profile-tab" class="hidden">
            <div class="profile-header">
                <div class="profile-avatar-container">
                    <i class="fas fa-user-circle" style="color: #2f3542;"></i>
                </div>
            </div>

            <div class="profile-name-tag">
                <h2>{{ Auth::user()->name }}</h2>
                <span class="role-badge"><i class="fas fa-motorcycle"></i> Verified Delivery Partner</span>
            </div>

            <div class="stats-grid">
                @php
                    $completed_orders = $orders->where('delivery_status', 'Delivered')->count();
                    $today_earnings = $orders->where('delivery_status', 'Delivered')
                                            ->where('updated_at', '>=', now()->startOfDay())
                                            ->sum('delivery_fee');
                @endphp
                <div class="stat-item">
                    <span class="stat-value">${{ $today_earnings }}</span>
                    <span class="stat-label">Earned Today</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value">{{ $completed_orders }}</span>
                    <span class="stat-label">Total Orders</span>
                </div>
                <div class="stat-item">
                    <span class="stat-value">4.8 <i class="fas fa-star" style="color: #f1c40f; font-size: 14px;"></i></span>
                    <span class="stat-label">Driver Rating</span>
                </div>
            </div>

            <div class="card" style="border-top: none; margin-top: 0;">
                <div class="info-section">
                    <h4><i class="fas fa-info-circle"></i> Personal Information</h4>
                    <div class="profile-row">
                        <i class="fas fa-envelope"></i>
                        <span class="label">Email Address</span>
                        <span class="value">{{ Auth::user()->email }}</span>
                    </div>
                    <div class="profile-row">
                        <i class="fas fa-hashtag"></i>
                        <span class="label">Partner ID</span>
                        <span class="value">#TB-DEV-{{ Auth::user()->id }}</span>
                    </div>
                    <div class="profile-row">
                        <i class="fas fa-calendar-alt"></i>
                        <span class="label">Joining Date</span>
                        <span class="value">{{ Auth::user()->created_at->format('M d, Y') }}</span>
                    </div>
                    <div class="profile-row">
                        <i class="fas fa-wallet"></i>
                        <span class="label">Total Wallet Balance</span>
                        <span class="value" style="color: #2ed573;">${{ $total_earnings }}</span>
                    </div>
                    <div class="profile-row">
                        <i class="fas fa-check-circle"></i>
                        <span class="label">Account Status</span>
                        <span class="value" style="color: #2ed573;">Active & Online</span>
                    </div>
                </div>
                
                <!-- Edit button removed -->
            </div>
        </div>

        <!-- Edit profile tab removed -->

    </div>

    <script>
        function showTab(tabName) {
            // 1. Sab tabs ko chupa do
            document.getElementById('current-tab').classList.add('hidden');
            document.getElementById('history-tab').classList.add('hidden');
            document.getElementById('profile-tab').classList.add('hidden');
            // document.getElementById('edit-profile-tab').classList.add('hidden');
            
            // 2. Jo click kiya usse dikha do
            document.getElementById(tabName + '-tab').classList.remove('hidden');
        }
    </script>

</body>
</html>