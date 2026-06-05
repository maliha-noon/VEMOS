<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot Password - Vemos</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg: #050508;
            --card: #13131e;
            --accent: #6366f1;
            --accent-soft: rgba(99, 102, 241, 0.15);
            --accent-glow: rgba(99, 102, 241, 0.4);
            --text: #f1f1f6;
            --text-muted: #6b6b80;
            --border: #1e1e30;
            --success: #34d399;
            --error: #f87171;
            --gradient: linear-gradient(135deg, #6366f1, #a78bfa, #818cf8);
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Outfit', sans-serif; }

        body {
            background-color: var(--bg); color: var(--text); min-height: 100vh;
            display: flex; justify-content: center; align-items: center;
            background: radial-gradient(circle at 40% 30%, rgba(99,102,241,0.06) 0%, var(--bg) 50%),
                        radial-gradient(circle at 60% 70%, rgba(167,139,250,0.04) 0%, var(--bg) 50%);
        }

        .container {
            width: 100%; max-width: 480px; padding: 3rem; background: var(--card);
            border-radius: 28px; border: 1px solid var(--border);
            box-shadow: 0 30px 80px rgba(0,0,0,0.5);
            animation: slideUp 0.6s ease-out;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .logo {
            font-size: 1.5rem; font-weight: 900; text-align: center;
            margin-bottom: 2rem; text-decoration: none; display: flex;
            align-items: center; justify-content: center; gap: 10px;
            background: var(--gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }

        .icon-circle {
            width: 70px; height: 70px; border-radius: 50%; margin: 0 auto 1.5rem;
            background: var(--accent-soft); display: flex; align-items: center; justify-content: center;
        }
        .icon-circle i { font-size: 1.8rem; color: var(--accent); }

        h2 { font-size: 1.6rem; font-weight: 800; text-align: center; margin-bottom: 0.3rem; }
        p.subtitle { color: var(--text-muted); text-align: center; margin-bottom: 2rem; font-size: 0.9rem; line-height: 1.5; }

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
            font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: 0.3s;
            background: var(--gradient); color: white;
            display: flex; align-items: center; justify-content: center; gap: 8px;
        }
        .btn-primary:hover { transform: translateY(-2px); box-shadow: 0 10px 30px var(--accent-glow); }
        .btn-primary:disabled { opacity: 0.5; cursor: not-allowed; transform: none; }

        .btn-secondary {
            width: 100%; padding: 1rem; border: 1px solid var(--border); border-radius: 14px;
            font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: 0.3s;
            background: transparent; color: var(--text);
            display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 0.8rem;
        }
        .btn-secondary:hover { border-color: var(--accent); color: var(--accent); }

        .footer-text { margin-top: 2rem; text-align: center; font-size: 0.85rem; color: var(--text-muted); }
        .footer-text a { color: var(--accent); text-decoration: none; font-weight: 600; }

        .msg-box {
            padding: 0.8rem 1rem; border-radius: 12px; font-size: 0.85rem;
            margin-bottom: 1.2rem; display: none; font-weight: 600;
        }
        .msg-success { background: rgba(52,211,153,0.1); color: var(--success); border: 1px solid rgba(52,211,153,0.2); }
        .msg-error { background: rgba(248,113,113,0.1); color: var(--error); border: 1px solid rgba(248,113,113,0.2); }

        .otp-info {
            background: var(--accent-soft); border: 1px solid rgba(99,102,241,0.2);
            border-radius: 14px; padding: 1.2rem; margin: 1.2rem 0; display: none;
        }
        .otp-info p { font-size: 0.85rem; color: var(--text-muted); margin-bottom: 0.5rem; }
        .otp-info .otp-code {
            font-size: 2rem; font-weight: 900; text-align: center; letter-spacing: 8px;
            background: var(--gradient); -webkit-background-clip: text; -webkit-text-fill-color: transparent;
        }
        .otp-info .otp-note { font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem; text-align: center; }

        .step { display: none; }
        .step.active { display: block; animation: fadeSlide 0.4s ease; }
        @keyframes fadeSlide {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .delivery-options { display: grid; grid-template-columns: 1fr 1fr; gap: 0.8rem; margin-bottom: 1.5rem; }
        .delivery-option {
            padding: 1rem; border: 1px solid var(--border); border-radius: 14px; cursor: pointer;
            text-align: center; transition: 0.3s; background: var(--bg);
        }
        .delivery-option:hover, .delivery-option.selected {
            border-color: var(--accent); background: var(--accent-soft);
        }
        .delivery-option i { font-size: 1.2rem; color: var(--accent); margin-bottom: 0.5rem; display: block; }
        .delivery-option span { font-size: 0.8rem; color: var(--text-muted); display: block; }
        .delivery-option strong { font-size: 0.9rem; display: block; margin-top: 0.3rem; }
    </style>
</head>
<body>
    <div class="container">
        <a href="/" class="logo"><i class="fas fa-crown"></i> VEMOS</a>

        <!-- STEP 1: Enter Email -->
        <div class="step active" id="step1">
            <div class="icon-circle"><i class="fas fa-key"></i></div>
            <h2>Forgot Password?</h2>
            <p class="subtitle">Enter your email and we'll send an OTP code to your phone or recovery email.</p>

            <div id="msg1-success" class="msg-box msg-success"></div>
            <div id="msg1-error" class="msg-box msg-error"></div>

            <form id="step1-form">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" id="forgot-email" required placeholder="your@email.com">
                </div>
                <button type="submit" class="btn-primary"><i class="fas fa-paper-plane"></i> Send OTP Code</button>
            </form>
        </div>

        <!-- STEP 2: Delivery Method + OTP Display + Enter OTP -->
        <div class="step" id="step2">
            <div class="icon-circle"><i class="fas fa-shield-alt"></i></div>
            <h2>Verify OTP</h2>
            <p class="subtitle">An OTP has been generated. In production it would be sent to your phone or recovery email.</p>

            <div class="delivery-options">
                <div class="delivery-option selected" id="opt-phone" onclick="selectDelivery('phone')">
                    <i class="fas fa-mobile-alt"></i>
                    <span>Send to Phone</span>
                    <strong id="preview-phone">—</strong>
                </div>
                <div class="delivery-option" id="opt-email" onclick="selectDelivery('email')">
                    <i class="fas fa-envelope"></i>
                    <span>Send to Email</span>
                    <strong id="preview-recovery">—</strong>
                </div>
            </div>

            <div class="otp-info" id="otp-display">
                <p style="text-align: center;"><i class="fas fa-info-circle"></i> Demo Mode — Your OTP code is:</p>
                <div class="otp-code" id="otp-code-display">------</div>
                <div class="otp-note">This code expires in 10 minutes</div>
            </div>

            <div id="msg2-error" class="msg-box msg-error"></div>

            <form id="step2-form">
                <div class="form-group">
                    <label>Enter 6-Digit OTP Code</label>
                    <input type="text" id="otp-input" required placeholder="000000" maxlength="6" pattern="[0-9]{6}" style="text-align: center; letter-spacing: 8px; font-size: 1.3rem; font-weight: 800;">
                </div>
                <button type="submit" class="btn-primary"><i class="fas fa-check-circle"></i> Verify OTP</button>
                <button type="button" class="btn-secondary" onclick="goToStep(1)"><i class="fas fa-arrow-left"></i> Back</button>
            </form>
        </div>

        <!-- STEP 3: Set New Password -->
        <div class="step" id="step3">
            <div class="icon-circle"><i class="fas fa-lock-open"></i></div>
            <h2>Reset Password</h2>
            <p class="subtitle">Enter your new password below.</p>

            <div id="msg3-success" class="msg-box msg-success"></div>
            <div id="msg3-error" class="msg-box msg-error"></div>

            <form id="step3-form">
                <div class="form-group">
                    <label>New Password</label>
                    <input type="password" id="new-password" required placeholder="Min. 8 characters" minlength="8">
                </div>
                <div class="form-group">
                    <label>Confirm New Password</label>
                    <input type="password" id="confirm-password" required placeholder="••••••••">
                </div>
                <button type="submit" class="btn-primary"><i class="fas fa-save"></i> Reset Password</button>
            </form>
        </div>

        <p class="footer-text">
            Remember your password? <a href="/login">Sign In</a>
        </p>
    </div>

    <script>
        let storedEmail = '';
        let storedOtp = '';

        function goToStep(n) {
            document.querySelectorAll('.step').forEach(s => s.classList.remove('active'));
            document.getElementById('step' + n).classList.add('active');
        }

        function selectDelivery(type) {
            document.querySelectorAll('.delivery-option').forEach(o => o.classList.remove('selected'));
            document.getElementById('opt-' + type).classList.add('selected');
        }

        function maskValue(val, type) {
            if (!val) return 'Not set';
            if (type === 'phone') return val.slice(0, 4) + '****' + val.slice(-2);
            if (type === 'email') {
                const [name, domain] = val.split('@');
                return name.slice(0, 2) + '***@' + domain;
            }
            return val;
        }

        // STEP 1: Request OTP
        document.getElementById('step1-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const email = document.getElementById('forgot-email').value;
            const successEl = document.getElementById('msg1-success');
            const errorEl = document.getElementById('msg1-error');
            successEl.style.display = 'none';
            errorEl.style.display = 'none';

            try {
                const res = await fetch('/api/forgot-password', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({ email })
                });
                const data = await res.json();

                if (res.ok) {
                    storedEmail = email;
                    storedOtp = data.otp_preview;

                    // Show delivery options
                    document.getElementById('preview-phone').textContent = maskValue(data.phone, 'phone');
                    document.getElementById('preview-recovery').textContent = maskValue(data.recovery_email, 'email');

                    // Show OTP (demo mode)
                    document.getElementById('otp-code-display').textContent = storedOtp;
                    document.getElementById('otp-display').style.display = 'block';

                    goToStep(2);
                } else {
                    errorEl.textContent = data.message;
                    errorEl.style.display = 'block';
                }
            } catch (err) {
                errorEl.textContent = 'Something went wrong. Please try again.';
                errorEl.style.display = 'block';
            }
        });

        // STEP 2: Verify OTP
        document.getElementById('step2-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const otp = document.getElementById('otp-input').value;
            const errorEl = document.getElementById('msg2-error');
            errorEl.style.display = 'none';

            if (otp !== storedOtp) {
                errorEl.textContent = 'Invalid OTP code. Please check and try again.';
                errorEl.style.display = 'block';
                return;
            }

            goToStep(3);
        });

        // STEP 3: Reset Password
        document.getElementById('step3-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const newPass = document.getElementById('new-password').value;
            const confirmPass = document.getElementById('confirm-password').value;
            const successEl = document.getElementById('msg3-success');
            const errorEl = document.getElementById('msg3-error');
            successEl.style.display = 'none';
            errorEl.style.display = 'none';

            if (newPass !== confirmPass) {
                errorEl.textContent = 'Passwords do not match.';
                errorEl.style.display = 'block';
                return;
            }

            try {
                const res = await fetch('/api/reset-password', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                    body: JSON.stringify({
                        email: storedEmail,
                        otp: storedOtp,
                        new_password: newPass,
                        new_password_confirmation: confirmPass
                    })
                });
                const data = await res.json();

                if (res.ok) {
                    successEl.textContent = data.message;
                    successEl.style.display = 'block';
                    setTimeout(() => { window.location.href = '/login'; }, 2000);
                } else {
                    errorEl.textContent = data.message;
                    errorEl.style.display = 'block';
                }
            } catch (err) {
                errorEl.textContent = 'Something went wrong.';
                errorEl.style.display = 'block';
            }
        });
    </script>
</body>
</html>
