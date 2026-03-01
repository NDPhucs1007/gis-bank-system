<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Gọi file cấu hình database
require_once __DIR__ . '/config/database.php';
$conn = getDBConnection();

$error_message = '';
$success_message = '';

if (isset($_SESSION['message'])) {
    $success_message = $_SESSION['message'];
    unset($_SESSION['message']);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 1. Lấy dữ liệu và làm sạch cơ bản
    $tendangnhap = trim($_POST['tendangnhap']);
    $matkhau = $_POST['matkhau']; // Không trim password

    // 2. SỬ DỤNG PREPARED STATEMENT ĐỂ TÌM USER (Chỉ tìm bằng username)
    $sql = "SELECT Tentk, Matkhau, Role FROM taikhoan WHERE Tentk = ?";
    $stmt = $conn->prepare($sql);
    
    if ($stmt === false) {
        $error_message = 'LỖI: Không thể chuẩn bị câu lệnh. ' . $conn->error;
    } else {
        $stmt->bind_param("s", $tendangnhap);
        $stmt->execute();
        $result = $stmt->get_result();

        // 3. KIỂM TRA XEM CÓ TÌM THẤY USER KHÔNG
        if ($result->num_rows === 1) {
            $user_data = $result->fetch_assoc();
            
            // 4. SO SÁNH MẬT KHẨU BĂM BẰNG password_verify
            // Kiểm tra xem password nhập vào có khớp với cái mã băm trong DB không
            if (password_verify($matkhau, $user_data['Matkhau'])) {
                
                // 5. BẢO MẬT SESSION
                // Tái tạo ID session để tránh Session Fixation Attack
                session_regenerate_id(true);
                
                $_SESSION['dadangnhap'] = true;
                $_SESSION['tentaikhoan'] = $user_data['Tentk'];
                $_SESSION['role'] = $user_data['Role'];
                
                header("Location: index.php");
                exit();
            } else {
                // Mật khẩu không khớp
                $error_message = "Tên đăng nhập hoặc mật khẩu không chính xác.";
            }
        } else {
            // Không tìm thấy user
            $error_message = "Tên đăng nhập hoặc mật khẩu không chính xác.";
        }
        $stmt->close();
    }
}

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đăng nhập Hệ thống GIS Ngân hàng</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-image: url('https://i.pinimg.com/1200x/47/32/d5/4732d5cb6a68fe23b09bb6ede9a0e062.jpg');
            background-size: cover; 
            background-position: center center;
            background-repeat: no-repeat;
            background-attachment: fixed;
            image-rendering: -webkit-optimize-contrast;
            
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            overflow: hidden;
        }

        /* Lớp phủ màu xanh tối giúp ảnh nền dịu lại và chữ nổi bật hơn */
        body::before {
            content: "";
            position: absolute;
            top: 0; left: 0; width: 100%; height: 100%;
            background: rgba(0, 10, 30, 0.4); 
            z-index: 1;
        }

        .login-container {
            position: relative;
            z-index: 2;
            /* Hiệu ứng kính mờ (Glassmorphism) */
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.5);
            width: 90%;
            max-width: 400px;
            color: white;
        }

        h2 {
            text-align: center;
            color: #ffffff;
            margin-bottom: 30px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }

        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 10px;
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            font-weight: 500;
        }

        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 10px;
            color: white;
            font-size: 16px;
            outline: none;
            transition: all 0.3s ease;
        }

        input:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: #00d2ff;
            box-shadow: 0 0 10px rgba(0, 210, 255, 0.5);
        }

        /* Chỉnh màu icon/text trong placeholder */
        ::placeholder { color: rgba(255, 255, 255, 0.6); }

        button {
            width: 100%;
            padding: 14px;
            /* Màu Gradient xanh phối hợp với ảnh nền */
            background: linear-gradient(135deg, #00d2ff 0%, #3a7bd5 100%);
            color: #fff;
            border: none;
            border-radius: 10px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            text-transform: uppercase;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 10px;
        }

        button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(58, 123, 213, 0.4);
            background: linear-gradient(135deg, #3a7bd5 0%, #00d2ff 100%);
        }

        button:active { transform: translateY(0); }

        .error-message {
            background: rgba(255, 71, 71, 0.2);
            border-left: 4px solid #ff4747;
            padding: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            border-radius: 4px;
        }

        .success-message {
            background: rgba(40, 167, 69, 0.2);
            border-left: 4px solid #28a745;
            padding: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            border-radius: 4px;
        }

        .register-link { 
            text-align: center; 
            margin-top: 25px; 
            font-size: 14px;
            color: rgba(255,255,255,0.7);
        }

        .register-link a { 
            color: #00d2ff; 
            text-decoration: none; 
            font-weight: bold; 
        }

        .register-link a:hover { 
            text-decoration: underline; 
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2>Đăng nhập</h2>
        
        <?php if (!empty($error_message)): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <?php if (!empty($success_message)): ?>
            <div class="success-message"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <form action="dangnhap.php" method="POST">
            <div class="form-group">
                <label for="tendangnhap">Tên tài khoản</label>
                <input type="text" id="tendangnhap" name="tendangnhap" placeholder="Nhập tên đăng nhập..." required>
            </div>
            <div class="form-group">
                <label for="matkhau">Mật khẩu</label>
                <input type="password" id="matkhau" name="matkhau" placeholder="Nhập mật khẩu..." required>
            </div>
            <button type="submit">Xác nhận Đăng nhập</button>
        </form>
        
        <div class="register-link">
            Chưa có tài khoản? <a href="dangky.php">Đăng ký ngay</a>
        </div>
    </div>
</body>
</html>