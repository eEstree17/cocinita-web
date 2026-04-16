<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Cocinita Tany')</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }
        .auth-card {
            background: #1a1a1a;
            border-radius: 28px;
            padding: 40px;
            width: 100%;
            max-width: 450px;
            border: 1px solid #ff8c00;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .logo {
            text-align: center;
            font-size: 60px;
            margin-bottom: 16px;
        }
        h1 {
            color: #ff8c00;
            text-align: center;
            font-size: 28px;
            margin-bottom: 8px;
        }
        .subtitle {
            color: #9ca3af;
            text-align: center;
            font-size: 14px;
            margin-bottom: 30px;
        }
        .input-group {
            margin-bottom: 20px;
        }
        input {
            width: 100%;
            padding: 14px 16px;
            background: #2d2d2d;
            border: 1px solid #ff8c00;
            border-radius: 12px;
            color: white;
            font-size: 15px;
            transition: all 0.3s;
        }
        input:focus {
            outline: none;
            border-color: #ff5500;
            box-shadow: 0 0 10px rgba(255, 140, 0, 0.3);
        }
        input::placeholder {
            color: #6b7280;
        }
        .checkbox-group {
            margin: 25px 0;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }
        .checkbox-group input {
            width: 20px;
            height: 20px;
            margin: 2px 0 0 0;
            cursor: pointer;
            flex-shrink: 0;
        }
        .checkbox-group label {
            color: #9ca3af;
            font-size: 14px;
            line-height: 1.5;
            cursor: pointer;
        }
        .checkbox-group a {
            color: #ff8c00;
            text-decoration: none;
        }
        .checkbox-group a:hover {
            text-decoration: underline;
        }
        button {
            width: 100%;
            background: linear-gradient(135deg, #ff8c00, #ff5500);
            color: white;
            border: none;
            padding: 14px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.2s;
            margin-top: 10px;
        }
        button:hover {
            transform: scale(1.02);
            box-shadow: 0 5px 20px rgba(255, 140, 0, 0.4);
        }
        .error-box {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid #ef4444;
            border-radius: 12px;
            padding: 12px;
            margin-bottom: 20px;
        }
        .error-text {
            color: #ef4444;
            font-size: 13px;
            margin: 5px 0;
        }
        .login-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 20px;
            border-top: 1px solid #2d2d2d;
            color: #9ca3af;
            font-size: 14px;
        }
        .login-link a {
            color: #ff8c00;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="auth-card">
        @yield('content')
    </div>
</body>
</html>