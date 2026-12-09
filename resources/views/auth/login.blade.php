<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - KOPDES</title>
    <!-- Pakai font Poppins biar modern -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Poppins', sans-serif; }
        
        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            /* Background Merah Kopdes dengan efek gelap */
            background: linear-gradient(135deg, #7f1d1d 0%, #450a0a 100%);
            position: relative;
            overflow: hidden;
        }

        /* Efek Bulat-bulat di background */
        body::before, body::after {
            content: '';
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.05);
            z-index: 0;
        }
        body::before { width: 400px; height: 400px; top: -100px; left: -100px; }
        body::after { width: 300px; height: 300px; bottom: -50px; right: -50px; }

        /* Kotak Login (Glassmorphism) */
        .login-box {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 400px;
            padding: 40px;
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 20px;
            box-shadow: 0 15px 25px rgba(0,0,0,0.3);
        }

        .login-box h2 {
            color: white;
            text-align: center;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
            margin-bottom: 30px;
        }

        /* Grup Input */
        .input-group {
            position: relative;
            margin-bottom: 20px;
        }

        /* Ikon di dalam input */
        .input-icon {
            position: absolute;
            left: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 40px;
            height: 40px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #7f1d1d;
        }

        .input-icon.right {
            left: auto;
            right: 5px;
        }

        /* Kolom Input */
        .input-group input {
            width: 100%;
            padding: 15px 20px 15px 55px; /* Padding kiri untuk ikon */
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50px;
            color: white;
            font-size: 16px;
            outline: none;
            transition: 0.3s;
        }

        .input-group input.right-padding {
            padding: 15px 55px 15px 20px; /* Padding kanan untuk ikon password */
        }

        .input-group input::placeholder { color: rgba(255, 255, 255, 0.7); }

        .input-group input:focus {
            background: rgba(255, 255, 255, 0.3);
            border-color: white;
        }

        /* Tombol Login */
        .btn-login {
            width: 100%;
            padding: 15px;
            background: white;
            color: #7f1d1d;
            border: none;
            border-radius: 50px;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
        }

        .btn-login:hover {
            background: #fecaca;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        /* Error Message */
        .error-msg {
            color: #fca5a5;
            font-size: 12px;
            margin-top: 5px;
            display: block;
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h2>USER LOGIN</h2>

        <!-- Validasi Error (Bawaan Breeze) -->
        @if ($errors->any())
            <div style="background: rgba(220, 38, 38, 0.8); color: white; padding: 10px; border-radius: 10px; margin-bottom: 15px; text-align: center;">
                Email atau Password salah!
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <!-- Email -->
            <div class="input-group">
                <div class="input-icon">
                    <!-- Ikon User -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                        <circle cx="12" cy="7" r="4"></circle>
                    </svg>
                </div>
                <input type="email" name="email" placeholder="Email / Username" value="{{ old('email') }}" required autofocus>
            </div>

            <!-- Password -->
            <div class="input-group">
                <input type="password" name="password" class="right-padding" placeholder="Password" required>
                <div class="input-icon right">
                    <!-- Ikon Gembok -->
                    <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <rect x="3" y="11" width="18" height="11" rx="2" ry="2"></rect>
                        <path d="M7 11V7a5 5 0 0 1 10 0v4"></path>
                    </svg>
                </div>
            </div>

            <!-- Tombol -->
            <button type="submit" class="btn-login">LOGIN</button>
        </form>
    </div>

</body>
</html>