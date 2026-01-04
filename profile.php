<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile | RentIt</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            font-family: Poppins, sans-serif;
            background-color: #f8f9fa;
        }
        .profile-card, .cart-card {
            border-radius: 15px;
        }
        .profile-icon {
            font-size: 70px;
            color: #0d6efd;
        }
    </style>
</head>
<body>

<!-- NAVBAR (SAME AS HOME / CATEGORY) -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="home.html">RentIt</a>

        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item"><a class="nav-link" href="home.html">Home</a></li>
                <li class="nav-item"><a class="nav-link" href="categories.html">Categories</a></li>
                <li class="nav-item"><a class="nav-link active" href="profile.php">Profile</a></li>
                <li class="nav-item"><a class="nav-link" href="login.html">Logout</a></li>
            </ul>
        </div>
    </div>
</nav>

<!-- PROFILE + CART SECTION -->
<section class="py-5">
    <div class="container">
        <div class="row g-4">

            <!-- PROFILE CARD -->
            <div class="col-md-4">
                <div class="card profile-card shadow p-4 text-center">
                    <i class="bi bi-person-circle profile-icon"></i>

                    <h4 class="mt-3">Welcome!</h4>
                    <p class="text-muted">Your profile details</p>

                    <hr>

                    <!-- STATIC USER INFO (can be dynamic later) -->
                    <p><strong>Username:</strong> User</p>
                    <p><strong>Email:</strong> user@gmail.com</p>
                    <p><strong>Mobile:</strong> +91-XXXXXXXXXX</p>
                    <p><strong>Gender:</strong> Female</p>

                    <a href="categories.html" class="btn btn-primary mt-3">
                        Browse Categories
                    </a>
                </div>
            </div>

            <!-- CART SECTION -->
            <div class="col-md-8">
                <div class="card cart-card shadow p-4">
                    <h4 class="mb-3">
                        <i class="bi bi-cart-check"></i> My Cart
                    </h4>

                    <!-- CART ITEM 1 -->
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <strong>Laptop</strong><br>
                            <small>₹500 / day</small>
                        </div>
                        <span class="badge bg-primary">1 Day</span>
                    </div>

                    <!-- CART ITEM 2 -->
                    <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                        <div>
                            <strong>DSLR Camera</strong><br>
                            <small>₹800 / day</small>
                        </div>
                        <span class="badge bg-primary">2 Days</span>
                    </div>

                    <!-- CART ITEM 3 -->
                    <div class="d-flex justify-content-between align-items-center py-2">
                        <div>
                            <strong>Drill Machine</strong><br>
                            <small>₹300 / day</small>
                        </div>
                        <span class="badge bg-primary">1 Day</span>
                    </div>

                    <hr>

                    <!-- TOTAL -->
                    <div class="d-flex justify-content-between">
                        <h5>Total</h5>
                        <h5>₹2400</h5>
                    </div>

                    <!-- ACTION BUTTONS -->
                    <div class="d-flex justify-content-end gap-2 mt-3">
                        <a href="categories.html" class="btn btn-outline-secondary">
                            Add More
                        </a>
                        <button class="btn btn-success">
                            Checkout
                        </button>
                    </div>

                </div>
            </div>

        </div>
    </div>
</section>

<!-- FOOTER -->
<footer class="bg-dark text-white text-center py-3">
    © 2025 RentIt. All Rights Reserved.
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
