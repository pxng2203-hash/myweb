<?php 
session_start();
include 'confing.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <script src="assets/js/scriptR.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="homecafe.png">
</head>

<style>
body {
    background-color: #f9f5f0;
    font-family: 'Prompt', sans-serif;
    color: #4b3f32;
}

.container {
    background-color: #ffffff;
    border-radius: 20px;
    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
    padding: 50px;
    margin-top: 80px;
    transition: transform 0.3s ease;
}

.container:hover {
    transform: translateY(-3px);
}

h1 {
    text-align: center;
    color: #3e2f24;
    margin-bottom: 30px;
    font-weight: 600;
}

.form-label {
    font-weight: 500;
    color: #5c4b3c;
}

.form-control {
    border-radius: 10px;
    border: 1px solid #cbbba0;
    background-color: #fdfaf6;
    transition: box-shadow 0.3s, border-color 0.3s;
}

.form-control:focus {
    box-shadow: 0 0 8px rgba(168, 124, 85, 0.4);
    border-color: #a87c55;
}

input[type="file"] {
    background-color: #fdfaf6;
    border: 1px solid #cbbba0;
    padding: 10px;
    border-radius: 10px;
}

.btn-primary {
    background-color: #a87c55;
    border: none;
    border-radius: 12px;
    padding: 10px 20px;
    transition: background-color 0.3s, transform 0.2s;
}

.btn-primary:hover {
    background-color: #8b6547;
    transform: translateY(-2px);
}

.btn-warning {
    background-color: #d6b48f;
    border: none;
    border-radius: 12px;
    color: #3a2a1f;
    transition: background-color 0.3s, transform 0.2s;
}

.btn-warning:hover {
    background-color: #c79c74;
    transform: translateY(-2px);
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
    <div class="container">

        <?php if (!empty($_SESSION['message'])): ?>
            <div class="alert alert-warning alert-dismissible fade show my-5" role="alert">
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>

        <h1 class="text-center mt-5">🍰 Register for Coffee Club ☕</h1> 

        <div class="row d-flex align-items-center justify-content-center" style="height: 640px;">
            <div class="col-sm-5">

                <!-- เพิ่ม enctype เพื่อรองรับไฟล์ -->
                <form action="<?php echo $base_url . '/register-form.php'; ?>" 
                      method="post" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="fullname" class="form-label">Full Name</label>
                        <input type="text" name="fullname" id="fullname" class="form-control" required>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Address</label>
                        <textarea name="address" id="address" class="form-control" required></textarea>
                    </div>

                    <!-- ⭐ เพิ่มอัปโหลดรูปโปรไฟล์ -->
                    <div class="mb-3">
                        <label for="profile" class="form-label">Profile Picture</label>
                        <input type="file" name="profile" id="profile" class="form-control" accept="image/*">
                    </div>

                    <button type="submit" class="btn btn-primary">Submit</button>
                    <a href="<?php echo $base_url . '/Login.php'; ?>" class="btn btn-warning">ไปที่หน้าเข้าสู่ระบบ</a>

                </form>

            </div>
        </div>
    </div>
    
<script src="scriptR.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 
