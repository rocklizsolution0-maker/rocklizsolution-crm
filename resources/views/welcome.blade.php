<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rockliz Solution CRM | Agency & Employee Management Portal</title>
    <meta name="description"
        content="Rockliz Solution CRM - Complete Web Development, Digital Marketing, Employee Attendance, and Project Management Workspace.">
    <meta name="keywords" content="Rockliz Solution, Rockliz Solution CRM, Agency CRM, Employee Management">
    <meta name="robots" content="index, follow">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #f0f6ff 0%, #ffffff 100%);
            color: #1e293b;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        header {
            background: #ffffff;
            padding: 18px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(15, 23, 42, 0.06);
        }

        .brand {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1d4ed8;
            text-decoration: none;
        }

        .btn-login {
            background: #2563eb;
            color: #ffffff;
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
        }

        .btn-login:hover {
            background: #1d4ed8;
        }

        main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding: 40px 20px;
        }

        .hero {
            max-width: 680px;
        }

        .badge {
            display: inline-block;
            background: #dbeafe;
            color: #1d4ed8;
            padding: 6px 14px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 18px;
        }

        h1 {
            font-size: 2.5rem;
            color: #0f172a;
            margin-bottom: 16px;
            line-height: 1.2;
        }

        p {
            font-size: 1.1rem;
            color: #475569;
            margin-bottom: 30px;
            line-height: 1.6;
        }

        .cta-group {
            display: flex;
            gap: 14px;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn-primary {
            background: #2563eb;
            color: #fff;
            padding: 14px 32px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            box-shadow: 0 4px 14px rgba(37, 99, 235, 0.25);
        }

        .btn-primary:hover {
            background: #1d4ed8;
        }

        footer {
            text-align: center;
            padding: 20px;
            color: #64748b;
            font-size: 0.9rem;
            border-top: 1px solid #e2e8f0;
            background: #fff;
        }
    </style>
</head>

<body>
    <header>
        <a href="/" class="brand">Rockliz Solution CRM</a>
        <a href="{{ route('login') }}" class="btn-login">Workspace Login</a>
    </header>

    <main>
        <div class="hero">
            <span class="badge">Rockliz Solution Digital</span>
            <h1>Unified Agency &amp; Employee CRM Workspace</h1>
            <p>Manage Web Development and Digital Marketing projects, track employee attendance, monitor revenue, and
                collaborate seamlessly in one secure portal.</p>
            <div class="cta-group">
                <a href="{{ route('login') }}" class="btn-primary">Sign In to CRM &rarr;</a>
            </div>
        </div>
    </main>

    <footer>
        &copy; {{ date('Y') }} Rockliz Solution Digital. All rights reserved.
    </footer>
</body>

</html>