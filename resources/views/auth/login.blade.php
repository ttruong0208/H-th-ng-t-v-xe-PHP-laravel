<!doctype html>
<html lang="vi">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Đăng nhập | SbayVeXe</title>
    <link href="/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f2f5;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-container {
            background: white;
            padding: 30px 40px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 480px;
        }

        .logo-container {
            margin-bottom: 25px;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .logo-container img {
            max-height: 60px;
            width: auto;
        }

        h6 {
            margin-bottom: 1.5rem !important;
            text-align: center;
            color: var(--bs-secondary-color) !important;
        }

        label {
            display: block;
            margin-bottom: .5rem;
            color: #555;
        }

        input[type="email"],
        input[type="password"] {
            min-height: 42px;
            line-height: 42px;
            font-size: 14px;
            padding: 10px 15px;
            height: 42px;
            display: block;
            width: 100%;
            padding: .375rem .75rem;
            font-size: 1rem;
            font-weight: 400;
            line-height: 1.5;
            color: var(--bs-body-color);
            -webkit-appearance: none;
            -moz-appearance: none;
            appearance: none;
            background: #f4f7fa;
            background-clip: padding-box;
            border: var(--bs-border-width) solid var(--bs-border-color);
            border-radius: var(--bs-border-radius);
            transition: border-color .15s ease-in-out, box-shadow .15s ease-in-out;
        }

        button {
            width: 100%;
            background-color: #007bff;
            border: none;
            padding: 12px;
            font-size: 16px;
            color: white;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #0056b3;
        }

        .error-message {
            color: red;
            margin-bottom: 15px;
            text-align: center;
        }

        .register-link {
            margin-top: 15px;
            text-align: center;
            color: var(--bs-secondary-color) !important;
        }

        .register-link a {
            color: #007bff;
            text-decoration: none;
        }

        .register-link a:hover {
            text-decoration: underline;
        }

        .form-check {
            margin-bottom: 18px;
        }

        .forgot-password {
            text-align: center;
            color: var(--bs-secondary-color) !important;
            margin-top: 25px;
            margin-bottom: 10px;
        }

        .forgot-password a {
            color: #007bff;
            text-decoration: none;
        }

        .forgot-password a:hover {
            text-decoration: underline;
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="logo-container">
            <img src="https://sbaygroup.com/images/logosbaytravel.png" alt="logo SbayVeXe">
        </div>

        <h6>Đăng nhập vào tài khoản của bạn</h6>

        @if ($errors->any())
            <div class="error-message">
                {{ $errors->first() }}
            </div>
        @endif

        <form id="login-form" method="POST" action="{{ route('login.submit') }}">
            @csrf
            <div class="mb-3"> <label for="email">Email</label>
                <input type="email" id="email" name="email" placeholder="Nhập email" value="{{ old('email') }}"
                    required />
            </div>
            <div class="mb-3"><label for="password">Mật khẩu</label>
            <input type="password" id="password" name="password" placeholder="Nhập mật khẩu" required /></div>
            

            <div class="form-check">
                <input class="form-check-input" name="remember" id="remember" type="checkbox" value="">
                <label class="form-check-label" for="remember">
                    Ghi nhớ tôi trên thiết bị này
                </label>
            </div>

            <button type="submit">Đăng nhập</button>
        </form>

        <div class="forgot-password">
            <p>Bạn quên mật khẩu? <a href="#"> Khôi phục</a></p>
        </div>

        <div class="register-link">
            <p>Bạn chưa có tài khoản? <a href="{{ route('register') }}">Đăng ký ngay</a></p>
        </div>
    </div>

    <script src="/vendor/jquery/jquery.min.js"></script>
    <script src="/vendor/bootstrap/js/bootstrap.min.js"></script>
</body>

</html>