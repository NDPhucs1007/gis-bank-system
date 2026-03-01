<?php
/**
 * Cấu hình kết nối Database
 * File này chứa các thông tin kết nối cơ sở dữ liệu
 * Không commit file này vào version control
 */

define('DB_SERVER', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'ggmap');

/**
 * Hàm lấy kết nối database
 * @return mysqli Database connection object
 */
function getDBConnection() {
    static $conn = null;
    
    if ($conn === null) {
        $conn = new mysqli(DB_SERVER, DB_USER, DB_PASS, DB_NAME);
        
        if ($conn->connect_error) {
            die("<script>alert('LỖI KẾT NỐI CSDL: Vui lòng kiểm tra XAMPP/WAMP và thông số kết nối.');</script>");
        }
        
        // Thiết lập charset UTF-8MB4
        $conn->set_charset("utf8mb4");
    }
    
    return $conn;
}

// Khởi tạo kết nối
$conn = getDBConnection();
?>
