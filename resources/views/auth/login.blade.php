<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Vemos</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #050508;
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
            background: radial-gradient(circle at 30% 40%, rgba(99,102,241,0.06) 0%, var(--bg) 50%),
                        radial-gradient(circle at 70% 60%, rgba(167,139,250,0.04) 0%, var(--bg) 50%);
        }

        .login-container {
            width: 100%; max-width: 440px; padding: 3rem; background: var(--card);
            border-radius: 28px; border: 1px solid var(--border);
            box-shadow: 0 30px 80px rgba(0,0,0,0.5); backdrop-filter: blur(10px);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            font-size: 1.6rem; font-weight: 900; letter-spacing: 2px; text-align: center;
            margin-bottom: 2rem; text-decoration: none; display: flex; align-items: center;
            justify-content: center; gap: 10px;
            background: var(--gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        h2 { font-size: 1.8rem; margin-bottom: 0.3rem; text-align: center; font-weight: 800; }
        p.subtitle { color: var(--text-muted); text-align: center; margin-bottom: 2.5rem; font-size: 0.9rem; }

        .form-group { margin-bottom: 1.3rem; }

        label { display: block; margin-bottom: 0.4rem; font-size: 0.85rem; color: var(--text-muted); font-weight: 500; }

        input {
            width: 100%; padding: 0.9rem 1.1rem; background: var(--bg); border: 1px solid var(--border);
            border-radius: 14px; color: white; font-size: 0.95rem; transition: 0.3s; outline: none;
            font-family: 'Outfit', sans-serif;
        }
        input:focus { border-color: var(--accent); box-shadow: 0 0 0 3px var(--accent-soft); }
        input::placeholder { color: #3a3a50; }

        .btn-primary {
            width: 100%; padding: 1rem; border: none; border-radius: 14px;
            font-weight: 700; font-size: 1rem; cursor: pointer; transition: 0.3s; margin-top: 0.5rem;
            background: var(--gradient); color: white;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 30px var(--accent-glow); }

        .footer-text { margin-top: 1.8rem; text-align: center; font-size: 0.88rem; color: var(--text-muted); }
        .footer-text a { color: var(--accent); text-decoration: none; font-weight: 600; }
        .footer-text a:hover { text-decoration: underline; }

        .forgot-link {
            display: block; text-align: right; margin-top: -0.5rem; margin-bottom: 1rem;
            font-size: 0.82rem; color: var(--accent); text-decoration: none; font-weight: 500;
        }
        .forgot-link:hover { text-decoration: underline; }

        .error-message {
            background: rgba(248, 113, 113, 0.1); color: #f87171; padding: 0.7rem 1rem;
            border-radius: 12px; margin-bottom: 1.2rem; font-size: 0.82rem; display: none;
            border: 1px solid rgba(248,113,113,0.2);
        }

        .divider {
            display: flex; align-items: center; gap: 1rem; margin: 1.5rem 0; color: var(--text-muted); font-size: 0.8rem;
        }
        .divider::before, .divider::after { content: ''; flex: 1; height: 1px; background: var(--border); }
    </style>
</head>
<body>
    <div class="login-container">
        <a href="/" class="logo"><i class="fas fa-crown"></i> VEMOS</a>
        <h2>Welcome Back</h2>
        <p class="subtitle">Sign in to access your premium fleet</p>

        <div id="error-box" class="error-message"></div>

        <form id="login-form">
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" id="email" required placeholder="name@company.com">
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" id="password" required placeholder="••••••••">
            </div>
            <a href="/forgot-password" class="forgot-link">Forgot your password?</a>
            <button type="submit" class="btn-primary"><i class="fas fa-sign-in-alt"></i> Sign In</button>
        </form>

        <div class="divider">or</div>

        <p class="footer-text">
            Don't have an account? <a href="/register">Create one</a>
        </p>
    </div>

    <script>
        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('email').value;
            const password = document.getElementById('password').value;
            const errorBox = document.getElementById('error-box');

            errorBox.style.display = 'none';

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ email, password })
                });

                const data = await response.json();

                if (response.ok) {
                    localStorage.setItem('user', JSON.stringify(data.user));
                    if (data.user.role === 'admin') {
                        window.location.href = '/admin/dashboard';
                    } else {
                        window.location.href = '/booking';
                    }
                } else {
                    errorBox.innerText = data.message || 'Login failed';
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
