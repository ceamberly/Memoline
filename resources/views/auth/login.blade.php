<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign in — Memoline</title>

    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@400;500;600&display=swap" rel="stylesheet">

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 25px;
            background: #101413;
            color: #edf1ed;
            font-family: 'DM Sans', sans-serif;
        }

        .auth-card {
            width: 100%;
            max-width: 430px;
            padding: 38px;
            background: #1a211e;
            border: 1px solid rgba(255,255,255,.075);
            border-radius: 16px;
        }

        .logo {
            width: 58px;
            height: 58px;
            object-fit: contain;
            margin-bottom: 15px;
        }

        h1 {
            font: 500 32px 'Playfair Display', serif;
            margin: 0 0 8px;
        }

        .subtitle {
            color: #849087;
            font-size: 12px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            color: #b7c1b9;
            font-size: 11px;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 13px;
            margin-bottom: 18px;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 8px;
            background: #111715;
            color: white;
            outline: none;
            font: inherit;
            font-size: 12px;
        }

        input:focus { border-color: #a8cdb1; }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0 0 20px;
            color: #849087;
            font-size: 11px;
        }

        .remember input {
            width: auto;
            margin: 0;
            accent-color: #a8cdb1;
        }

        button {
            width: 100%;
            padding: 13px;
            border: 0;
            border-radius: 8px;
            background: #a8cdb1;
            color: #17251b;
            font-weight: 700;
            cursor: pointer;
        }

        .error {
            color: #f0a2a2;
            font-size: 11px;
            margin-bottom: 15px;
        }

        .footer {
            color: #849087;
            text-align: center;
            font-size: 11px;
            margin-top: 23px;
        }

        a { color: #a8cdb1; text-decoration: none; }

        @media(max-width: 480px) {
            .auth-card { padding: 27px 22px; }
        }
    </style>
</head>
<body>

<div class="auth-card">
    <img src="{{ asset('images/memoline-logo.png') }}" class="logo" alt="Memoline">

    <h1>Welcome back.</h1>
    <p class="subtitle">Your memories are waiting for you.</p>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login.store') }}" method="POST">
        @csrf

        <label for="email">Email address</label>
        <input id="email" name="email" type="email"
               value="{{ old('email') }}" placeholder="you@example.com" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password"
               placeholder="Your password" required>

        <label class="remember">
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>

        <button type="submit">Sign in</button>
    </form>

    <div class="footer">
        New to Memoline?
        <a href="{{ route('register') }}">Create an account</a>
    </div>
</div>

</body>
</html>