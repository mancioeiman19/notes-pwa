<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-card {
            background: #fff;
            padding: 30px;
            width: 360px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 25px;
            font-size: 22px;
        }

        input {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            font-size: 15px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
        }

        .login-btn {
            width: 60%;
            padding: 10px;
            background: #3b4bf1;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            display: block;
            margin: 0 auto; /* Center the button */
            font-size: 16px;
        }

        .login-btn:hover {
            background: #2738e0;
        }
    </style>
</head>
<body>

    <div class="login-card">
        <h2>Login</h2>

        <form action="{{ route('login.process') }}" method="POST">
            @csrf
            <input type="email" name="email" placeholder="Email" value="{{ old('email') }}" required>
            @error('email')
                <div style="color: red; font-size: 0.9em; margin-bottom: 10px;">{{ $message }}</div>
            @enderror

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit" class="login-btn">Login</button>

            <div style="text-align: center; margin-top: 15px;">
                <a href="{{ route('register') }}" style="text-decoration: none; color: #3b4bf1;">Create an account</a>
            </div>
        </form>
    </div>

</body>
</html>
