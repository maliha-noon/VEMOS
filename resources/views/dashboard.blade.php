<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - VEMOS</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;900&display=swap" rel="stylesheet">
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

        body { background-color: var(--bg); color: var(--text); min-height: 100vh; overflow-x: hidden; }

        /* Navigation */
        nav {
            position: fixed; top: 0; left: 0; width: 100%; padding: 1.5rem 8%;
            display: flex; justify-content: space-between; align-items: center;
            background: rgba(10, 10, 10, 0.85); backdrop-filter: blur(25px); 
            border-bottom: 1px solid var(--border); z-index: 1000;
        }
        .logo { font-size: 1.8rem; font-weight: 900; color: var(--accent); text-decoration: none; display: flex; align-items: center; gap: 10px; letter-spacing: -1px; }

        /* Layout */
        .container { max-width: 1300px; margin: 9rem auto 4rem; padding: 0 2rem; }

        .dashboard-header { margin-bottom: 5rem; }
        .dashboard-header h1 { font-size: 3.5rem; font-weight: 900; letter-spacing: -2px; margin-bottom: 1rem; }
        .dashboard-header p { color: var(--text-muted); font-size: 1.2rem; }

        /* Grid System */
        .dashboard-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 3rem; }

        .section-title { font-size: 2rem; font-weight: 800; margin-bottom: 2.5rem; display: flex; align-items: center; gap: 15px; }
        .section-title i { color: var(--accent); }

        /* Cards */
        .booking-card {
            background: linear-gradient(145deg, var(--card), #121218); border: 1px solid var(--border); border-radius: 28px;
            padding: 2.5rem; margin-bottom: 2rem; transition: 0.4s; position: relative; overflow: hidden;
            display: flex; justify-content: space-between; align-items: center;
        }
        .booking-card:hover { border-color: var(--accent); transform: scale(1.01); box-shadow: 0 20px 50px rgba(0,0,0,0.4); }
        
        .booking-info h3 { font-size: 1.8rem; font-weight: 700; margin-bottom: 1rem; }
        .meta-tags { display: flex; gap: 2rem; color: var(--text-muted); font-size: 0.95rem; }
        .meta-tags span { display: flex; align-items: center; gap: 8px; }
        .meta-tags i { color: var(--accent); }

        .status-badge {
            padding: 0.5rem 1.2rem; border-radius: 40px; font-size: 0.8rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1px; border: 1px solid transparent;
        }
        .status-confirmed { background: rgba(50, 215, 75, 0.1); color: var(--success); border-color: rgba(50, 215, 75, 0.2); }
        .status-pending { background: rgba(255, 159, 10, 0.1); color: var(--warning); border-color: rgba(255, 159, 10, 0.2); }
        .status-cancelled { background: rgba(255, 69, 58, 0.1); color: var(--error); border-color: rgba(255, 69, 58, 0.2); }

        /* Side Activity Feed */
        .activity-feed {
            background: var(--surface); border: 1px solid var(--border); border-radius: 32px;
            padding: 2.5rem; height: fit-content; position: sticky; top: 9rem;
        }
        .feed-item {
            padding: 1.2rem 0; border-bottom: 1px solid #1a1a24; display: flex; gap: 12px; align-items: center;
        }
        .feed-item:last-child { border-bottom: none; }
        .feed-avatar { width: 35px; height: 35px; border-radius: 10px; background: var(--card); display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: var(--accent); }

        /* Buttons */
        .reject-btn {
            background: rgba(255, 69, 58, 0.1); color: var(--error); border: 1px solid rgba(255, 69, 58, 0.3);
            padding: 0.8rem 1.5rem; border-radius: 15px; font-weight: 700; cursor: pointer; transition: 0.3s;
            margin-top: 1.5rem; display: inline-flex; align-items: center; gap: 10px;
        }
        .reject-btn:hover { background: var(--error); color: white; border-color: var(--error); }

        .btn-logout { background: transparent; color: var(--text-muted); border: 1px solid var(--border); padding: 0.6rem 1.5rem; border-radius: 12px; cursor: pointer; font-weight: 600; }
        .btn-logout:hover { color: var(--error); border-color: var(--error); }

        .btn-accent { background: var(--accent); color: white; border: none; padding: 0.8rem 1.5rem; border-radius: 12px; font-weight: 600; text-decoration: none; display: flex; align-items: center; gap: 8px; transition: 0.3s; }
        .btn-accent:hover { opacity: 0.9; transform: scale(1.05); }

        @keyframes fadeIn { from { opacity: 0; transform: translateY(20px); } to { opacity: 1; transform: translateY(0); } }
        .booking-card, .activity-feed { animation: fadeIn 0.8s cubic-bezier(0.19, 1, 0.22, 1) forwards; }
    </style>
</head>
<body>
    <nav>
        <a href="/" class="logo"><i class="fas fa-crown"></i> VEMOS</a>
        <div style="display: flex; gap: 2rem; align-items: center;">
            <a href="/booking" class="btn-accent"><i class="fas fa-plus"></i> NEW BOOKING</a>
            <button class="btn-logout" onclick="logout()">LOGOUT</button>
        </div>
    </nav>

    <div class="container">
        <header class="dashboard-header">
            <h1 id="welcome-name">Hello, Traveller</h1>
            <p>Your exclusive access to the world's finest vehicle fleet.</p>
        </header>

        <div class="dashboard-grid">
            <div class="main-column">
                <h2 class="section-title"><i class="fas fa-ticket-alt"></i> My Reservations</h2>
                <div id="my-bookings">
                    <!-- Loaded via JS -->
                </div>
            </div>

            <div class="side-column">
                <div class="activity-feed">
                    <h3 style="margin-bottom: 2rem; font-size: 1.5rem;"><i class="fas fa-broadcast-tower" style="color: var(--accent); font-size: 1rem;"></i> Live Activity</h3>
                    <div id="global-feed">
                        <!-- Loaded via JS -->
                    </div>
                    <p style="margin-top: 2rem; font-size: 0.8rem; color: var(--text-muted); text-align: center;">Displaying all system bookings as requested</p>
                </div>
            </div>
        </div>
    </div>

    <script>
        const user = JSON.parse(localStorage.getItem('user'));
        if (!user) window.location.href = '/login';
        
        // Strict Admin Redirection
        if (user.email === 'parvinmaliha26@gmail.com') {
            window.location.href = '/admin/dashboard';
        }

        document.getElementById('welcome-name').innerText = `Hello, ${user.name.split(' ')[0]}`;

        window.addEventListener('DOMContentLoaded', refreshDashboard);

        async function refreshDashboard() {
            try {
                const res = await fetch('/api/bookings');
                const all = await res.json();
                
                // 1. Render "My Bookings"
                const mySection = document.getElementById('my-bookings');
                const myItems = all.filter(b => b.user_email === user.email);
                
                mySection.innerHTML = myItems.length ? '' : '<p style="color: var(--text-muted); padding: 5rem; text-align: center;">No bookings yet. Start your journey today.</p>';
                
                myItems.forEach(b => {
                    mySection.innerHTML += `
                        <div class="booking-card">
                            <div class="booking-info">
                                <p style="color: var(--accent); font-weight: 800; font-size: 0.75rem; text-transform: uppercase;">Reservation #${b.id}</p>
                                <h3>${b.car_name || 'Vehicle Rental'}</h3>
                                <div class="meta-tags">
                                    <span><i class="far fa-calendar-alt"></i> ${b.start_date} → ${b.end_date}</span>
                                    <span><i class="fas fa-dollar-sign"></i> ${Math.round(b.total_price)}</span>
                                </div>
                                ${b.status !== 'cancelled' ? `
                                    <button class="reject-btn" onclick="rejectBooking(${b.id})">
                                        <i class="fas fa-times-circle"></i> REJECT BOOKING
                                    </button>
                                ` : ''}
                            </div>
                            <div class="status-badge status-${b.status}">${b.status}</div>
                        </div>
                    `;
                });

                // 2. Render "Global Feed"
                const feed = document.getElementById('global-feed');
                feed.innerHTML = '';
                all.slice(0, 10).forEach(b => {
                    feed.innerHTML += `
                        <div class="feed-item">
                            <div class="feed-avatar"><i class="fas fa-car"></i></div>
                            <div>
                                <p style="font-size: 0.9rem; font-weight: 600;">${b.user_name} booked a vehicle</p>
                                <p style="font-size: 0.75rem; color: var(--text-muted);">${b.status.toUpperCase()}</p>
                            </div>
                        </div>
                    `;
                });

            } catch (error) { console.error(error); }
        }

        async function rejectBooking(id) {
            if (!confirm("Are you sure you want to reject/cancel this booking?")) return;
            try {
                const res = await fetch(`/api/bookings/${id}/cancel`, { method: 'PUT' });
                const data = await res.json();
                alert(data.message);
                refreshDashboard();
            } catch (err) { alert("Failed to cancel booking."); }
        }

        function logout() {
            localStorage.removeItem('user');
            window.location.href = '/login';
        }
    </script>
</body>
</html>
