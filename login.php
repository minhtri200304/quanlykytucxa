<?php
$curPageName = substr($_SERVER["SCRIPT_NAME"], strrpos($_SERVER["SCRIPT_NAME"], "/") + 1);
session_start();

if (isset($_POST['login'])) {
    $masv = $_POST['masv'];
    $mk = $_POST['matkhau'];
    $vt = $_POST['role'];

    try {
        $conn = new PDO('mysql:host=localhost;dbname=quanlykytuc01', 'root', '');
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        die("Kết nối cơ sở dữ liệu thất bại: " . $e->getMessage());
    }

    $sql = 'SELECT * FROM logins WHERE masv = :masv AND role = :role';
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':masv', $masv);
    $stmt->bindParam(':role', $vt);

    try {
        $stmt->execute();
        $user = $stmt->fetch();
    } catch (PDOException $e) {
        die("Truy vấn cơ sở dữ liệu thất bại: " . $e->getMessage());
    }

    if ($user && $mk == $user['matkhau']) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['masv'] = $user['masv'];
        $_SESSION['role'] = $user['role'];

        if ($vt == 'Admin') {
            header("Location: http://localhost/QuanLyKyTucXa01/students.php");
        } else {
            header("Location: DSphong(sv).php");
        }
        exit;
    } else {
        echo "<script> alert('Đăng nhập thất bại. Vui lòng kiểm tra thông tin của bạn.')</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập</title>
    <link rel="stylesheet" href="./style/style.css">
    <link rel="stylesheet" href="./style/dist/output.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" />
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f8f9fa;
            background-image: url('images/BOTT0572(1).jpg');
            background-size: cover;
            background-position: center;
        }

        .login-container {
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            padding: 0px;
            width: 500px;
        }

        .login-container h1 {
            color: #dc3545;
            font-size: 24px;
            margin-bottom: 20px;
            margin-left: 200px;
            margin-top: 20px;
        }

        .login-form table {
            width: 100%;
        }

        .login-form input {
            width: calc(100% - 10px);
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
            box-sizing: border-box;
        }

        .login-form input[type="submit"] {
            background-color: #dc3545;
            color: #fff;
            cursor: pointer;
        }

        .password-wrapper {
            position: relative;
        }

        .toggle-icon {
            position: absolute;
            right: 36px;
            top: 18px;
            cursor: pointer;
            user-select: none;
            font-size: 18px;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <div class="login-form">
            <h1>Đăng nhập</h1>
            <form action="http://localhost/QuanLyKyTucXa01/login.php" method="post">
                <table border="0" align="center">
                    <tr>
                        <td>Mã sinh viên</td>
                        <td>
                            <input type="text" name="masv" required>
                        </td>   
                    </tr>
                    <tr>
                        <td>Mật khẩu</td>
                        <td class="password-wrapper">
                            <input type="password" name="matkhau" id="matkhau" required>
                            <span class="toggle-icon" onclick="togglePassword()"> 👁️‍🗨️</span>
                        </td>
                    </tr>
                    <tr>
                        <td>Vai trò</td>
                        <td>
                            <select name="role" required>
                                <option value="Admin">Admin</option>
                                <option value="sinhvien">Sinh viên</option>
                            </select>
                        </td>
                    </tr>
                    <tr>
                        <td></td>
                        <td>
                            <input type="submit" name="login" value="Đăng nhập">
                        </td>
                    </tr>
                </table>
            </form>
        </div>
    </div>

    <script>
        function togglePassword() {
            const input = document.getElementById("matkhau");
            input.type = input.type === "password" ? "text" : "password";
        }
    </script>
</body>
</html>
