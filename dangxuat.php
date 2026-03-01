<?php
/**
 * Đóng cửa phiên làm việc an toàn
 * Xóa tất cả session và cookie, chuyển hướng về đăng nhập
 */

session_start();

// 1. Xóa tất cả biến session
$_SESSION = array();

// 2. Xóa cookie của session nếu có
if (ini_get("session.use_cookies")) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000,
        $params["path"], $params["domain"],
        $params["secure"], $params["httponly"]
    );
}

// 3. Hủy hoàn toàn phiên làm việc
session_destroy();

// 4. Quay về trang đăng nhập
header("Location: dangnhap.php");
exit;
?>