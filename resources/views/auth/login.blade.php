<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Smart CR Monitor — Login</title>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green-dark:  #1a4731;
            --green-mid:   #2d6a4f;
            --green-light: #52b788;
            --green-pale:  #d8f3dc;
            --accent:      #f9a825;
            --white:       #ffffff;
            --red:         #e63946;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Nunito', sans-serif;
            min-height: 100vh;
            display: flex;
            background: var(--green-dark);
            overflow: hidden;
        }

        /* Left Panel */
        .left-panel {
            flex: 1;
            background: var(--green-mid);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 60px;
            position: relative;
            overflow: hidden;
        }

        .left-panel::before {
            content: '';
            position: absolute;
            top: -100px; left: -100px;
            width: 400px; height: 400px;
            background: rgba(82,183,136,0.15);
            border-radius: 50%;
        }

        .left-panel::after {
            content: '';
            position: absolute;
            bottom: -80px; right: -80px;
            width: 300px; height: 300px;
            background: rgba(82,183,136,0.1);
            border-radius: 50%;
        }

        .left-content {
            position: relative;
            z-index: 1;
            text-align: center;
        }

        .park-emoji {
            font-size: 80px;
            margin-bottom: 24px;
            animation: float 3s ease-in-out infinite;
        }

        @keyframes float {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        .left-content h1 {
            font-family: 'Playfair Display', serif;
            color: var(--white);
            font-size: 36px;
            line-height: 1.2;
            margin-bottom: 16px;
        }

        .left-content p {
            color: rgba(255,255,255,0.65);
            font-size: 15px;
            line-height: 1.7;
            max-width: 300px;
        }

        .features {
            margin-top: 40px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            width: 100%;
            max-width: 300px;
        }

        .feature-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            background: rgba(255,255,255,0.08);
            border-radius: 12px;
            color: rgba(255,255,255,0.8);
            font-size: 13px;
            font-weight: 600;
        }

        /* Right Panel */
        .right-panel {
            width: 480px;
            background: var(--white);
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 48px;
            position: relative;
        }

        .right-panel::before {
            content: '🌿';
            position: absolute;
            top: 24px; right: 24px;
            font-size: 32px;
            opacity: 0.3;
        }

        .login-header {
            margin-bottom: 40px;
        }

        .login-header .tag {
            display: inline-block;
            padding: 4px 12px;
            background: var(--green-pale);
            color: var(--green-mid);
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 1.5px;
            text-transform: uppercase;
            margin-bottom: 12px;
        }

        .login-header h2 {
            font-family: 'Playfair Display', serif;
            color: var(--green-dark);
            font-size: 30px;
            margin-bottom: 8px;
        }

        .login-header p {
            color: #8a9a8e;
            font-size: 14px;
        }

        .error-box {
            background: rgba(230,57,70,0.08);
            border: 1px solid rgba(230,57,70,0.3);
            border-left: 4px solid var(--red);
            color: var(--red);
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 24px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: var(--green-dark);
            font-size: 13px;
            font-weight: 700;
            margin-bottom: 8px;
            letter-spacing: 0.5px;
        }

        .input-wrap {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 16px;
        }

        .form-group input {
            width: 100%;
            padding: 14px 14px 14px 42px;
            background: var(--green-pale);
            border: 2px solid transparent;
            border-radius: 12px;
            color: var(--green-dark);
            font-size: 14px;
            font-family: 'Nunito', sans-serif;
            font-weight: 600;
            outline: none;
            transition: all 0.2s;
        }

        .form-group input::placeholder {
            color: #a0b5a8;
            font-weight: 400;
        }

        .form-group input:focus {
            border-color: var(--green-light);
            background: var(--white);
            box-shadow: 0 0 0 4px rgba(82,183,136,0.15);
        }

        .btn-login {
            width: 100%;
            padding: 15px;
            background: var(--green-mid);
            border: none;
            border-radius: 12px;
            color: var(--white);
            font-size: 15px;
            font-weight: 800;
            font-family: 'Nunito', sans-serif;
            cursor: pointer;
            transition: all 0.2s;
            letter-spacing: 0.5px;
            margin-top: 8px;
            position: relative;
            overflow: hidden;
        }

        .btn-login::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 100%; height: 100%;
            background: rgba(255,255,255,0.1);
            transition: left 0.3s;
        }

        .btn-login:hover::before {
            left: 100%;
        }

        .btn-login:hover {
            background: var(--green-dark);
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(26,71,49,0.3);
        }

        .login-footer {
            margin-top: 32px;
            text-align: center;
            color: #a0b5a8;
            font-size: 12px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .left-panel { display: none; }
            .right-panel { width: 100%; padding: 40px 24px; }
        }
    </style>
</head>
<body>

    <!-- Left Panel -->
    <div class="left-panel">
        <div class="left-content">
            <div class="park-emoji">🌳</div>
            <h1>Smart Comfort<br>Room Monitor</h1>
            <p>Real-time comfort room availability monitoring for park visitors.</p>

            <div class="features">
                <div class="feature-item">
                    🟢 Live availability status
                </div>
                <div class="feature-item">
                    📊 Usage logs and history
                </div>
                <div class="feature-item">
                    📡 IoT sensor powered
                </div>
            </div>
        </div>
    </div>

    <!-- Right Panel -->
    <div class="right-panel">
        <div class="login-header">
            <div class="tag">Admin Access Only</div>
            <h2>Welcome Back! 👋</h2>
            <p>Sign in to manage the CR monitoring system</p>
        </div>

        @if ($errors->any())
            <div class="error-box">
                ⚠️ Invalid email or password. Please try again.
            </div>
        @endif

        @if (session('error'))
            <div class="error-box">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Email Address</label>
                <div class="input-wrap">
                    <span class="input-icon">📧</span>
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        placeholder="admin@smartcr.com"
                        required
                        autofocus
                    />
                </div>
            </div>

            <div class="form-group">
                <label>Password</label>
                <div class="input-wrap">
                    <span class="input-icon">🔒</span>
                    <input
                        type="password"
                        name="password"
                        placeholder="Enter your password"
                        required
                    />
                </div>
            </div>

            <button type="submit" class="btn-login">
                🌿 Sign In to Dashboard
            </button>
        </form>

        <div class="login-footer">
            Smart CR Monitor • Park Management System
        </div>
    </div>

</body>
</html>