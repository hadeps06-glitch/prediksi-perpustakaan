
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Perpustakaan</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            min-height: 100vh;
            background: linear-gradient(135deg, #071b49, #123d78, #087cae);
            display: flex;
            align-items: center;
            justify-content: center;
            overflow-x: hidden;
            position: relative;
            padding: 30px;
        }

        .background-glow {
            position: fixed;
            width: 500px;
            height: 500px;
            background: rgba(0, 190, 255, 0.15);
            filter: blur(100px);
            border-radius: 50%;
            right: 5%;
            top: 10%;
        }

        .main-container {
            width: 100%;
            max-width: 1100px;
            min-height: 620px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(255, 255, 255, 0.08);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 25px;
            overflow: hidden;
            box-shadow: 0 25px 70px rgba(0, 0, 0, 0.3);
            position: relative;
            z-index: 2;
            backdrop-filter: blur(15px);
        }

        /* BAGIAN LOGIN */

        .login-section {
            background: #ffffff;
            padding: 55px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .logo {
            width: 85px;
            height: 85px;
            object-fit: contain;
            margin-bottom: 25px;
        }

        .login-section h1 {
            color: #102c59;
            font-size: 30px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #7b8798;
            font-size: 14px;
            line-height: 1.7;
            margin-bottom: 35px;
        }

        .form-group {
            margin-bottom: 22px;
        }

        .form-group label {
            display: block;
            color: #263d5d;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .form-group input {
            width: 100%;
            height: 50px;
            padding: 0 16px;
            border: 1px solid #dce4ef;
            border-radius: 10px;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        .form-group input:focus {
            border-color: #1688d4;
            box-shadow: 0 0 0 3px rgba(22, 136, 212, 0.12);
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #64748b;
            font-size: 13px;
            margin-bottom: 25px;
        }

        .remember input {
            accent-color: #087fc1;
        }

        .login-button {
            width: 100%;
            height: 52px;
            border: none;
            border-radius: 10px;
            background: linear-gradient(135deg, #087fc1, #0755a5);
            color: white;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .login-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(8, 127, 193, 0.3);
        }

        .error-message {
            background: #fff0f0;
            color: #c62828;
            border: 1px solid #ffcaca;
            border-radius: 8px;
            padding: 12px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .success-message {
            background: #edfff4;
            color: #16834a;
            border: 1px solid #b8f0ce;
            border-radius: 8px;
            padding: 12px;
            font-size: 13px;
            margin-bottom: 20px;
        }

        .footer-text {
            color: #9aa5b5;
            font-size: 11px;
            text-align: center;
            margin-top: 35px;
        }

        /* BAGIAN ILUSTRASI PERPUSTAKAAN */

        .library-section {
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: white;
            overflow: hidden;
            background: linear-gradient(145deg, #123d78, #087cae);
        }

        .library-section h2 {
            font-size: 27px;
            font-weight: 800;
            text-align: center;
            margin-bottom: 12px;
            position: relative;
            z-index: 2;
        }

        .library-section p {
            font-size: 13px;
            color: #d4eaff;
            text-align: center;
            line-height: 1.7;
            position: relative;
            z-index: 2;
        }

        .shelf {
            width: 100%;
            max-width: 390px;
            height: 330px;
            margin-top: 35px;
            border: 12px solid rgba(255,255,255,0.75);
            border-bottom: 0;
            border-radius: 9px 9px 0 0;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 8px;
            background: rgba(4, 31, 72, 0.25);
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }

        .shelf-row {
            height: 31%;
            display: flex;
            align-items: flex-end;
            gap: 5px;
            border-bottom: 9px solid rgba(255,255,255,0.85);
            padding: 0 5px;
        }

        .book {
            flex: 1;
            border-radius: 4px 4px 0 0;
            background: #e9f5ff;
            height: 85%;
            box-shadow: inset 4px 0 rgba(0,0,0,0.08);
        }

        .book:nth-child(2n) {
            height: 70%;
            background: #7bd4ed;
        }

        .book:nth-child(3n) {
            height: 95%;
            background: #f5dca5;
        }

        .book:nth-child(4n) {
            height: 75%;
            background: #a9bfff;
        }

        .book:nth-child(5n) {
            height: 90%;
            background: #ffffff;
        }

        .library-decoration {
            position: absolute;
            width: 300px;
            height: 300px;
            border: 1px solid rgba(255,255,255,0.12);
            border-radius: 50%;
            right: -100px;
            bottom: -100px;
        }

        .library-decoration.second {
            width: 450px;
            height: 450px;
            right: -180px;
            bottom: -180px;
        }

        @media (max-width: 800px) {
            body {
                padding: 15px;
            }

            .main-container {
                grid-template-columns: 1fr;
                max-width: 480px;
            }

            .library-section {
                min-height: 390px;
                padding: 35px 25px;
            }

            .login-section {
                padding: 40px 30px;
            }

            .shelf {
                height: 190px;
                max-width: 280px;
                margin-top: 25px;
            }

            .library-section h2 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

    <div class="background-glow"></div>

    <div class="main-container">

        <!-- FORM LOGIN -->
        <div class="login-section">

            <img src="{{ asset('images/logo-kampus.png') }}"
                 alt="Logo Universitas"
                 class="logo"
                 onerror="this.style.display='none'">

            <h1>Selamat Datang</h1>

            <p class="subtitle">
                Silakan masuk untuk mengakses sistem informasi
                dan prediksi peminjaman perpustakaan.
            </p>

            @if(session('success'))
                <div class="success-message">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="error-message">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.process') }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Masukkan email Anda"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>

                <div class="form-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >
                </div>

                <div class="remember">
                    <input type="checkbox" name="remember" id="remember">
                    <label for="remember">Ingat saya</label>
                </div>

                <button type="submit" class="login-button">
                    Masuk ke Sistem
                </button>
            </form>

            <div class="footer-text">
                © {{ date('Y') }} Sistem Prediksi Peminjaman Perpustakaan
            </div>

        </div>

        <!-- ILUSTRASI RAK BUKU -->
        <div class="library-section">

            <div class="library-decoration"></div>
            <div class="library-decoration second"></div>

            <h2>Perpustakaan Digital</h2>

            <p>
                Kelola koleksi buku, peminjaman,
                dan prediksi kebutuhan perpustakaan
                dengan lebih mudah.
            </p>

            <div class="shelf">

                <div class="shelf-row">
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                </div>

                <div class="shelf-row">
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                </div>

                <div class="shelf-row">
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                    <div class="book"></div>
                </div>

            </div>
        </div>

    </div>

</body>
</html>
