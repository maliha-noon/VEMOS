<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - Vemos</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #050508;
            --surface: #0c0c14;
            --card: #13131e;
            --accent: #6366f1;
            --accent-hover: #4f46e5;
            --accent-soft: rgba(99, 102, 241, 0.15);
            --accent-glow: rgba(99, 102, 241, 0.4);
            --text: #f1f1f6;
            --text-muted: #6b6b80;
            --border: #1e1e30;
            --gradient: linear-gradient(135deg, #6366f1, #a78bfa, #818cf8);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--bg); color: var(--text); min-height: 100vh;
            display: flex; justify-content: center; align-items: center;
            background: radial-gradient(circle at 30% 30%, rgba(99,102,241,0.06) 0%, var(--bg) 50%),
                        radial-gradient(circle at 70% 70%, rgba(167,139,250,0.04) 0%, var(--bg) 50%);
        }

        .register-wrapper {
            display: flex; width: 100%; max-width: 1000px; margin: 2rem;
            background: var(--card); border-radius: 28px; border: 1px solid var(--border);
            box-shadow: 0 30px 80px rgba(0,0,0,0.5); overflow: hidden;
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Left Panel – Decorative */
        .register-banner {
            flex: 1; padding: 3rem; display: flex; flex-direction: column; justify-content: center;
            background: linear-gradient(145deg, #0f0f1a, #13131e);
            position: relative; overflow: hidden;
        }
        .register-banner::before {
            content: ''; position: absolute; top: -50%; left: -50%; width: 200%; height: 200%;
            background: radial-gradient(circle at 50% 50%, rgba(99,102,241,0.08) 0%, transparent 60%);
            animation: floatGlow 15s ease-in-out infinite;
        }
        @keyframes floatGlow {
            0%, 100% { transform: translate(0, 0); }
            50% { transform: translate(30px, -30px); }
        }
        .register-banner .brand {
            font-size: 2.5rem; font-weight: 900; margin-bottom: 1rem; position: relative;
            background: var(--gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .register-banner p {
            color: var(--text-muted); font-size: 1.05rem; line-height: 1.7; position: relative;
        }
        .banner-features {
            margin-top: 2.5rem; position: relative;
        }
        .banner-features .feat {
            display: flex; align-items: center; gap: 12px; padding: 0.8rem 0;
            color: var(--text-muted); font-size: 0.95rem;
        }
        .feat i {
            width: 35px; height: 35px; border-radius: 10px; background: var(--accent-soft);
            display: flex; align-items: center; justify-content: center; color: var(--accent); font-size: 0.85rem;
        }

        /* Right Panel – Form */
        .register-form-panel {
            flex: 1; padding: 3rem; display: flex; flex-direction: column; justify-content: center;
        }

        .logo {
            font-size: 1.5rem; font-weight: 900; letter-spacing: 2px; text-align: center;
            margin-bottom: 1.5rem; text-decoration: none; display: block;
            background: var(--gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        h2 { font-size: 1.8rem; margin-bottom: 0.3rem; text-align: center; font-weight: 800; }
        p.subtitle { color: var(--text-muted); text-align: center; margin-bottom: 2rem; font-size: 0.9rem; }

        .form-group { margin-bottom: 1.1rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }

        label { display: block; margin-bottom: 0.4rem; font-size: 0.8rem; color: var(--text-muted); font-weight: 500; }

        input {
            width: 100%; padding: 0.75rem 1rem; background: var(--bg); border: 1px solid var(--border);
            border-radius: 12px; color: white; font-size: 0.9rem; transition: 0.3s; outline: none;
            font-family: 'Outfit', sans-serif;
        }
        input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-soft); }
        input::placeholder { color: #3a3a50; }

        .phone-input-group {
            display: flex; gap: 0.5rem;
        }
        .phone-prefix {
            width: 70px; padding: 0.75rem; background: var(--bg); border: 1px solid var(--border);
            border-radius: 12px; color: var(--text-muted); font-size: 0.9rem; text-align: center;
            font-family: 'Outfit', sans-serif;
        }

        .btn-primary {
            width: 100%; padding: 0.9rem; border: none; border-radius: 14px;
            font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: 0.3s; margin-top: 0.8rem;
            background: var(--gradient); color: white;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 30px var(--accent-glow); }

        .footer-text { margin-top: 1.5rem; text-align: center; font-size: 0.85rem; color: var(--text-muted); }
        .footer-text a { color: var(--accent); text-decoration: none; font-weight: 600; }
        .footer-text a:hover { text-decoration: underline; }

        .error-message {
            background: rgba(248, 113, 113, 0.1); color: #f87171; padding: 0.7rem 1rem;
            border-radius: 12px; margin-bottom: 1.2rem; font-size: 0.8rem; display: none;
            border: 1px solid rgba(248,113,113,0.2);
        }

        .divider {
            display: flex; align-items: center; gap: 1rem; margin: 1.2rem 0; color: var(--text-muted); font-size: 0.8rem;
        }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }

        @media (max-width: 768px) {
            .register-wrapper { flex-direction: column; margin: 1rem; }
            .register-banner { display: none; }
            .form-row { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="register-wrapper">
        <!-- Left Banner -->
        <div class="register-banner">
            <div class="brand"><i class="fas fa-crown"></i> VEMOS</div>
            <p>Join the world's most exclusive luxury car rental platform. Premium vehicles, premium experience.</p>
            <div class="banner-features">
                <div class="feat"><i class="fas fa-car-side"></i> Access to 15+ luxury vehicles</div>
                <div class="feat"><i class="fas fa-shield-alt"></i> Secure booking & payment</div>
                <div class="feat"><i class="fas fa-headset"></i> 24/7 concierge support</div>
                <div class="feat"><i class="fas fa-star"></i> VIP member perks & rewards</div>
            </div>
        </div>

        <!-- Right Form -->
        <div class="register-form-panel">
            <a href="/" class="logo">VEMOS</a>
            <h2>Create Account</h2>
            <p class="subtitle">Begin your luxury journey today</p>

            <div id="error-box" class="error-message"></div>

            <form id="register-form">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" id="name" required placeholder="John Doe">
                </div>
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" id="email" required placeholder="john@example.com">
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <div class="phone-input-group">
                            <input class="phone-prefix" type="text" value="+1" id="phone-prefix" maxlength="4">
                            <input type="tel" id="phone" placeholder="(555) 123-4567" pattern="[0-9() \-+]{7,15}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label>Recovery Email <span style="font-size:0.7rem; opacity:0.5;">(optional)</span></label>
                        <input type="email" id="recovery_email" placeholder="backup@email.com">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" id="password" required placeholder="Min. 8 characters" minlength="8">
                    </div>
                    <div class="form-group">
                        <label>Confirm Password</label>
                        <input type="password" id="password_confirmation" required placeholder="••••••••">
                    </div>
                </div>
                <button type="submit" class="btn-primary"><i class="fas fa-user-plus"></i> Create My Account</button>
            </form>

            <div class="divider">or</div>

            <p class="footer-text">
                Already have an account? <a href="/login">Sign In</a>
            </p>
        </div>
    </div>

    <script>
        document.getElementById('register-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const name = document.getElementById('name').value;
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const password_confirmation = document.getElementById('password_confirmation').value;
            const phone = document.getElementById('phone-prefix').value + document.getElementById('phone').value.replace(/[^0-9]/g, '');
            const recovery_email = document.getElementById('recovery_email').value;
            const errorBox = document.getElementById('error-box');

            errorBox.style.display = 'none';

            try {
                const response = await fetch('/api/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ name, email, password, password_confirmation, phone, recovery_email })
                });

                const data = await response.json();

                if (response.ok) {
                    alert('✓ Registration successful! Please login.');
                    window.location.href = '/login';
                } else {
                    errorBox.innerText = data.message || JSON.stringify(data.errors);
                    errorBox.style.display = 'block';
                }
            } catch (error) {
                errorBox.innerText = 'Something went wrong. Please try again.';
                errorBox.style.display = 'block';
            }
        });
    </script>
</body>
</html>
