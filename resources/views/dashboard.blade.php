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
            --bg: #050508;
            --surface: #0c0c14;
            --card: #13131e;
            --card-alt: #191928;
            --accent: #6366f1;
            --accent-soft: rgba(99, 102, 241, 0.15);
            --accent-glow: rgba(99, 102, 241, 0.4);
            --accent2: #a78bfa;
            --text: #f1f1f6;
            --text-muted: #6b6b80;
            --border: #1e1e30;
            --success: #34d399;
            --warning: #fbbf24;
            --error: #f87171;
            --gradient: linear-gradient(135deg, #6366f1, #a78bfa, #818cf8);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }
        body { background-color: var(--bg); color: var(--text); min-height: 100vh; overflow-x: hidden; }

        /* Animated BG */
        body::before {
            content: '';
            position: fixed; top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle at 20% 50%, rgba(99,102,241,0.04) 0%, transparent 50%),
                        radial-gradient(circle at 80% 20%, rgba(167,139,250,0.03) 0%, transparent 50%),
                        radial-gradient(circle at 50% 80%, rgba(129,140,248,0.03) 0%, transparent 50%);
            animation: bgFloat 20s ease-in-out infinite;
            z-index: 0;
        }
        @keyframes bgFloat {
            0%, 100% { transform: translate(0, 0) rotate(0deg); }
            33% { transform: translate(30px, -30px) rotate(1deg); }
            66% { transform: translate(-20px, 20px) rotate(-1deg); }
        }

        /* Navigation */
        nav {
            position: fixed; top: 0; left: 0; width: 100%; padding: 1.2rem 6%;
            display: flex; justify-content: space-between; align-items: center;
            background: rgba(5, 5, 8, 0.8); backdrop-filter: blur(30px) saturate(1.8);
            border-bottom: 1px solid var(--border); z-index: 1000;
        }
        .logo {
            font-size: 1.6rem; font-weight: 900; text-decoration: none;
            display: flex; align-items: center; gap: 10px;
            background: var(--gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .nav-actions { display: flex; gap: 1rem; align-items: center; }
        .btn-nav {
            padding: 0.6rem 1.4rem; border-radius: 12px; font-weight: 600; font-size: 0.85rem;
            cursor: pointer; transition: all 0.3s; text-decoration: none; display: flex; align-items: center; gap: 8px;
        }
        .btn-book { background: var(--accent); color: white; border: none; }
        .btn-book:hover { transform: translateY(-2px); box-shadow: 0 8px 25px var(--accent-glow); }
        .btn-logout { background: transparent; color: var(--text-muted); border: 1px solid var(--border); }
        .btn-logout:hover { color: var(--error); border-color: var(--error); }

        /* Layout */
        .container { max-width: 1400px; margin: 7rem auto 4rem; padding: 0 2rem; position: relative; z-index: 1; }

        /* Hero Header */
        .hero-header {
            text-align: center; margin-bottom: 4rem; padding: 3rem 0;
        }
        .hero-header .greeting {
            font-size: 1rem; text-transform: uppercase; letter-spacing: 4px; color: var(--accent2);
            margin-bottom: 1rem; font-weight: 600;
        }
        .hero-header h1 {
            font-size: 3.5rem; font-weight: 900; letter-spacing: -2px; margin-bottom: 0.8rem;
            background: var(--gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .hero-header p { color: var(--text-muted); font-size: 1.15rem; max-width: 600px; margin: 0 auto; }

        /* Stat Cards */
        .stats-row {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-bottom: 3rem;
        }
        .stat-card {
            background: var(--card); border: 1px solid var(--border); border-radius: 20px;
            padding: 1.8rem; position: relative; overflow: hidden; transition: all 0.4s;
        }
        .stat-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 3px;
            background: var(--gradient); opacity: 0; transition: opacity 0.4s;
        }
        .stat-card:hover { transform: translateY(-5px); border-color: rgba(99,102,241,0.3); }
        .stat-card:hover::before { opacity: 1; }
        .stat-icon {
            width: 50px; height: 50px; border-radius: 14px; display: flex; align-items: center; justify-content: center;
            font-size: 1.2rem; margin-bottom: 1.2rem;
        }
        .stat-icon.purple { background: var(--accent-soft); color: var(--accent); }
        .stat-icon.green { background: rgba(52,211,153,0.12); color: var(--success); }
        .stat-icon.yellow { background: rgba(251,191,36,0.12); color: var(--warning); }
        .stat-icon.red { background: rgba(248,113,113,0.12); color: var(--error); }
        .stat-value { font-size: 2rem; font-weight: 800; margin-bottom: 0.3rem; }
        .stat-label { color: var(--text-muted); font-size: 0.85rem; font-weight: 500; }

        /* Tab Navigation */
        .tab-bar {
            display: flex; gap: 0.5rem; margin-bottom: 2.5rem; padding: 0.4rem;
            background: var(--card); border-radius: 16px; border: 1px solid var(--border);
            width: fit-content;
        }
        .tab-btn {
            padding: 0.7rem 1.5rem; border-radius: 12px; border: none; cursor: pointer;
            font-weight: 600; font-size: 0.9rem; transition: all 0.3s; color: var(--text-muted); background: transparent;
            display: flex; align-items: center; gap: 8px;
        }
        .tab-btn.active { background: var(--accent); color: white; box-shadow: 0 4px 15px var(--accent-glow); }
        .tab-btn:hover:not(.active) { color: var(--text); background: var(--card-alt); }

        .tab-content { display: none; animation: fadeSlide 0.5s ease; }
        .tab-content.active { display: block; }

        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Main Grid */
        .main-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 2rem; }

        /* Section Title */
        .section-title {
            font-size: 1.5rem; font-weight: 800; margin-bottom: 2rem;
            display: flex; align-items: center; gap: 12px;
        }
        .section-title i { color: var(--accent); }

        /* Booking Cards */
        .booking-card {
            background: var(--card); border: 1px solid var(--border); border-radius: 20px;
            padding: 2rem; margin-bottom: 1.5rem; transition: all 0.4s; position: relative; overflow: hidden;
            display: flex; justify-content: space-between; align-items: center;
        }
        .booking-card::after {
            content: ''; position: absolute; top: 0; left: 0; width: 4px; height: 100%;
            background: var(--gradient); opacity: 0; transition: 0.4s;
        }
        .booking-card:hover { border-color: rgba(99,102,241,0.3); transform: translateX(5px); }
        .booking-card:hover::after { opacity: 1; }

        .booking-info h3 { font-size: 1.4rem; font-weight: 700; margin-bottom: 0.8rem; }
        .res-id { color: var(--accent2); font-weight: 800; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 0.5rem; }
        .meta-tags { display: flex; gap: 1.5rem; color: var(--text-muted); font-size: 0.9rem; flex-wrap: wrap; }
        .meta-tags span { display: flex; align-items: center; gap: 6px; }
        .meta-tags i { color: var(--accent); font-size: 0.8rem; }

        .status-badge {
            padding: 0.45rem 1rem; border-radius: 30px; font-size: 0.75rem; font-weight: 800;
            text-transform: uppercase; letter-spacing: 1px; white-space: nowrap;
        }
        .status-confirmed { background: rgba(52,211,153,0.1); color: var(--success); border: 1px solid rgba(52,211,153,0.2); }
        .status-pending { background: rgba(251,191,36,0.1); color: var(--warning); border: 1px solid rgba(251,191,36,0.2); }
        .status-cancelled { background: rgba(248,113,113,0.1); color: var(--error); border: 1px solid rgba(248,113,113,0.2); }

        .reject-btn {
            background: rgba(248,113,113,0.08); color: var(--error); border: 1px solid rgba(248,113,113,0.2);
            padding: 0.5rem 1.2rem; border-radius: 12px; font-weight: 700; cursor: pointer; transition: 0.3s;
            margin-top: 1rem; display: inline-flex; align-items: center; gap: 8px; font-size: 0.8rem;
        }
        .reject-btn:hover { background: var(--error); color: white; border-color: var(--error); }

        /* Activity Feed */
        .activity-feed {
            background: var(--card); border: 1px solid var(--border); border-radius: 24px;
            padding: 2rem; height: fit-content; position: sticky; top: 7rem;
        }
        .feed-header { font-size: 1.2rem; font-weight: 700; margin-bottom: 1.5rem; display: flex; align-items: center; gap: 10px; }
        .feed-header .pulse { width: 8px; height: 8px; border-radius: 50%; background: var(--success); animation: pulse 2s infinite; }
        @keyframes pulse { 0%, 100% { opacity: 1; } 50% { opacity: 0.4; } }

        .feed-item {
            padding: 1rem 0; border-bottom: 1px solid rgba(30,30,48,0.8);
            display: flex; gap: 12px; align-items: center;
        }
        .feed-item:last-child { border-bottom: none; }
        .feed-avatar {
            width: 36px; height: 36px; border-radius: 10px; background: var(--accent-soft);
            display: flex; align-items: center; justify-content: center; font-size: 0.8rem; color: var(--accent); flex-shrink: 0;
        }

        /* ── PROFILE / SETTINGS TAB ── */
        .profile-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 2rem; }

        .profile-card {
            background: var(--card); border: 1px solid var(--border); border-radius: 24px;
            padding: 2.5rem; position: relative; overflow: hidden;
        }
        .profile-card::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; height: 4px;
            background: var(--gradient);
        }
        .profile-card h3 {
            font-size: 1.3rem; font-weight: 700; margin-bottom: 2rem;
            display: flex; align-items: center; gap: 10px;
        }
        .profile-card h3 i { color: var(--accent); }

        .info-row {
            display: flex; justify-content: space-between; align-items: center;
            padding: 1.2rem 0; border-bottom: 1px solid var(--border);
        }
        .info-row:last-child { border-bottom: none; }
        .info-label { color: var(--text-muted); font-size: 0.85rem; font-weight: 500; display: flex; align-items: center; gap: 8px; }
        .info-label i { color: var(--accent); font-size: 0.8rem; }
        .info-value { font-weight: 600; font-size: 0.95rem; color: var(--text); }
        .info-value.masked { color: var(--text-muted); letter-spacing: 3px; }

        .form-group { margin-bottom: 1.5rem; }
        .form-group label {
            display: block; margin-bottom: 0.5rem; font-size: 0.85rem;
            color: var(--text-muted); font-weight: 500;
        }
        .form-input {
            width: 100%; padding: 0.9rem 1.2rem; background: var(--bg); border: 1px solid var(--border);
            border-radius: 14px; color: var(--text); font-size: 0.95rem; outline: none; transition: 0.3s;
            font-family: 'Outfit', sans-serif;
        }
        .form-input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-soft); }

        .btn-save {
            width: 100%; padding: 1rem; border: none; border-radius: 14px; cursor: pointer;
            font-weight: 700; font-size: 0.95rem; transition: all 0.3s;
            background: var(--gradient); color: white;
        }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 10px 30px var(--accent-glow); }

        .success-msg, .error-msg {
            padding: 0.8rem 1.2rem; border-radius: 12px; font-size: 0.85rem;
            font-weight: 600; margin-bottom: 1.5rem; display: none;
        }
        .success-msg { background: rgba(52,211,153,0.1); color: var(--success); border: 1px solid rgba(52,211,153,0.2); }
        .error-msg { background: rgba(248,113,113,0.1); color: var(--error); border: 1px solid rgba(248,113,113,0.2); }

        /* Avatar */
        .avatar-section { text-align: center; margin-bottom: 2rem; }
        .avatar-circle {
            width: 90px; height: 90px; border-radius: 50%; margin: 0 auto 1rem;
            background: var(--gradient); display: flex; align-items: center; justify-content: center;
            font-size: 2.2rem; font-weight: 900; color: white; box-shadow: 0 10px 30px var(--accent-glow);
        }
        .avatar-name { font-size: 1.2rem; font-weight: 700; }
        .avatar-role {
            display: inline-block; margin-top: 0.5rem; padding: 0.3rem 1rem; border-radius: 20px;
            font-size: 0.75rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px;
            background: var(--accent-soft); color: var(--accent);
        }

        .empty-state {
            text-align: center; padding: 4rem 2rem; color: var(--text-muted);
        }
        .empty-state i { font-size: 3rem; margin-bottom: 1rem; color: var(--accent); opacity: 0.3; }
        .empty-state p { font-size: 1.1rem; }

        @media (max-width: 1024px) {
            .stats-row { grid-template-columns: repeat(2, 1fr); }
            .main-grid, .profile-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 640px) {
            .stats-row { grid-template-columns: 1fr; }
            .hero-header h1 { font-size: 2.2rem; }
            .tab-bar { flex-wrap: wrap; width: 100%; }
        }
    </style>
