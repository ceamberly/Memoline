<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Memoline</title>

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
            display: block;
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
            margin-bottom: 17px;
            border: 1px solid rgba(255,255,255,.09);
            border-radius: 8px;
            background: #111715;
            color: white;
            outline: none;
            font: inherit;
            font-size: 12px;
        }

        input:focus { border-color: #a8cdb1; }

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
            margin: -10px 0 14px;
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

    <h1>Create your space.</h1>
    <p class="subtitle">A personal place for the moments worth keeping.</p>

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register.store') }}" method="POST">
        @csrf

        <label for="name">Display name</label>
        <input id="name" name="name" type="text"
               value="{{ old('name') }}" placeholder="Your name" required>

        <label for="username">Username</label>
        <input id="username" name="username" type="text"
               value="{{ old('username') }}" placeholder="your.username"
               minlength="3" maxlength="30" required>

        <label for="email">Email address</label>
        <input id="email" name="email" type="email"
               value="{{ old('email') }}" placeholder="you@example.com" required>

        <label for="password">Password</label>
        <input id="password" name="password" type="password"
               placeholder="At least 8 characters" required>

        <label for="password_confirmation">Confirm password</label>
        <input id="password_confirmation" name="password_confirmation"
               type="password" placeholder="Repeat your password" required>

        <button type="submit">Create account</button>
    </form>

    <div class="footer">
        Already have an account?
        <a href="{{ route('login') }}">Sign in</a>
    </div>
</div>

</body>
</html> 