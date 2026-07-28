<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - My Driver</title>
    <link rel="stylesheet" href="{{ asset('assets/css/driver-styles.css') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Helvetica, Arial, sans-serif;
            background: #f9fafb;
            margin: 0;
            padding: 0;
            color: #111;
        }

        .app {
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;

        }

        .login-container {
            width: 100%;
        }

        .login-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .login-header {
            display: flex;
            align-items: center;
            margin-bottom: 25px;
        }

        .logo {
            background: #4f46e5;
            color: #fff;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            margin-right: 15px;
        }

        .login-title {
            font-size: 20px;
            margin: 0;
            font-weight: 600;
        }

        .login-subtitle {
            font-size: 14px;
            margin: 2px 0 0 0;
            color: #666;
        }

        .login-content .input-group {
            margin-bottom: 18px;
            text-align: left;
        }

        .input-group label {
            display: block;
            font-size: 14px;
            margin-bottom: 6px;
            color: #333;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper i {
            position: absolute;
            top: 50%;
            left: 12px;
            transform: translateY(-50%);
            color: #888;
            font-size: 14px;
        }

        .input-wrapper input {
            width: 100%;
            padding: 10px 12px 10px 36px;
            font-size: 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .forgot {
            text-align: right;
            font-size: 13px;
            margin: -10px 0 15px 0;
        }

        .forgot a {
            color: #666;
            text-decoration: none;
        }

        .forgot a:hover {
            text-decoration: underline;
        }

        .btn-primary {
            width: 100%;
            background: #4f46e5;
            color: #fff;
            padding: 12px;
            font-size: 15px;
            font-weight: 600;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-primary:hover {
            background: #4338ca;
        }

        .alt-link {
            margin-top: 16px;
            font-size: 14px;
            text-align: center;
        }

        .alt-link a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 500;
        }

        .alt-link a:hover {
            text-decoration: underline;
        }

        /* ✅ Responsive */
        @media (max-width: 480px) {
            .login-card {
                padding: 20px;
            }

            .logo {
                width: 45px;
                height: 45px;
                font-size: 18px;
            }

            .login-title {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>
    <div class="app">
        <div class="login-container">
            <div class="login-card">
                <!-- Header -->
                <div class="login-header">
                    <div class="logo">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <h1 class="login-title">Admin Login</h1>
                        <p class="login-subtitle">Welcome back, please sign in</p>
                    </div>
                </div>

                <!-- Form -->
                <div class="login-content">
                    @if (session('warning'))
                        <div
                            style="background:#FEF3C7;color:#92400E;border:1px solid #FDE68A;padding:10px 12px;border-radius:6px;margin-bottom:12px;">
                            {{ session('warning') }}
                        </div>
                    @endif
                    <form method="POST" action="{{ route('admin.login.post') }}">
                        @csrf

                        <div class="input-group">
                            <label for="email">Email Address</label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" placeholder="you@example.com"
                                    value="{{ old('email') }}" required>
                            </div>
                            @error('email')
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="password">Password</label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="password" name="password" required>
                            </div>
                            @error('password')
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="forgot">
                            <a href="#">Forgot password?</a>
                        </div>

                        <button type="submit" class="btn-primary">Login</button>
                    </form>

                    <div class="alt-link">
                        <a href="{{ url('/') }}">Cancel and return to website</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>

</html>