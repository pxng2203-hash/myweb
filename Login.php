<?php 
session_start();
include 'confing.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="assets/js/script.js"></script>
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
    box-shadow: 0px 10px 25px rgba(0, 0, 0, 0.1);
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
    margin-bottom: 25px;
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

.btn-danger {
    background-color: #d6b48f;
    border: none;
    border-radius: 12px;
    color: #3a2a1f;
    transition: background-color 0.3s, transform 0.2s;
}

.btn-danger:hover {
    background-color: #c79c74;
    transform: translateY(-2px);
}

.alert {
    border-radius: 12px;
    font-size: 0.95rem;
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
@keyframes steamMove {
    0% { transform: translate(-50%, -20%); }
    50% { transform: translate(20%, -60%); }
    100% { transform: translate(-50%, -20%); }
}


</style>

<body>
    <br>
    <div class="container">
        <?php if (!empty($_SESSION['message'])): ?>
            <div class="alert alert-warning alert-dismissible fade show my-5" role="alert">
                <?php echo $_SESSION['message']; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['message']); ?>
        <?php endif; ?>
        
        <h1 class="text-center mt-5">☕ Welcome to Admin Coffee Login ☕</h1>

        <div class="row d-flex align-items-center justify-content-center" style="height: 550px;">
            <div class="col-sm-5">
                <form action="<?php echo $base_url . '/login-form.php'; ?>" method="post">
                    <div class="mb-3">
                        <label for="username" class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label for="password" class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary">เข้าสู่ระบบ</button>
                    <a href="<?php echo $base_url . '/register.php'; ?>" class="btn btn-danger">ไปที่หน้าลงทะเบียน</a>
                    <a class="btn btn-danger" href="index.php">HOME</a>
                </form>
            </div>
        </div>
    </div>
        
    <script src="script.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>
