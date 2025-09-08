<?php
session_start();
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    $stmt = $conn->prepare("SELECT * FROM users WHERE username = ? LIMIT 1");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (md5($password) === $user['password']) {
            $_SESSION['username'] = $user['username'];
            $_SESSION['role'] = strtolower($user['role']); // admin atau user

            // Redirect sesuai role
            if ($_SESSION['role'] === "admin") {
                header("Location: dashboard.php");
            } else {
                header("Location: form.php");
            }
            exit(); // wajib exit() setelah header
        } else {
            // Password salah
            echo "<script>alert('❌ Password salah!'); window.location.href='login.php';</script>";
            exit();
        }
    } else {
        // Username tidak ditemukan
        echo "<script>alert('❌ Username tidak ditemukan!'); window.location.href='login.php';</script>";
        exit();
    }
}

?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Login</title>
<style>
body {
    font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    background: linear-gradient(135deg, #1e00ff, #ff4081);
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
    margin: 0;
}
.container {
    background: rgba(255,255,255,0.9);
    padding: 30px;
    border-radius: 15px;
    box-shadow: 0 8px 25px rgba(0,0,0,0.3);
    text-align: center;
    width: 90%;
    max-width: 400px;
}
.title {
    font-size: 26px;
    font-weight: bold;
    margin-bottom: 25px;
    border-right: 3px solid #333;
    width: 0;
    overflow: hidden;
    white-space: nowrap;
    animation: typing 2.5s steps(30, end) forwards, blink 0.8s infinite;
    margin-left: auto;
    margin-right: auto;
}
input#username{
    width: 94%;
}
input#password{
    width: 94%;
}
@keyframes typing { from { width: 0 } to { width: 200px } }
@keyframes blink { 0%,100% {border-color: transparent;} 50% {border-color:#333;} }

input { width: 100%; padding: 12px; margin-bottom: 18px; border-radius: 8px; border: 1px solid #ccc; font-size: 15px; }
input:focus { border-color: #6200ea; outline:none; box-shadow: 0 0 8px rgba(98,0,234,0.4); }
button { width: 100%; padding: 12px; background: linear-gradient(90deg,#6200ea,#ff4081); color:#fff; font-weight:bold; border:none; border-radius:8px; cursor:pointer; font-size:16px; }
button:hover { transform: scale(1.05); box-shadow:0 6px 18px rgba(98,0,234,0.4);}
</style>
</head>
<body>
<div class="container">
    <div class="title">Masuk ke Akun</div>
    <form method="post">
        <label>Username</label>
        <input type="text" id="username" name="username" required>
        <label>Password</label>
        <input type="password" id="password" name="password" required>
        <button type="submit">Masuk</button>
    </form>
</div>
</body>
</html>
