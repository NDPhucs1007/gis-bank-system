<?php
session_start();

// Gọi file cấu hình database
require_once __DIR__ . '/config/database.php';
$conn = getDBConnection();

$error_message = '';
$success_message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Lấy dữ liệu và làm sạch cơ bản
    $tendangnhap = trim($_POST['tendangnhap']);
    $matkhau = $_POST['matkhau']; // Không trim password vì khoảng trắng cũng là ký tự
    $matkhau_nhaplai = $_POST['matkhau_nhaplai'];
    $role = 'user'; // Mặc định tất cả tài khoản đăng ký là 'user'

    // 2. Kiểm tra mật khẩu nhập lại
    if ($matkhau !== $matkhau_nhaplai) {
        $error_message = 'LỖI: Mật khẩu nhập lại không khớp.';
    } 
    // 3. Kiểm tra tên đăng nhập đã tồn tại chưa (Prepared Statement)
    else {
        $sql_check = "SELECT Tentk FROM taikhoan WHERE Tentk = ?";
        $stmt_check = $conn->prepare($sql_check);
        
        if ($stmt_check === false) {
            $error_message = 'LỖI: Không thể chuẩn bị câu lệnh. ' . $conn->error;
        } else {
            $stmt_check->bind_param("s", $tendangnhap);
            $stmt_check->execute();
            $result_check = $stmt_check->get_result();

            if ($result_check->num_rows > 0) {
                $error_message = 'LỖI: Tên tài khoản đã tồn tại. Vui lòng chọn tên khác.';
            } else {
                // 4. MÃ HÓA MẬT KHẨU BẰNG password_hash (AN TOÀN HƠN MD5)
                $hashed_password = password_hash($matkhau, PASSWORD_DEFAULT);
                
                // 5. CHÈN VÀO CSDL BẰNG PREPARED STATEMENT
                $sql_insert = "INSERT INTO taikhoan (Tentk, Matkhau, Role) VALUES (?, ?, ?)";
                $stmt_insert = $conn->prepare($sql_insert);
                
                if ($stmt_insert === false) {
                    $error_message = 'LỖI: Không thể chuẩn bị câu lệnh INSERT. ' . $conn->error;
                } else {
                    $stmt_insert->bind_param("sss", $tendangnhap, $hashed_password, $role);
                    
                    if ($stmt_insert->execute()) {
                        $_SESSION['message'] = 'ĐĂNG KÝ THÀNH CÔNG! Vui lòng đăng nhập.';
                        $stmt_insert->close();
                        header("Location: dangnhap.php");
                        exit();
                    } else {
                        // Kiểm tra xem có phải do trùng tài khoản không
                        if (strpos($stmt_insert->error, 'Duplicate') !== false) {
                            $error_message = 'LỖI: Tên tài khoản đã tồn tại. Vui lòng chọn tên khác.';
                        } else {
                            $error_message = 'LỖI: Không thể đăng ký tài khoản. ' . $stmt_insert->error;
                        }
                    }
                    $stmt_insert->close();
                }
            }
            $stmt_check->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng Ký Tài Khoản</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .login-container {
            background-color: #ffffff;
            padding: 30px 40px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 350px;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: bold;
        }
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
            font-size: 16px;
        }
        button {
            width: 100%;
            padding: 12px;
            background-color: #28a745;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #1e7e34;
        }
        .error-message {
            color: red;
            margin-top: -10px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
        }
        .success-message {
            color: #28a745;
            margin-top: -10px;
            margin-bottom: 20px;
            font-size: 14px;
            text-align: center;
            font-weight: bold;
        }
        .login-link { text-align: center; margin-top: 20px; font-size: 14px; }
        .login-link a { color: #007BFF; text-decoration: none; font-weight: bold; }
        .login-link a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Đăng Ký Tài Khoản</h2>
        <?php if (!empty($error_message)): ?>
            <p class="error-message"><?php echo $error_message; ?></p>
        <?php endif; ?>
        <?php if (!empty($success_message)): ?>
            <p class="success-message"><?php echo $success_message; ?></p>
        <?php endif; ?>
        
        <form action="dangky.php" method="POST">
            <div class="form-group">
                <label for="tendangnhap">Tên tài khoản</label>
                <input type="text" id="tendangnhap" name="tendangnhap" required>
            </div>
            <div class="form-group">
                <label for="matkhau">Mật khẩu</label>
                <input type="password" id="matkhau" name="matkhau" required>
            </div>
            <div class="form-group">
                <label for="matkhau_nhaplai">Nhập lại Mật khẩu</label>
                <input type="password" id="matkhau_nhaplai" name="matkhau_nhaplai" required>
            </div>
            <button type="submit">Đăng Ký</button>
        </form>
        
        <div class="login-link">
            Đã có tài khoản? <a href="dangnhap.php">Đăng nhập ngay</a>
        </div>
    </div>
</body>
</html>
