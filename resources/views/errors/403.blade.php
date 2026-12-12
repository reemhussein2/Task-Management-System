<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Forbidden</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: #f3f4f6;
            font-family: Arial, sans-serif;
        }

        .error-card {
            width: 90%;
            max-width: 500px;
            padding: 45px 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
            text-align: center;
        }

        h1 {
            color: #dc2626;
            font-size: 64px;
            margin: 0 0 15px;
        }

        h2 {
            color: #1f2937;
            font-size: 25px;
            margin: 0 0 15px;
        }

        p {
            color: #6b7280;
            font-size: 16px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        a {
            display: inline-block;
            padding: 12px 24px;
            background-color: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-size: 15px;
        }

        a:hover {
            background-color: #1d4ed8;
        }
    </style>
</head>

<body>
    <div class="error-card">
        <h1>403</h1>

        <h2>Access Forbidden</h2>

        <p>
            Sorry, you do not have permission to access this page.
        </p>

        <a href="{{ route('dashboard') }}">
            Back to Dashboard
        </a>
    </div>
</body>
</html>