<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Login Admin | Pemko Padangsidimpuan</title>

    <link rel="stylesheet"
    href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #253eb5, #5278ef);
            padding: 20px;
        }

        .login-container {
            width: 100%;
            max-width: 430px;
            background: #fff;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 45px rgba(0,0,0,.15);
        }

        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-logo img {
            width: 85px;
            height: 85px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        .login-logo h2 {
            color: #263fba;
            font-size: 23px;
            margin-bottom: 7px;
        }

        .login-logo p {
            color: #718096;
            font-size: 13px;
        }

        .login-title {
            margin-bottom: 25px;
        }

        .login-title h3 {
            color: #202b45;
            font-size: 21px;
            margin-bottom: 8px;
        }

        .login-title p {
            color: #718096;
            font-size: 14px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            color: #26334d;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 9px;
        }

        .input-box {
            display: flex;
            align-items: center;
            border: 1px solid #dce2ed;
            border-radius: 10px;
            padding: 0 14px;
            transition: .3s;
        }

        .input-box:focus-within {
            border-color: #3049c5;
            box-shadow: 0 0 0 3px rgba(48,73,197,.1);
        }

        .input-box i {
            color: #7c8aa5;
            font-size: 17px;
        }

        .input-box input {
            width: 100%;
            border: none;
            outline: none;
            padding: 14px 12px;
            font-size: 14px;
            color: #26334d;
        }

        .login-button {
            width: 100%;
            border: none;
            border-radius: 10px;
            padding: 15px;
            background: #3045c5;
            color: white;
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: .3s;
        }

        .login-button:hover {
            background: #2436a5;
        }

        .error-message {
            background: #fff0f0;
            color: #d32f2f;
            padding: 12px;
            border-radius: 8px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 25px;
            color: #3045c5;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
        }

        .back-home:hover {
            text-decoration: underline;
        }

        .login-footer {
            text-align: center;
            margin-top: 30px;
            color: #9aa4b5;
            font-size: 12px;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <div class="login-logo">

            <img
                src="{{ asset('assets/images/logo.png') }}"
                alt="Logo Pemko Padangsidimpuan"
            >

            <h2>Pemerintah Kota</h2>

            <p>Padangsidimpuan</p>

        </div>

        <div class="login-title">

            <h3>Login Administrator</h3>

            <p>Silakan masuk untuk mengelola portal pemerintahan.</p>

        </div>

        @if(session('error'))
            <div class="error-message">
                <i class="bi bi-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ url('/admin/login') }}" method="POST">

            @csrf

            <div class="form-group">

                <label>Username</label>

                <div class="input-box">

                    <i class="bi bi-person"></i>

                    <input
                        type="text"
                        name="username"
                        placeholder="Masukkan username"
                        value="{{ old('username') }}"
                        required
                    >

                </div>

            </div>

            <div class="form-group">

                <label>Password</label>

                <div class="input-box">

                    <i class="bi bi-lock"></i>

                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        required
                    >

                </div>

            </div>

            <button type="submit" class="login-button">
                <i class="bi bi-box-arrow-in-right"></i>
                Masuk ke Dashboard
            </button>

        </form>

        <a href="{{ url('/') }}" class="back-home">
            <i class="bi bi-arrow-left"></i>
            Kembali ke Beranda
        </a>

        <div class="login-footer">
            © 2026 Pemerintah Kota Padangsidimpuan
        </div>

    </div>

</body>
</html>