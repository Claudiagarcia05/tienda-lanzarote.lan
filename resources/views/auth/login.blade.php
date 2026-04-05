<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Iniciar Sesion</title>

    <style>
        :root {
            --page-bg: #161d2f;
            --card-bg: #242d40;
            --field-bg: #151b2b;
            --field-border: #44506a;
            --field-focus: #6d89c9;
            --text-main: #f3f6ff;
            --text-soft: #98a7c6;
            --link: #a9bce7;
            --button-bg: #eef1f6;
            --button-text: #182033;
            --danger-bg: rgba(193, 76, 76, 0.18);
            --danger-border: rgba(230, 134, 134, 0.35);
            --success-bg: rgba(74, 160, 111, 0.18);
            --success-border: rgba(117, 212, 157, 0.35);
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 32px 20px;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            background: radial-gradient(circle at top, #202945 0%, var(--page-bg) 45%, #131a2b 100%);
            color: var(--text-main);
        }

        .login-shell {
            width: 100%;
            max-width: 520px;
        }

        .login-logo {
            display: flex;
            justify-content: center;
            margin-bottom: 28px;
            color: #7d879e;
        }

        .login-logo svg {
            width: 72px;
            height: 72px;
        }

        .login-card {
            background: var(--card-bg);
            border-radius: 10px;
            padding: 24px;
            box-shadow: 0 18px 50px rgba(7, 10, 20, 0.32);
        }

        .feedback-box {
            border-radius: 8px;
            padding: 12px 14px;
            margin-bottom: 18px;
            font-size: 14px;
            line-height: 1.5;
        }

        .feedback-box.error {
            background: var(--danger-bg);
            border: 1px solid var(--danger-border);
            color: #ffd0d0;
        }

        .feedback-box.success {
            background: var(--success-bg);
            border: 1px solid var(--success-border);
            color: #d8ffe8;
        }

        .field-group {
            margin-bottom: 18px;
        }

        .field-group label {
            display: block;
            margin-bottom: 10px;
            font-size: 15px;
            font-weight: 600;
            color: var(--text-main);
        }

        .field-group input {
            width: 100%;
            height: 42px;
            padding: 0 14px;
            border-radius: 7px;
            border: 1px solid var(--field-border);
            background: var(--field-bg);
            color: var(--text-main);
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .field-group input:focus {
            border-color: var(--field-focus);
            box-shadow: 0 0 0 3px rgba(109, 137, 201, 0.18);
        }

        .field-group input::placeholder {
            color: #64718d;
        }

        .login-row {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .remember-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
            color: var(--text-soft);
        }

        .remember-label input {
            width: 17px;
            height: 17px;
            accent-color: #b9caef;
        }

        .login-actions {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-left: auto;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .login-link {
            color: var(--link);
            font-size: 14px;
            text-decoration: underline;
            text-underline-offset: 3px;
        }

        .login-link:hover {
            color: #d9e4ff;
        }

        .login-button {
            border: 0;
            border-radius: 7px;
            background: var(--button-bg);
            color: var(--button-text);
            padding: 12px 18px;
            min-width: 82px;
            font-size: 14px;
            font-weight: 700;
            letter-spacing: 0.08em;
            cursor: pointer;
            text-transform: uppercase;
        }

        .register-copy {
            margin-top: 18px;
            color: var(--text-soft);
            font-size: 14px;
            text-align: center;
        }

        .register-copy a {
            color: var(--link);
        }

        @media (max-width: 560px) {
            .login-card {
                padding: 20px;
            }

            .login-row,
            .login-actions {
                align-items: stretch;
            }

            .login-actions {
                width: 100%;
                margin-left: 0;
                justify-content: space-between;
            }
        }
    </style>
</head>
<body>
    <div class="login-shell">
        <div class="login-logo">
            <x-application-logo class="w-20 h-20 fill-current" />
        </div>

        <div class="login-card">
            @if($errors->any())
                <div class="feedback-box error">
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if(session('status'))
                <div class="feedback-box success">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <div class="field-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                    >
                </div>

                <div class="field-group">
                    <label for="password">Password</label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                    >
                </div>

                <div class="login-row">
                    <label for="remember" class="remember-label">
                        <input type="checkbox" id="remember" name="remember">
                        <span>Remember me</span>
                    </label>

                    <div class="login-actions">
                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="login-link">Forgot your password?</a>
                        @endif

                        <button type="submit" class="login-button">Log In</button>
                    </div>
                </div>

                @if (Route::has('register'))
                    <div class="register-copy">
                        No tienes cuenta?
                        <a href="{{ route('register') }}">Registrate</a>
                    </div>
                @endif
            </form>
        </div>
    </div>
</body>
</html>