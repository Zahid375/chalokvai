<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Register - My Driver</title>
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
            padding: 20px;
        }

        .register-container {
            width: 100%;
            max-width: 400px;
        }

        .register-card {
            background: #fff;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
        }

        .register-header {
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

        .register-title {
            font-size: 20px;
            margin: 0;
            font-weight: 600;
        }

        .register-subtitle {
            font-size: 14px;
            margin: 2px 0 0 0;
            color: #666;
        }

        .register-content .input-group {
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
            .register-card {
                padding: 20px;
            }

            .logo {
                width: 45px;
                height: 45px;
                font-size: 18px;
            }

            .register-title {
                font-size: 18px;
            }
        }
    </style>
</head>

<body>
    <div class="app">
        <div class="register-container">
            <div class="register-card">
                <!-- Header -->
                <div class="register-header">
                    <div class="logo">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div>
                        <h1 class="register-title">Admin Register</h1>
                        <p class="register-subtitle">Create a new admin account</p>
                    </div>
                </div>

                <!-- Form -->
                <div class="register-content">
                    <form method="POST" action="{{ route('admin.register.post') }}">
                        @csrf

                        <div class="input-group">
                            <label for="name">Name</label>
                            <div class="input-wrapper">
                                <i class="fas fa-user"></i>
                                <input type="text" id="name" name="name" placeholder="John Doe" required>
                            </div>
                            @error('name')
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="input-group">
                            <label for="email">Email Address</label>
                            <div class="input-wrapper">
                                <i class="fas fa-envelope"></i>
                                <input type="email" id="email" name="email" placeholder="you@example.com"
                                    required>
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

                        <div class="input-group">
                            <label for="password_confirmation">Confirm Password</label>
                            <div class="input-wrapper">
                                <i class="fas fa-lock"></i>
                                <input type="password" id="password_confirmation" name="password_confirmation" required>
                            </div>
                            @error('password_confirmation')
                                <div style="color:#dc2626; font-size: 13px; margin-top:6px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <button type="submit" class="btn-primary">Register</button>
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
