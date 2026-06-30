<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') - Sofa Shop Beauty</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #faf8f7;
            --surface: #ffffff;
            --surface-alt: #f3f0ef;
            --text: #2d2b29;
            --text-secondary: #6b6967;
            --border: #e5e1df;
            --primary: #c9a87c;
            --primary-hover: #b48f68;
            --success: #8fa7a1;
            --success-hover: #7a8d86;
            --danger: #dc2626;
            --font: 'Playfair Display', Georgia, serif;
            --font-sans: 'Inter', system-ui, sans-serif;
        }
        *{box-sizing:border-box}
        body{margin:0;font-family:var(--font-sans);background:var(--bg);color:var(--text);line-height:1.6}
        a{color:var(--primary);text-decoration:none}
        .shell{display:grid;grid-template-columns:260px 1fr;min-height:100vh}
        .side{
            background:linear-gradient(180deg, var(--accent-dark) 0%, #3a322a 100%);
            color:#fff;
            padding:32px 24px;
            position:sticky;
            top:0;
            height:100vh;
        }
        .side h2{
            font-family:var(--font);
            font-size:28px;
            margin:0 0 32px;
            color:#fff;
            letter-spacing:-0.01em;
        }
        .side a, .side button{
            display:flex;
            align-items:center;
            gap:10px;
            color:#d1cdc7;
            margin:8px 0;
            background:none;
            border:0;
            padding:12px 16px;
            font:inherit;
            cursor:pointer;
            border-radius:12px;
            transition:all .2s;
            font-size:14px;
        }
        .side a:hover, .side button:hover{background:rgba(255,255,255,0.08);color:#fff}
        .side a.active{background:var(--primary);color:#fff;font-weight:600}
        .main{padding:40px}
        .top{
            display:flex;
            justify-content:space-between;
            align-items:center;
            margin-bottom:28px;
        }
        .top h1{
            margin:0;
            font-family:var(--font);
            font-size:32px;
            font-weight:700;
            color:var(--text);
        }
        .card{
            background:var(--surface);
            border:1px solid var(--border);
            border-radius:20px;
            padding:24px;
            margin-bottom:24px;
            box-shadow:0 1px 3px rgba(45,43,41,0.05);
        }
        .stat{
            font-family:var(--font);
            font-size:36px;
            font-weight:700;
            color:var(--primary);
        }
        .stat-label{
            font-size:13px;
            color:var(--text-secondary);
            margin-top:4px;
        }
        table{
            width:100%;
            border-collapse:collapse;
            background:var(--surface);
            border-radius:16px;
            overflow:hidden;
        }
        th,td{
            border-bottom:1px solid var(--border);
            padding:14px 16px;
            text-align:left;
            vertical-align:top;
            font-size:14px;
        }
        th{
            background:var(--surface-alt);
            font-weight:600;
            color:var(--text-secondary);
            font-size:12px;
            text-transform:uppercase;
            letter-spacing:0.05em;
        }
        tbody tr:hover{background:rgba(201,168,124,0.03)}
        tbody tr:last-child td{border-bottom:none}
        .btn{
            display:inline-flex;
            align-items:center;
            justify-content:center;
            gap:6px;
            background:var(--primary);
            color:#fff;
            border:0;
            border-radius:12px;
            padding:10px 18px;
            cursor:pointer;
            font-weight:600;
            font-size:14px;
            transition:background .2s, transform .1s;
        }
        .btn:hover{background:var(--primary-hover)}
        .btn:active{transform:translateY(1px)}
        .btn.danger{background:var(--danger)}
        .btn.danger:hover{background:#b91c1c}
        .btn.muted{background:var(--surface-alt);color:var(--text)}
        .btn.muted:hover{background:#e5e1df}
        input,select,textarea{
            width:100%;
            padding:12px 14px;
            border:1px solid var(--border);
            border-radius:12px;
            margin-top:6px;
            font:inherit;
            font-size:14px;
            background:var(--surface);
            transition:border-color .2s, box-shadow .2s;
        }
        input:focus,select:focus,textarea:focus{
            outline:none;
            border-color:var(--primary);
            box-shadow:0 0 0 3px rgba(201,168,124,0.15);
        }
        label{
            display:block;
            margin-bottom:16px;
            font-weight:600;
            font-size:13px;
            color:var(--text-secondary);
        }
        .alert{
            padding:14px 16px;
            border-radius:12px;
            margin-bottom:16px;
            font-size:14px;
        }
        .ok{background:#e9f5f2;color:#065f46;border:1px solid #a7f3d0}
        .err{background:#fee2e2;color:#991b1b;border:1px solid #fecaca}
        .thumb{
            width:56px;
            height:56px;
            object-fit:cover;
            border-radius:12px;
            background:var(--surface-alt);
        }
        .actions{display:flex;gap:8px;align-items:center}
        .grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px}
        .page-head{
            font-size:14px;
            color:var(--text-secondary);
            margin-bottom:4px;
        }
        @media (max-width:768px){.shell{grid-template-columns:1fr}.side{position:relative;height:auto}.main{padding:24px}}.top{flex-direction:column;align-items:flex-start;gap:16px}
    </style>
</head>
<body>
<div class="shell">
    <aside class="side">
        <h2>Sofa Shop</h2>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">📁 Categories</a>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">🧴 Products</a>
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">📦 Orders</a>
        <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'active' : '' }}">👥 Users</a>
        <form method="post" action="{{ route('admin.logout') }}">@csrf<button>🚪 Logout</button></form>
    </aside>
    <main class="main">
        <div class="top"><h1>@yield('title')</h1>@yield('action')</div>
        @if(session('success'))<div class="alert ok">{{ session('success') }}</div>@endif
        @if($errors->any())<div class="alert err">{{ $errors->first() }}</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>