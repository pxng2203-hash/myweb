<?php 
session_start();
include 'confing.php';
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="homecafe.png">
</head>

<style>
body {
    background-color: #f9f5f0;
    font-family: 'Prompt', sans-serif;
    color: #4b3f32;
    
}

.container-box {
    background-color: #ffffff;
    border-radius: 20px;
    box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.1);
    padding: 150px;
    margin-top: 120px;
    max-width: 1400px;
    height : 700px;
}

.form-control {
    border-radius: 10px;
    border: 1px solid #cbbba0;
    background-color: #fdfaf6;
    transition: 0.3s;
}

.form-control:focus {
    border-color: #a87c55;
    box-shadow: 0 0 8px rgba(168, 124, 85, 0.4);
}

.btn-primary {
    background-color: #a87c55;
    border: none;
    border-radius: 12px;
    padding: 10px 20px;
}

.btn-primary:hover {
    background-color: #8b6547;
}

.btn-secondary {
    background-color: #d6b48f;
    border: none;
    border-radius: 12px;
    padding: 10px 20px;
    color: #3a2a1f;
}

.btn-secondary:hover {
    background-color: #c79c74;
}

body::before {
    content: "";
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background-image: url('cafe.jpeg');
    opacity: 0.08;
    z-index: -1;
}

</style>

<body>

    <div class="container container-box">

        <?php if (!empty($_SESSION['message'])): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <?= $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <h1 class="text-center mb-4">☕ Welcome to User Login ☕</h1>

        <div class="row justify-content-center">
            <div class="col-md-6">

                <form action="<?= $base_url . '/loginUser-form.php'; ?>" method="post">

                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control mb-3" required>

                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control mb-4" required>

                    <button class="btn btn-primary">เข้าสู่ระบบ</button>
                    <a href="<?= $base_url ?>/registerUser.php" class="btn btn-secondary">สมัครสมาชิก</a>
                    <a href="index.php" class="btn btn-secondary">HOME</a>

                </form>

            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
