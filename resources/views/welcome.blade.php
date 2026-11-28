<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Company Task Management System</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            background-color: #f4f6f9;
            font-family: Arial, sans-serif;
        }

        .navbar {
            background-color: #243b55;
        }

        .welcome-section {
            padding: 100px 20px;
            text-align: center;
        }

        .welcome-section h1 {
            color: #243b55;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .welcome-section p {
            color: #666;
            font-size: 18px;
            margin-bottom: 30px;
        }

        .main-card {
            background-color: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.08);
        }

        footer {
            background-color: #243b55;
            color: white;
            text-align: center;
            padding: 18px;
        }
    </style>
</head>

<body>

    <!-- Navigation Bar -->
    <nav class="navbar navbar-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">
                Task Management System
            </a>
        </div>
    </nav>

    <!-- Main Section -->
    <main class="welcome-section">
        <div class="container">
            <div class="main-card">

                <h1>Welcome to Task Management System</h1>

                <p>
                    A web-based system designed to help companies
                    organize and manage their tasks efficiently.
                </p>

                <button class="btn btn-primary" onclick="showMessage()">
                    Get Started
                </button>

            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer>
        <p class="mb-0">
            Company Task Management System
        </p>
    </footer>

    <!-- JavaScript -->
    <script>
        function showMessage() {
            alert("Welcome to the Task Management System!");
        }
    </script>

</body>
</html>