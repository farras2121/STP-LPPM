<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login LPPM STP Bogor</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
            background: linear-gradient(135deg, #1a0000 0%, #4a0000 50%, #1a0000 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2rem;
            position: relative;
            overflow: hidden;
        }

        /* Animated background effect */
        body::before {
            content: '';
            position: fixed;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(139, 0, 0, 0.1) 0%, transparent 70%);
            animation: rotate 30s linear infinite;
            pointer-events: none;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .login-container {
            background: rgba(255, 255, 255, 0.98);
            padding: 3rem;
            border-radius: 2rem;
            box-shadow: 
                0 30px 90px rgba(0, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 1);
            max-width: 480px;
            width: 100%;
            position: relative;
            z-index: 1;
            animation: fadeInUp 0.8s ease;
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

        .login-header {
            text-align: center;
            margin-bottom: 2.5rem;
        }

        .logo {
            width: 100px;
            height: 100px;
            margin: 0 auto 1.5rem;
            border-radius: 50%;
            box-shadow: 0 10px 40px rgba(139, 0, 0, 0.3);
            border: 4px solid #8B0000;
            padding: 0.5rem;
            background: white;
        }

        .logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        h2 {
            color: #8B0000;
            font-size: 2rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
            letter-spacing: -0.5px;
        }

        .subtitle {
            color: #666;
            font-size: 0.95rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            color: #8B0000;
            font-weight: 700;
            margin-bottom: 0.625rem;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
        }

        label::before {
            content: '';
            width: 4px;
            height: 16px;
            background: linear-gradient(180deg, #8B0000, #5D0000);
            border-radius: 2px;
            margin-right: 8px;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 1rem 1.25rem;
            border: 2px solid #e5e7eb;
            border-radius: 0.75rem;
            font-size: 1rem;
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            outline: none;
            background: #fff;
            font-family: inherit;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #8B0000;
            box-shadow: 
                0 0 0 4px rgba(139, 0, 0, 0.1),
                0 8px 24px rgba(139, 0, 0, 0.15);
            transform: translateY(-2px);
        }

        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.5rem;
        }

        .remember-me {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            margin-right: 0.5rem;
            cursor: pointer;
            accent-color: #8B0000;
        }

        .remember-me label {
            margin: 0;
            font-size: 0.875rem;
            font-weight: 500;
            text-transform: none;
            letter-spacing: normal;
            color: #4b5563;
        }

        .remember-me label::before {
            display: none;
        }

        .form-footer {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .forgot-password {
            text-align: center;
            font-size: 0.875rem;
        }

        .forgot-password a {
            color: #8B0000;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .forgot-password a:hover {
            color: #6B0000;
            text-decoration: underline;
        }

        button[type="submit"] {
            width: 100%;
            background: linear-gradient(135deg, #8B0000 0%, #5D0000 100%);
            color: white;
            padding: 1.125rem 2rem;
            border: none;
            border-radius: 0.875rem;
            font-size: 1.125rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 
                0 10px 30px rgba(139, 0, 0, 0.4),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
            position: relative;
            overflow: hidden;
        }

        button[type="submit"]::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.6s ease;
        }

        button[type="submit"]:hover::before {
            left: 100%;
        }

        button[type="submit"]:hover {
            background: linear-gradient(135deg, #6B0000 0%, #4D0000 100%);
            transform: translateY(-3px);
            box-shadow: 
                0 15px 40px rgba(139, 0, 0, 0.5),
                inset 0 1px 0 rgba(255, 255, 255, 0.2);
        }

        button[type="submit"]:active {
            transform: translateY(-1px);
        }

        @media (max-width: 640px) {
            body {
                padding: 1rem;
            }

            .login-container {
                padding: 2rem;
            }

            h2 {
                font-size: 1.5rem;
            }

            .logo {
                width: 80px;
                height: 80px;
            }
        }
    </style>
</head>
<body>

    
    <div class="login-container">
        <div class="login-header">
            <div class="logo">
                <img src="{{ asset('images/logo/STPlogoRbg.png') }}" alt="LPPM STP Bogor">
            </div>
            <h2>Login LPPM STP Bogor</h2>
            <p class="subtitle">Silakan masuk dengan akun Anda</p>
        </div>

    <!-- Form Login -->
    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" placeholder="contoh@stpbogor.ac.id" required autofocus value="{{ old('email') }}">
            @error('email')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Masukkan password Anda" required>
            @error('password')
                <p class="error-message">{{ $message }}</p>
            @enderror
        </div>

        <div class="remember-me">
            <input id="remember_me" type="checkbox" name="remember">
            <label for="remember_me">Remember me</label>
        </div>

        <div class="form-footer">

            <button type="submit">
                Log in
            </button>
        </div>
    </form>
</div>
</body>
</html>