<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mutrawoodcarving - Admin Portal</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 50%, #334155 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
        }

        /* Animated Background */
        .bg-animation {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
            z-index: 0;
        }

        .bg-animation span {
            position: absolute;
            display: block;
            width: 20px;
            height: 20px;
            background: rgba(139, 69, 19, 0.1);
            animation: float 15s infinite;
            border-radius: 50%;
        }

        .bg-animation span:nth-child(1) {
            left: 10%;
            animation-delay: 0s;
            animation-duration: 10s;
        }

        .bg-animation span:nth-child(2) {
            left: 20%;
            animation-delay: 2s;
            animation-duration: 12s;
        }

        .bg-animation span:nth-child(3) {
            left: 30%;
            animation-delay: 4s;
            animation-duration: 8s;
        }

        .bg-animation span:nth-child(4) {
            left: 50%;
            animation-delay: 1s;
            animation-duration: 14s;
        }

        .bg-animation span:nth-child(5) {
            left: 70%;
            animation-delay: 3s;
            animation-duration: 11s;
        }

        .bg-animation span:nth-child(6) {
            left: 80%;
            animation-delay: 5s;
            animation-duration: 9s;
        }

        @keyframes float {
            0% {
                transform: translateY(100vh) scale(0);
                opacity: 0;
            }
            50% {
                opacity: 1;
            }
            100% {
                transform: translateY(-100vh) scale(1);
                opacity: 0;
            }
        }

        .container {
            position: relative;
            z-index: 1;
            max-width: 1200px;
            width: 90%;
            padding: 20px;
        }

        .card {
            background: rgba(30, 41, 59, 0.8);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            padding: 60px 40px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(139, 69, 19, 0.2);
            text-align: center;
            animation: fadeInUp 0.8s ease-out;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .logo {
            width: 120px;
            height: 120px;
            margin: 0 auto 30px;
            background: linear-gradient(135deg, #8b4513 0%, #d2691e 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
            font-weight: bold;
            color: white;
            box-shadow: 0 10px 30px rgba(139, 69, 19, 0.4);
            animation: pulse 2s ease-in-out infinite;
        }

        @keyframes pulse {
            0%, 100% {
                transform: scale(1);
            }
            50% {
                transform: scale(1.05);
            }
        }

        h1 {
            color: #f1f5f9;
            font-size: 3rem;
            margin-bottom: 15px;
            font-weight: 700;
            letter-spacing: -1px;
        }

        .subtitle {
            color: #cbd5e1;
            font-size: 1.3rem;
            margin-bottom: 40px;
            font-weight: 300;
        }

        .description {
            color: #94a3b8;
            font-size: 1.1rem;
            margin-bottom: 50px;
            line-height: 1.8;
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
        }

        .btn-container {
            display: flex;
            gap: 20px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            padding: 18px 40px;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn:hover::before {
            width: 300px;
            height: 300px;
        }

        .btn span {
            position: relative;
            z-index: 1;
        }

        .btn-primary {
            background: linear-gradient(135deg, #8b4513 0%, #d2691e 100%);
            color: white;
            box-shadow: 0 8px 20px rgba(139, 69, 19, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 12px 30px rgba(139, 69, 19, 0.4);
        }

        .btn-secondary {
            background: rgba(241, 245, 249, 0.1);
            color: #f1f5f9;
            border: 2px solid rgba(139, 69, 19, 0.4);
        }

        .btn-secondary:hover {
            background: rgba(139, 69, 19, 0.2);
            border-color: rgba(139, 69, 19, 0.6);
            transform: translateY(-3px);
        }

        .features {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 30px;
            margin-top: 60px;
        }

        .feature-card {
            background: rgba(51, 65, 85, 0.5);
            padding: 30px;
            border-radius: 16px;
            border: 1px solid rgba(139, 69, 19, 0.2);
            transition: all 0.3s ease;
        }

        .feature-card:hover {
            transform: translateY(-5px);
            background: rgba(51, 65, 85, 0.7);
            border-color: rgba(139, 69, 19, 0.4);
        }

        .feature-icon {
            font-size: 3rem;
            margin-bottom: 20px;
        }

        .feature-title {
            color: #f1f5f9;
            font-size: 1.3rem;
            margin-bottom: 10px;
            font-weight: 600;
        }

        .feature-description {
            color: #94a3b8;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .footer {
            margin-top: 60px;
            color: #64748b;
            font-size: 0.9rem;
        }

        @media (max-width: 768px) {
            .card {
                padding: 40px 25px;
            }

            h1 {
                font-size: 2rem;
            }

            .subtitle {
                font-size: 1.1rem;
            }

            .description {
                font-size: 1rem;
            }

            .btn-container {
                flex-direction: column;
            }

            .btn {
                width: 100%;
            }

            .features {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="bg-animation">
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
        <span></span>
    </div>

    <div class="container">
        <div class="card">
            <div class="logo">🪵</div>
            
            <h1>Mutrawoodcarving</h1>
            <p class="subtitle">Admin Management Portal</p>
            
            <p class="description">
                Selamat datang di sistem manajemen admin Mutrawoodcarving. 
            </p>

            <div class="btn-container">
                <a href="/admin" class="btn btn-primary">
                    <span>🔐 Login Admin Dashboard</span>
                </a>
                <a href="https://mutrawoodcarving.com" class="btn btn-secondary">
                    <span>🌐 Kunjungi Website</span>
                </a>
            </div>

            {{-- <div class="features">
                <div class="feature-card">
                    <div class="feature-icon">📊</div>
                    <h3 class="feature-title">Dashboard Analytics</h3>
                    <p class="feature-description">Monitor performa bisnis dan statistik real-time dalam satu tampilan</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🎨</div>
                    <h3 class="feature-title">Product Management</h3>
                    <p class="feature-description">Kelola katalog produk woodcarving dengan mudah dan cepat</p>
                </div>

                <div class="feature-card">
                    <div class="feature-icon">🛡️</div>
                    <h3 class="feature-title">Secure & Reliable</h3>
                    <p class="feature-description">Sistem keamanan terpercaya untuk melindungi data bisnis Anda</p>
                </div>
            </div> --}}

            <div class="footer">
                <p>&copy; 2024 Mutrawoodcarving. All rights reserved.</p>
                <p>Powered by Laravel & Filament</p>
            </div>
        </div>
    </div>
</body>
</html>