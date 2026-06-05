<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Admin Dashboard - Parvin Maliha</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #050505;
            --surface: #0f0f12;
            --card: #16161e;
            --accent: #4169E1;
            --accent-glow: rgba(65, 105, 225, 0.3);
            --text: #ffffff;
            --text-muted: #8e8e93;
            --border: #22222a;
            --success: #32d74b;
            --warning: #ff9f0a;
            --error: #ff453a;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--bg);
            color: var(--text);
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar */
        aside {
            width: 300px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            padding: 2.5rem 1.5rem;
            z-index: 100;
        }

        .logo {
            font-size: 2rem;
            font-weight: 800;
            color: var(--accent);
            text-decoration: none;
            margin-bottom: 4rem;
            display: flex;
            align-items: center;
            gap: 12px;
            letter-spacing: -1px;
        }

        .nav-links { list-style: none; flex-grow: 1; }
        .nav-links li { margin-bottom: 0.8rem; }
        .nav-links a {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 1.2rem;
            color: var(--text-muted);
            text-decoration: none;
            border-radius: 16px;
            transition: 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .nav-links a:hover, .nav-links a.active {
            background: linear-gradient(135deg, var(--card), #1a1a24);
            color: var(--text);
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
            transform: translateX(10px);
        }
        .nav-links a i { font-size: 1.4rem; }

        /* Main Content */
        main {
            margin-left: 300px;
            flex-grow: 1;
            padding: 4rem;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4rem;
        }

        .admin-profile {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 1rem 1.5rem;
            background: var(--card);
            border-radius: 20px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 20px rgba(0,0,0,0.3);
        }

        /* Stats Component */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2rem;
            margin-bottom: 4rem;
        }

        .stat-card {
            background: var(--card);
            padding: 2.5rem;
            border-radius: 28px;
            border: 1px solid var(--border);
            transition: 0.5s;
            position: relative;
            overflow: hidden;
        }
        .stat-card:hover { 
            border-color: var(--accent); 
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0,0,0,0.6);
        }
        .stat-icon {
            width: 65px;
            height: 65px;
            background: linear-gradient(135deg, var(--accent), #2b499b);
            color: white;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 2rem;
            font-size: 1.8rem;
            box-shadow: 0 8px 25px var(--accent-glow);
        }
        .stat-value { font-size: 2.5rem; font-weight: 800; margin-bottom: 0.5rem; color: var(--text); }
        .stat-label { color: var(--text-muted); font-size: 1.1rem; font-weight: 500; font-variant: small-caps; }

        /* Modern Table */
        .table-section {
            background: var(--card);
            border-radius: 32px;
            border: 1px solid var(--border);
            padding: 3rem;
            box-shadow: 0 40px 100px rgba(0,0,0,0.4);
            margin-bottom: 3rem;
        }

        .section-title {
            font-size: 2rem;
            margin-bottom: 2.5rem;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .table-wrapper { overflow-x: auto; }
        table { width: 100%; border-collapse: separate; border-spacing: 0 10px; }
        th { text-align: left; padding: 1.5rem; color: var(--text-muted); font-weight: 700; font-size: 0.9rem; text-transform: uppercase; }
        td { background: var(--surface); padding: 1.8rem 1.5rem; vertical-align: middle; }
        td:first-child { border-top-left-radius: 20px; border-bottom-left-radius: 20px; }
        td:last-child { border-top-right-radius: 20px; border-bottom-right-radius: 20px; }

        .status-pill {
            padding: 0.6rem 1.4rem;
            border-radius: 40px;
            font-size: 0.8rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        .status-confirmed { background: rgba(50, 215, 75, 0.2); color: var(--success); border: 1px solid var(--success); }
        .status-pending { background: rgba(255, 159, 10, 0.2); color: var(--warning); border: 1px solid var(--warning); }
        .status-cancelled { background: rgba(255, 69, 58, 0.2); color: var(--error); border: 1px solid var(--error); }

        .user-secret-box {
            background: #1c1c24;
            padding: 0.5rem 1rem;
            border-radius: 12px;
            font-family: monospace;
            display: inline-block;
            margin-top: 0.5rem;
            border: 1px dashed #3a3a4a;
        }

        .logout-btn {
            color: var(--error);
            background: transparent;
            border: none;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .logout-btn:hover { opacity: 0.7; }
    </style>
</head>
<body>
    <aside>
        <a href="/" class="logo">
            <i class="fas fa-chess-queen"></i> VEMOS HQ
        </a>
        <ul class="nav-links">
            <li><a href="#" class="active"><i class="fas fa-layer-group"></i> Master Control</a></li>
            <li><a href="#"><i class="fas fa-gem"></i> Fleet Manager</a></li>
            <li><a href="#"><i class="fas fa-users-viewfinder"></i> User Surveillance</a></li>
            <li><a href="#"><i class="fas fa-chart-pie"></i> Global Analytics</a></li>
            <li><a href="#"><i class="fas fa-shield-alt"></i> Security Logs</a></li>
        </ul>
        <div class="admin-profile">
            <img src="https://ui-avatars.com/api/?name=Parvin+Maliha&background=4169E1&color=fff" alt="PM" style="width: 50px; height: 50px; border-radius: 15px;">
            <div style="flex-grow: 1;">
                <p style="font-weight: 800; font-size: 1rem;">Parvin Maliha</p>
                <p style="font-size: 0.75rem; color: var(--accent); font-weight: 700;">SUPER ADMIN</p>
            </div>
            <button class="logout-btn" onclick="logout()">
                <i class="fas fa-sign-out-alt"></i>
            </button>
        </div>
    </aside>

    <main>
        <div class="header">
            <div>
                <h1 style="font-size: 3.5rem; font-weight: 900; background: linear-gradient(to right, #fff, #888); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Global Command Center</h1>
                <p style="color: var(--text-muted); margin-top: 0.5rem; font-size: 1.2rem;">Complete authority over VEMOS premium operations.</p>
            </div>
            <button style="background: var(--accent); color: white; border: none; padding: 1.2rem 2.5rem; border-radius: 20px; font-weight: 800; box-shadow: 0 10px 30px var(--accent-glow); cursor: pointer; transition: 0.3s;">
                <i class="fas fa-plus"></i> NEW FLEET ADDITION
            </button>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon"><i class="fas fa-coins"></i></div>
                <div id="revenue-val" class="stat-value">$0</div>
                <div class="stat-label">Total Volume</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #ff9f0a, #cc7b00); box-shadow: 0 8px 25px rgba(255, 159, 10, 0.3);"><i class="fas fa-clock"></i></div>
                <div id="pending-val" class="stat-value">0</div>
                <div class="stat-label">Tasks Awaiting Review</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #32d74b, #208b31); box-shadow: 0 8px 25px rgba(50, 215, 75, 0.3);"><i class="fas fa-user-shield"></i></div>
                <div class="stat-value">1</div>
                <div class="stat-label">Active Master Admins</div>
            </div>
        </div>

        <div class="table-section">
            <div class="section-title"><i class="fas fa-terminal"></i> Surveillance Log (Bookings & Auth Info)</div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>RESERVATION & USER</th>
                            <th>AUTH SECRETS</th>
                            <th>PERIOD</th>
                            <th>STATUS</th>
                            <th>VALUATION</th>
                        </tr>
                    </thead>
                    <tbody id="master-table">
                        <!-- Loaded via JS -->
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <script>
        const REQUIRED_ADMIN = 'parvinmaliha26@gmail.com';
        const user = JSON.parse(localStorage.getItem('user'));
        
        if (!user || user.email !== REQUIRED_ADMIN) {
            window.location.href = '/'; 
        }

        window.addEventListener('DOMContentLoaded', initializeSystem);

        async function initializeSystem() {
            try {
                // Fetch Stats
                const statsReq = await fetch('/api/admin/stats');
                const stats = await statsReq.json();
                document.getElementById('revenue-val').innerText = '$' + stats.revenue.toLocaleString();
                document.getElementById('pending-val').innerText = stats.pending;

                // Fetch Global Bookings (Surveillance)
                const bookingsReq = await fetch('/api/admin/bookings');
                const bookings = await bookingsReq.json();
                
                const tableBody = document.getElementById('master-table');
                tableBody.innerHTML = '';

                bookings.forEach(b => {
                    tableBody.innerHTML += `
                        <tr>
                            <td>
                                <div style="font-weight: 800; font-size: 1.1rem; color: var(--accent);">#${b.id.toString().padStart(4, '0')} — ${b.user_name}</div>
                                <div style="font-size: 0.85rem; color: var(--text-muted);">${b.user_email}</div>
                            </td>
                            <td>
                                <div class="user-secret-box">
                                    <i class="fas fa-key" style="color: var(--warning); font-size: 0.8rem;"></i> 
                                    <span style="color: #fff;">${b.plain_password || '*********'}</span>
                                </div>
                            </td>
                            <td>
                                <div style="font-weight: 600;">${b.start_date}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">UNTIL ${b.end_date}</div>
                            </td>
                            <td><span class="status-pill status-${b.status}">${b.status}</span></td>
                            <td style="font-weight: 900; font-size: 1.2rem;">$${Math.round(b.total_price).toLocaleString()}</td>
                        </tr>
                    `;
                });

            } catch (error) { console.error("System Failure:", error); }
        }

        function logout() {
            localStorage.removeItem('user');
            window.location.href = '/login';
        }
    </script>
</body>
</html>