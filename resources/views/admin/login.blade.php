<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login - Sofa Shop Beauty</title>
    <style>
        :root {
            --bg: #faf8f7;
            --surface: #ffffff;
            --primary: #c9a87c;
            --primary-hover: #b48f68;
            --text: #2d2b29;
            --text-secondary: #6b6967;
            --border: #e5e1df;
            --success: #8fa7a1;
            --font: 'Playfair Display', Georgia, serif;
        }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            background: linear-gradient(135deg, #fff8f5 0%, #f8f2f0 100%);
            font-family: 'Inter', system-ui, sans-serif;
        }
        .card {
            width: min(420px, 92vw);
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 25px rgba(45,43,41,0.08);
        }
        h1 {
            margin: 0 0 24px;
            font-family: var(--font);
            font-size: 32px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.01em;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 4px;
        }
        .field-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }
        .field-wrapper input {
            flex: 1;
            margin: 0;
        }
        input {
            width: 100%;
            padding: 12px 14px;
            border: 1px solid var(--border);
            border-radius: 12px;
            margin: 0 0 16px;
            font-size: 14px;
            transition: border-color .2s, box-shadow .2s;
        }
        input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(201,168,124,0.15);
        }
        .toggle-password {
            position: absolute;
            right: 12px;
            background: transparent;
            border: none;
            cursor: pointer;
            font-size: 16px;
            padding: 4px;
            color: var(--text-secondary);
        }
        .btn {
            width: 100%;
            padding: 12px;
            border: 0;
            border-radius: 12px;
            background: var(--primary);
            color: #fff;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: background .2s;
        }
        .btn:hover { background: var(--primary-hover); }
        .err {
            background: #fee2e2;
            padding: 12px 14px;
            border-radius: 12px;
            margin-bottom: 16px;
            font-size: 13px;
            color: #991b1b;
        }
        .seed {
            margin-top: 20px;
            padding: 12px 16px;
            background: #f3f0ef;
            border-radius: 12px;
            font-size: 13px;
            color: var(--text-secondary);
        }
        .seed strong { color: var(--text); }
    </style>
</head>
<body>
<form class="card" method="post" action="{{ route('admin.login.store') }}">
    @csrf
    <h1>Admin Login</h1>
    @if($errors->any())<div class="err">{{ $errors->first() }}</div>@endif
    <label>Email<input name="email" type="email" value="{{ old('email') }}" required></label>
    <label>Password
        <div class="field-wrapper">
            <input name="password" type="password" id="admin-password" required>
            <button type="button" class="toggle-password" onclick="togglePassword('admin-password', this)">👁️‍🗨️</button>
        </div>
    </label>
    <button class="btn">Login</button>
    <div class="seed">Seed admin: <strong>admin@example.com</strong> / <strong>password</strong></div>
</form>
<script>
function togglePassword(fieldId, btn) {
    const field = document.getElementById(fieldId);
    if (field.type === 'password') {
        field.type = 'text';
        btn.textContent = '👁️';
    } else {
        field.type = 'password';
        btn.textContent = '👁️‍🗨️';
    }
}
</script>
</body>
</html>