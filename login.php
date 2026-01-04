<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | RentIt</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { background: #dfe2e6; }
        .form-card { max-width: 500px; margin: auto; }
    </style>
</head>

<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="home.html">RentIt</a>
    </div>
</nav>

<section class="py-5">
    <div class="container">
        <div class="card p-4 shadow form-card">
            <h3 class="text-center mb-4">Login</h3>

            <!-- ✅ FIXED FORM -->
            <form action="login.php" method="POST">

                <label>Email</label>
                <input type="email" name="email" class="form-control mb-3" required>

                <label>Password</label>
                <input type="password" name="password" class="form-control mb-3" required>

                <button type="submit" class="btn btn-primary w-100">
                    Login
                </button>
            </form>

            <p class="text-center mt-3">
                New user?
                <a href="sign_up.php">Create Account</a>
            </p>
        </div>
    </div>
</section>

</body>
</html>
