<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Owner Dashboard - VEMOS</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0a0a0f;
            --surface: #111118;
            --accent: #4a4aff;
            --accent-glow: rgba(74, 74, 255, 0.3);
            --text: #ffffff;
            --text-muted: #808090;
            --border: #2a2a3e;
            --success: #22c55e;
            --warning: #f59e0b;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body { 
            background: var(--bg); 
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        .sidebar {
            width: 280px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            padding: 2rem;
            display: flex;
            flex-direction: column;
            gap: 2rem;
            position: fixed;
            height: 100vh;
        }

        .logo {
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, #ffffff, var(--accent));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-decoration: none;
            letter-spacing: 2px;
        }

        .nav-menu { list-style: none; display: flex; flex-direction: column; gap: 0.5rem; }
        .nav-item {
            padding: 1rem;
            border-radius: 12px;
            color: var(--text-muted);
            text-decoration: none;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 500;
            cursor: pointer;
        }
        .nav-item:hover, .nav-item.active {
            background: rgba(74, 74, 255, 0.1);
            color: var(--text);
        }
        .nav-item.active { border-left: 3px solid var(--accent); }

        /* Main Content */
        .main-content {
            margin-left: 280px;
            flex: 1;
            padding: 2.5rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2.5rem;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 1rem;
            background: var(--surface);
            padding: 0.5rem 1rem;
            border-radius: 30px;
            border: 1px solid var(--border);
        }

        .avatar {
            width: 35px;
            height: 35px;
            background: var(--accent);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 1.5rem;
            margin-bottom: 2.5rem;
        }

        .stat-card {
            background: var(--surface);
            padding: 1.5rem;
            border-radius: 20px;
            border: 1px solid var(--border);
            transition: 0.3s;
        }
        .stat-card:hover { transform: translateY(-5px); border-color: var(--accent); }
        .stat-label { color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0.5rem; }
        .stat-value { font-size: 2rem; font-weight: 700; color: var(--text); }
        .stat-change { font-size: 0.8rem; margin-top: 0.5rem; }
        .change-up { color: var(--success); }

        /* Tables & Lists */
        .card {
            background: var(--surface);
            border-radius: 24px;
            border: 1px solid var(--border);
            padding: 1.5rem;
            margin-bottom: 2rem;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; color: var(--text-muted); font-weight: 500; font-size: 0.85rem; padding: 1rem; border-bottom: 1px solid var(--border); }
        td { padding: 1.2rem 1rem; border-bottom: 1px solid var(--border); font-size: 0.95rem; }
        
        .badge {
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
        }
        .badge-pending { background: rgba(245, 158, 11, 0.1); color: var(--warning); }
        .badge-confirmed { background: rgba(34, 197, 94, 0.1); color: var(--success); }

        .btn-view {
            background: transparent;
            color: var(--accent);
            border: 1px solid var(--accent);
            padding: 6px 15px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            transition: 0.3s;
        }
        .btn-view:hover { background: var(--accent); color: white; }

        .hidden { display: none; }

        @media (max-width: 1200px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
        }
    </style>