</head>
<body>
    <nav>
        <a href="/" class="logo"><i class="fas fa-crown"></i> VEMOS</a>
        <div class="nav-actions">
            <a href="/booking" class="btn-nav btn-book"><i class="fas fa-plus"></i> Book Now</a>
            <button class="btn-nav btn-logout" onclick="logout()"><i class="fas fa-sign-out-alt"></i> Logout</button>
        </div>
    </nav>

    <div class="container">
        <!-- Hero -->
        <header class="hero-header">
            <p class="greeting">Welcome back</p>
            <h1 id="welcome-name">Hello, Traveller</h1>
            <p>Your exclusive command center for premium vehicle rentals.</p>
        </header>

        <!-- Stats -->
        <div class="stats-row" id="stats-row">
            <div class="stat-card">
                <div class="stat-icon purple"><i class="fas fa-ticket-alt"></i></div>
                <div class="stat-value" id="stat-total">0</div>
                <div class="stat-label">Total Bookings</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon green"><i class="fas fa-check-circle"></i></div>
                <div class="stat-value" id="stat-confirmed">0</div>
                <div class="stat-label">Confirmed</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon yellow"><i class="fas fa-clock"></i></div>
                <div class="stat-value" id="stat-pending">0</div>
                <div class="stat-label">Pending</div>
            </div>
            <div class="stat-card">
                <div class="stat-icon red"><i class="fas fa-dollar-sign"></i></div>
                <div class="stat-value" id="stat-spent">$0</div>
                <div class="stat-label">Total Spent</div>
            </div>
        </div>

        <!-- Tabs -->
        <div class="tab-bar">
            <button class="tab-btn active" onclick="switchTab('bookings')"><i class="fas fa-ticket-alt"></i> My Bookings</button>
            <button class="tab-btn" onclick="switchTab('profile')"><i class="fas fa-user-circle"></i> My Profile</button>
            <button class="tab-btn" onclick="switchTab('settings')"><i class="fas fa-cog"></i> Settings</button>
        </div>

        <!-- TAB: Bookings -->
        <div class="tab-content active" id="tab-bookings">
            <div class="main-grid">
                <div class="main-column">
                    <h2 class="section-title"><i class="fas fa-car-side"></i> My Reservations</h2>
                    <div id="my-bookings"></div>
                </div>
                <div class="side-column">
                    <div class="activity-feed">
                        <div class="feed-header"><span class="pulse"></span> Live Activity</div>
                        <div id="global-feed"></div>
                        <p style="margin-top: 1.5rem; font-size: 0.75rem; color: var(--text-muted); text-align: center;">Real-time booking feed</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB: Profile -->
        <div class="tab-content" id="tab-profile">
            <div class="profile-grid">
                <!-- Profile Overview -->
                <div class="profile-card">
                    <div class="avatar-section">
                        <div class="avatar-circle" id="avatar-initial">?</div>
                        <div class="avatar-name" id="profile-name">Loading...</div>
                        <span class="avatar-role" id="profile-role">member</span>
                    </div>
                    <h3><i class="fas fa-id-card"></i> Account Information</h3>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-envelope"></i> Email</span>
                        <span class="info-value" id="profile-email">—</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-phone"></i> Phone</span>
                        <span class="info-value" id="profile-phone">—</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-lock"></i> Password</span>
                        <span class="info-value masked" id="profile-password">••••••••</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-calendar-alt"></i> Member Since</span>
                        <span class="info-value" id="profile-since">—</span>
                    </div>
                    <div class="info-row">
                        <span class="info-label"><i class="fas fa-envelope-open"></i> Recovery Email</span>
                        <span class="info-value" id="profile-recovery">—</span>
                    </div>
                </div>

                <!-- Security Log -->
                <div class="profile-card">
                    <h3><i class="fas fa-shield-alt"></i> Security Overview</h3>
                    <div style="text-align: center; padding: 2rem 0;">
                        <div style="width: 80px; height: 80px; border-radius: 50%; background: rgba(52,211,153,0.1); display: flex; align-items: center; justify-content: center; margin: 0 auto 1rem;">
                            <i class="fas fa-check-shield" style="font-size: 2rem; color: var(--success);"></i>
                        </div>
                        <h4 style="margin-bottom: 0.5rem;">Account Secure</h4>
                        <p style="color: var(--text-muted); font-size: 0.9rem;">Your account is protected with a strong password.</p>
                    </div>
                    <div style="background: var(--bg); border-radius: 16px; padding: 1.5rem; margin-top: 1rem;">
                        <div style="display: flex; justify-content: space-between; margin-bottom: 1rem;">
                            <span style="color: var(--text-muted); font-size: 0.85rem;">Password Strength</span>
                            <span style="color: var(--success); font-size: 0.85rem; font-weight: 700;">Strong</span>
                        </div>
                        <div style="height: 6px; background: var(--border); border-radius: 6px; overflow: hidden;">
                            <div style="height: 100%; width: 85%; background: var(--gradient); border-radius: 6px;"></div>
                        </div>
                    </div>
                    <div style="margin-top: 2rem;">
                        <h4 style="margin-bottom: 1rem; font-size: 0.95rem;"><i class="fas fa-history" style="color: var(--accent); margin-right: 8px;"></i> Recent Activity</h4>
                        <div style="font-size: 0.85rem; color: var(--text-muted);">
                            <div style="padding: 0.8rem 0; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-sign-in-alt" style="color: var(--success);"></i> Last login: <span style="color: var(--text);">Just now</span>
                            </div>
                            <div style="padding: 0.8rem 0; display: flex; align-items: center; gap: 10px;">
                                <i class="fas fa-key" style="color: var(--warning);"></i> Password changed: <span style="color: var(--text);">Never</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TAB: Settings -->
        <div class="tab-content" id="tab-settings">
            <div class="profile-grid">
                <!-- Change Email -->
                <div class="profile-card">
                    <h3><i class="fas fa-envelope"></i> Change Email</h3>
                    <div id="email-success" class="success-msg"></div>
                    <div id="email-error" class="error-msg"></div>
                    <form id="email-form">
                        <div class="form-group">
                            <label>Current Email</label>
                            <input type="email" class="form-input" id="set-current-email" readonly>
                        </div>
                        <div class="form-group">
                            <label>New Email Address</label>
                            <input type="email" class="form-input" id="set-new-email" placeholder="new@example.com" required>
                        </div>
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" class="form-input" id="set-email-pass" placeholder="Enter current password" required>
                        </div>
                        <button type="submit" class="btn-save"><i class="fas fa-save"></i> Update Email</button>
                    </form>
                </div>

                <!-- Change Password -->
                <div class="profile-card">
                    <h3><i class="fas fa-lock"></i> Change Password</h3>
                    <div id="pass-success" class="success-msg"></div>
                    <div id="pass-error" class="error-msg"></div>
                    <form id="password-form">
                        <div class="form-group">
                            <label>Current Password</label>
                            <input type="password" class="form-input" id="set-current-pass" placeholder="••••••••" required>
                        </div>
                        <div class="form-group">
                            <label>New Password</label>
                            <input type="password" class="form-input" id="set-new-pass" placeholder="Minimum 8 characters" required minlength="8">
                        </div>
                        <div class="form-group">
                            <label>Confirm New Password</label>
                            <input type="password" class="form-input" id="set-confirm-pass" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn-save"><i class="fas fa-key"></i> Update Password</button>
                    </form>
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

        // ── Tab Switching ──
        function switchTab(name) {
            document.querySelectorAll('.tab-content').forEach(t => t.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
            document.getElementById('tab-' + name).classList.add('active');
            event.currentTarget.classList.add('active');

            if (name === 'profile' || name === 'settings') loadProfile();
        }

        // ── Load Profile Data ──
        async function loadProfile() {
            try {
                const res = await fetch(`/api/profile?email=${encodeURIComponent(user.email)}`);
                const data = await res.json();
                if (res.ok) {
                    document.getElementById('avatar-initial').textContent = data.name.charAt(0).toUpperCase();
                    document.getElementById('profile-name').textContent = data.name;
                    document.getElementById('profile-role').textContent = data.role === 'admin' ? 'Administrator' : 'Premium Member';
                    document.getElementById('profile-email').textContent = data.email;
                    document.getElementById('profile-phone').textContent = data.phone || 'Not set';
                    document.getElementById('profile-password').textContent = data.plain_password ? '•'.repeat(data.plain_password.length) : '••••••••';
                    document.getElementById('profile-recovery').textContent = data.recovery_email || 'Not set';
                    document.getElementById('profile-since').textContent = new Date(data.created_at).toLocaleDateString('en-US', { year: 'numeric', month: 'long', day: 'numeric' });

                    // Fill settings forms
                    document.getElementById('set-current-email').value = data.email;
                }
            } catch (e) { console.error(e); }
        }

        // ── Dashboard Data ──
        window.addEventListener('DOMContentLoaded', refreshDashboard);

        async function refreshDashboard() {
            try {
                const res = await fetch('/api/bookings');
                const all = await res.json();

                const myItems = all.filter(b => b.user_email === user.email);

                // Stats
                document.getElementById('stat-total').textContent = myItems.length;
                document.getElementById('stat-confirmed').textContent = myItems.filter(b => b.status === 'confirmed').length;
                document.getElementById('stat-pending').textContent = myItems.filter(b => b.status === 'pending').length;
                const totalSpent = myItems.reduce((s, b) => s + parseFloat(b.total_price || 0), 0);
                document.getElementById('stat-spent').textContent = '$' + Math.round(totalSpent).toLocaleString();

                // My Bookings
                const mySection = document.getElementById('my-bookings');
                if (myItems.length === 0) {
                    mySection.innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-car"></i>
                            <p>No bookings yet. Start your journey today.</p>
                        </div>`;
                } else {
                    mySection.innerHTML = '';
                    myItems.forEach(b => {
                        mySection.innerHTML += `
                            <div class="booking-card">
                                <div class="booking-info">
                                    <p class="res-id">Reservation #${b.id}</p>
                                    <h3>${b.car_name || 'Vehicle Rental'}</h3>
                                    <div class="meta-tags">
                                        <span><i class="far fa-calendar-alt"></i> ${b.start_date} → ${b.end_date}</span>
                                        <span><i class="fas fa-dollar-sign"></i> ${Math.round(b.total_price)}</span>
                                    </div>
                                    ${b.status !== 'cancelled' ? `
                                        <button class="reject-btn" onclick="rejectBooking(${b.id})">
                                            <i class="fas fa-times-circle"></i> Cancel Booking
                                        </button>
                                    ` : ''}
                                </div>
                                <div class="status-badge status-${b.status}">${b.status}</div>
                            </div>`;
                    });
                }

                // Global Feed
                const feed = document.getElementById('global-feed');
                feed.innerHTML = '';
                all.slice(0, 8).forEach(b => {
                    feed.innerHTML += `
                        <div class="feed-item">
                            <div class="feed-avatar"><i class="fas fa-car"></i></div>
                            <div>
                                <p style="font-size: 0.85rem; font-weight: 600;">${b.user_name} booked a vehicle</p>
                                <p style="font-size: 0.7rem; color: var(--text-muted);">${b.status.toUpperCase()}</p>
                            </div>
                        </div>`;
                });

            } catch (error) { console.error(error); }
        }

        async function rejectBooking(id) {
            if (!confirm("Are you sure you want to cancel this booking?")) return;
            try {
                const res = await fetch(`/api/bookings/${id}/cancel`, { method: 'PUT' });
                const data = await res.json();
                alert(data.message);
                refreshDashboard();
            } catch (err) { alert("Failed to cancel booking."); }
        }

        // ── Email Update ──
        document.getElementById('email-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const successEl = document.getElementById('email-success');
            const errorEl = document.getElementById('email-error');
            successEl.style.display = 'none';
            errorEl.style.display = 'none';

            try {
                const res = await fetch('/api/profile/update', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        current_email: user.email,
                        new_email: document.getElementById('set-new-email').value,
                        current_password: document.getElementById('set-email-pass').value,
                    })
                });
                const data = await res.json();
                if (res.ok) {
                    user.email = document.getElementById('set-new-email').value;
                    localStorage.setItem('user', JSON.stringify(user));
                    successEl.textContent = data.message;
                    successEl.style.display = 'block';
                    loadProfile();
                } else {
                    errorEl.textContent = data.message;
                    errorEl.style.display = 'block';
                }
            } catch (err) {
                errorEl.textContent = 'Something went wrong.';
                errorEl.style.display = 'block';
            }
        });

        // ── Password Update ──
        document.getElementById('password-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const successEl = document.getElementById('pass-success');
            const errorEl = document.getElementById('pass-error');
            successEl.style.display = 'none';
            errorEl.style.display = 'none';

            const newPass = document.getElementById('set-new-pass').value;
            const confirmPass = document.getElementById('set-confirm-pass').value;

            if (newPass !== confirmPass) {
                errorEl.textContent = 'New passwords do not match.';
                errorEl.style.display = 'block';
                return;
            }

            try {
                const res = await fetch('/api/profile/update', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        current_email: user.email,
                        current_password: document.getElementById('set-current-pass').value,
                        new_password: newPass,
                    })
                });
                const data = await res.json();
                if (res.ok) {
                    successEl.textContent = data.message;
                    successEl.style.display = 'block';
                    document.getElementById('password-form').reset();
                    loadProfile();
                } else {
                    errorEl.textContent = data.message;
                    errorEl.style.display = 'block';
                }
            } catch (err) {
                errorEl.textContent = 'Something went wrong.';
                errorEl.style.display = 'block';
            }
        });

        function logout() {
            localStorage.removeItem('user');
            window.location.href = '/login';
        }
    </script>
</body>
</html>
