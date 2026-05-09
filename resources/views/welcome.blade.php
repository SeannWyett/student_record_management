<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Student Record Management</title>
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @endif
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Figtree', sans-serif;
                background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            .container {
                width: 100%;
                max-width: 500px;
            }
            .header {
                text-align: center;
                margin-bottom: 40px;
            }
            .logo-circle {
                width: 80px;
                height: 80px;
                margin: 0 auto 20px;
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 10px 25px rgba(37, 99, 235, 0.2);
            }
            .logo-circle svg {
                width: 45px;
                height: 45px;
                color: white;
            }
            .header h1 {
                font-size: 2.5rem;
                font-weight: 700;
                color: #1e3a8a;
                margin-bottom: 10px;
            }
            .header p {
                font-size: 1.1rem;
                color: #64748b;
            }
            .auth-box {
                background: white;
                border-radius: 16px;
                padding: 40px;
                box-shadow: 0 20px 25px rgba(0, 0, 0, 0.1);
                border: 1px solid #e0e7ff;
            }
            .auth-box p {
                text-align: center;
                color: #475569;
                font-size: 1.1rem;
                font-weight: 600;
                margin-bottom: 30px;
            }
            .button-group {
                display: flex;
                flex-direction: column;
                gap: 15px;
            }
            .btn {
                padding: 15px 20px;
                font-size: 1rem;
                font-weight: 600;
                border: none;
                border-radius: 10px;
                cursor: pointer;
                text-decoration: none;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                transition: all 0.3s ease;
                font-family: 'Figtree', sans-serif;
            }
            .btn-primary {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
                color: white;
            }
            .btn-primary:hover {
                background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(37, 99, 235, 0.3);
            }
            .btn-secondary {
                background: #dbeafe;
                color: #1e3a8a;
            }
            .btn-secondary:hover {
                background: #bfdbfe;
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(37, 99, 235, 0.2);
            }
            .divider {
                display: flex;
                align-items: center;
                margin: 25px 0;
                gap: 15px;
            }
            .divider::before,
            .divider::after {
                content: '';
                flex: 1;
                height: 2px;
                background: #e0e7ff;
            }
            .divider span {
                color: #94a3b8;
                font-weight: 600;
                font-size: 0.9rem;
            }
            .features {
                margin-top: 35px;
                padding-top: 25px;
                border-top: 2px solid #e0e7ff;
            }
            .features h3 {
                font-size: 0.85rem;
                font-weight: 700;
                color: #1e293b;
                text-transform: uppercase;
                letter-spacing: 1px;
                margin-bottom: 20px;
            }
            .feature-list {
                list-style: none;
            }
            .feature-list li {
                display: flex;
                gap: 15px;
                margin-bottom: 15px;
                font-size: 0.95rem;
                color: #64748b;
            }
            .feature-list .check {
                width: 24px;
                height: 24px;
                background: #dbeafe;
                color: #2563eb;
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                flex-shrink: 0;
                font-weight: bold;
                font-size: 0.8rem;
            }
            .footer {
                text-align: center;
                margin-top: 30px;
                font-size: 0.85rem;
                color: #94a3b8;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <!-- Header with App Title -->
            <div class="header">
                <div class="logo-circle">
                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C6.5 6.253 2 10.998 2 17s4.5 10.747 10 10.747c5.5 0 10-4.998 10-10.747C22 10.998 17.5 6.253 12 6.253z"></path>
                    </svg>
                </div>
                <h1>Student Record Management</h1>
                <p>Manage student records with ease</p>
            </div>

            <!-- Auth Box -->
            <div class="auth-box">
                @if (Route::has('login'))
                    @auth
                        <!-- Already logged in -->
                        <p style="margin-bottom: 30px;">Welcome back!</p>
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary" style="width: 100%;">
                            Go to Dashboard
                        </a>
                    @else
                        <!-- Login and Register Buttons -->
                        <p>Access Your Account</p>
                        
                        <div class="button-group">
                            <a href="{{ route('login') }}" class="btn btn-primary">
                                Log In
                            </a>

                            @if (Route::has('register'))
                                <div class="divider">
                                    <span>or</span>
                                </div>

                                <a href="{{ route('register') }}" class="btn btn-secondary">
                                    Create Account
                                </a>
                            @endif
                        </div>

                        <!-- Features Section -->
                        <div class="features">
                            <h3>System Features</h3>
                            <ul class="feature-list">
                                <li>
                                    <span class="check">✓</span>
                                    <span>Track student enrollment and academic performance</span>
                                </li>
                                <li>
                                    <span class="check">✓</span>
                                    <span>Manage semester records and grade tracking</span>
                                </li>
                                <li>
                                    <span class="check">✓</span>
                                    <span>Organize courses, subjects, and attendance data</span>
                                </li>
                                <li>
                                    <span class="check">✓</span>
                                    <span>Real-time updates and secure record management</span>
                                </li>
                            </ul>
                        </div>
                    @endauth
                @endif
            </div>

            <!-- Footer -->
            <div class="footer">
                <p>&copy; 2026 Student Record Management System. All rights reserved.</p>
            </div>
        </div>
    </body>
</html>