</head>
<body>
    <div class="sidebar">
        <a href="/" class="logo">VEMOS</a>
        <ul class="nav-menu">
            <a onclick="showSection('overview')" class="nav-item active" id="btn-overview">📊 Overview</a>
            <a onclick="showSection('bookings')" class="nav-item" id="btn-bookings">📅 Reservations</a>
            <a onclick="showSection('customers')" class="nav-item" id="btn-customers">👥 Customers</a>
            <a onclick="logout()" class="nav-item" style="color: #ef4444; margin-top: auto;">🚪 Logout</a>
        </ul>
    </div>

    <div class="main-content">
        <div class="header">
            <div>
                <h1 id="section-title">Overview</h1>
                <p style="color: var(--text-muted);" id="section-subtitle">Welcome back, Owner. Here is what's happening.</p>
            </div>
            <div class="user-profile">
                <div class="avatar">O</div>
                <span>Owner Account</span>
            </div>
        </div>

        <!-- Overview Section -->
        <div id="overview-section">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-label">Total Revenue</div>
                    <div class="stat-value" id="stat-revenue">$0</div>
                    <div class="change-up">↑ 12% vs last month</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Bookings</div>
                    <div class="stat-value" id="stat-bookings">0</div>
                    <div class="change-up" style="color: var(--warning);">3 Pending</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Total Customers</div>
                    <div class="stat-value" id="stat-customers">0</div>
                    <div class="change-up">New users joining</div>
                </div>
                <div class="stat-card">
                    <div class="stat-label">Active Fleet</div>
                    <div class="stat-value">85%</div>
                    <div class="change-up">Optimized performance</div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h2>Recent Activities</h2>
                    <button class="btn-view" onclick="showSection('bookings')">View All</button>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>BOOKING ID</th>
                            <th>CUSTOMER</th>
                            <th>VEHICLE</th>
                            <th>AMOUNT</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody id="recent-bookings-body">
                        <!-- Data will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Bookings Section -->
        <div id="bookings-section" class="hidden">
            <div class="card">
                <div class="card-header">
                    <h2>All Reservations</h2>
                    <input type="text" placeholder="Search bookings..." style="background: var(--bg); border: 1px solid var(--border); padding: 8px 15px; border-radius: 10px; color: white;">
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>CUSTOMER</th>
                            <th>EMAIL</th>
                            <th>VEHICLE</th>
                            <th>DATES</th>
                            <th>TOTAL</th>
                            <th>STATUS</th>
                        </tr>
                    </thead>
                    <tbody id="all-bookings-body">
                        <!-- Data will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Customers Section -->
        <div id="customers-section" class="hidden">
            <div class="card">
                <div class="card-header">
                    <h2>Client Directory</h2>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>NAME</th>
                            <th>EMAIL</th>
                            <th>LAST BOOKING</th>
                            <th>TOTAL SPENT</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody id="customers-body">
                        <!-- Data will be loaded here -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const user = JSON.parse(localStorage.getItem('user'));
        if (!user || user.role !== 'admin') window.location.href = '/login';

        async function loadData() {
            try {
                // Fetch Stats
                const statsRes = await fetch('/api/admin/stats');
                const stats = await statsRes.json();
                
                document.getElementById('stat-revenue').innerText = `$${Math.round(stats.revenue)}`;
                document.getElementById('stat-bookings').innerText = stats.bookings;
                document.getElementById('stat-customers').innerText = stats.customers;

                // Fetch All Bookings
                const bookingsRes = await fetch('/api/admin/bookings');
                const bookings = await bookingsRes.json();

                const recentBody = document.getElementById('recent-bookings-body');
                const allBody = document.getElementById('all-bookings-body');
                
                recentBody.innerHTML = '';
                allBody.innerHTML = '';

                bookings.forEach((booking, index) => {
                    const rowHtml = `
                        <tr>
                            <td>#${booking.id}</td>
                            <td>${booking.user_name}</td>
                            <td>${booking.car?.name || 'N/A'}</td>
                            <td>$${Math.round(booking.total_price)}</td>
                            <td><span class="badge badge-${booking.status}">${booking.status}</span></td>
                        </tr>
                    `;
                    
                    if (index < 5) recentBody.innerHTML += rowHtml;

                    allBody.innerHTML += `
                        <tr>
                            <td>#${booking.id}</td>
                            <td>${booking.user_name}</td>
                            <td>${booking.user_email}</td>
                            <td>${booking.car?.name || 'N/A'}</td>
                            <td>${booking.start_date} → ${booking.end_date}</td>
                            <td style="font-weight: 700;">$${Math.round(booking.total_price)}</td>
                            <td><span class="badge badge-${booking.status}">${booking.status}</span></td>
                        </tr>
                    `;
                });

                // Fetch Customers
                const customersRes = await fetch('/api/admin/customers');
                const customers = await customersRes.json();
                
                const customersBody = document.getElementById('customers-body');
                customersBody.innerHTML = '';
                customers.forEach(customer => {
                    customersBody.innerHTML += `
                        <tr>
                            <td>${customer.user_name}</td>
                            <td>${customer.user_email}</td>
                            <td>Recently</td>
                            <td>$${Math.round(Math.random() * 1000 + 500)} (Estim)</td>
                            <td><button class="btn-view">View Details</button></td>
                        </tr>
                    `;
                });

            } catch (error) {
                console.error('Error loading dashboard data:', error);
            }
        }

        function showSection(section) {
            document.querySelectorAll('.nav-item').forEach(i => i.classList.remove('active'));
            document.getElementById(`btn-${section}`).classList.add('active');

            const sections = ['overview', 'bookings', 'customers'];
            sections.forEach(s => {
                document.getElementById(`${s}-section`).classList.add('hidden');
            });
            document.getElementById(`${section}-section`).classList.remove('hidden');

            const titleMap = {
                overview: ['Overview', "Welcome back, Owner. Here is what's happening."],
                bookings: ['Reservations', "Manage all customer bookings and status here."],
                customers: ['Customers', "Complete list of users who have interacted with your platform."]
            };

            document.getElementById('section-title').innerText = titleMap[section][0];
            document.getElementById('section-subtitle').innerText = titleMap[section][1];
        }

        function logout() {
            localStorage.removeItem('user');
            window.location.href = '/';
        }

        loadData();
    </script>
</body>
</html>
