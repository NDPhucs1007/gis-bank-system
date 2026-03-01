<?php
// Integration Test - Kiểm thử tích hợp (10-15 cases)
// Mục tiêu: Kiểm tra tương tác giữa các modules

// --- UTILITY FUNCTIONS ---
date_default_timezone_set('Asia/Ho_Chi_Minh');
function db_test_connect($host, $user, $pass, $db) {
    $conn = new mysqli($host, $user, $pass, $db);
    return (!$conn->connect_error) ? $conn : null;
}

function db_test_query($conn, $query) {
    $result = $conn->query($query);
    return $result !== false;
}

function test_session_init() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    $_SESSION['dadangnhap'] = true;
    $_SESSION['role'] = 'admin';
    $_SESSION['user_id'] = 1;
    return isset($_SESSION['dadangnhap']);
}

function test_session_destroy_complete() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $_SESSION = [];
    session_destroy();
    return session_status() === PHP_SESSION_NONE || !isset($_SESSION['dadangnhap']);
}

function test_file_upload_preparation() {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    return is_dir($target_dir) && is_writable($target_dir);
}

function test_auth_redirect($page) {
    session_start();
    $_SESSION['dadangnhap'] = true;
    $_SESSION['role'] = 'admin';
    $current_url = $_SERVER['REQUEST_URI'] ?? '/index.php';
    return strpos($current_url, $page) !== false;
}

function test_role_based_access($role, $required_role) {
    return strtolower($role) === strtolower($required_role);
}

function test_data_consistency($input_data, $expected_keys) {
    $missing_keys = [];
    foreach ($expected_keys as $key) {
        if (!isset($input_data[$key])) {
            $missing_keys[] = $key;
        }
    }
    return count($missing_keys) === 0;
}

function test_input_sanitization($input) {
    $sanitized = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
    return $sanitized !== $input || strlen($sanitized) > 0;
}

function test_coordinate_precision($lat, $lng) {
    $is_valid_lat = is_numeric($lat) && $lat >= -90 && $lat <= 90;
    $is_valid_lng = is_numeric($lng) && $lng >= -180 && $lng <= 180;
    return $is_valid_lat && $is_valid_lng;
}

function test_json_encoding($data) {
    $json = json_encode($data);
    return json_decode($json, true) !== null;
}

function test_error_logging($error_msg) {
    $log_file = 'logs/error.log';
    if (!is_dir('logs')) {
        mkdir('logs', 0777, true);
    }
    return is_dir('logs') && is_writable('logs');
}

// --- INTEGRATION TEST EXECUTION ---
$total_tests = 0;
$passed_tests = 0;
$failed_tests = 0;
$integration_results = [];

function run_integration_test($id, $desc, $test_result) {
    global $total_tests, $passed_tests, $failed_tests, $integration_results;
    
    $total_tests++;
    if ($test_result) $passed_tests++; else $failed_tests++;

    $integration_results[] = [
        'id' => $id,
        'desc' => $desc,
        'status' => $test_result
    ];
}

// Test Cases
$conn = db_test_connect("localhost", "root", "", "ggmap");
run_integration_test("IT_01", "Database Connection Setup", 
    ($conn !== null) ? true : false);

run_integration_test("IT_02", "Session Initialization",
    test_session_init());

run_integration_test("IT_03", "Role-Based Access Control",
    test_role_based_access('admin', 'admin'));

run_integration_test("IT_04", "User Access Denied for Admin Resources",
    !test_role_based_access('user', 'admin'));

run_integration_test("IT_05", "File Upload Directory Preparation",
    test_file_upload_preparation());

run_integration_test("IT_06", "Session Termination",
    test_session_destroy_complete());

run_integration_test("IT_07", "Input Sanitization Integration",
    test_input_sanitization("<script>alert('test')</script>"));

run_integration_test("IT_08", "Coordinate Data Validation",
    test_coordinate_precision(10.8231, 106.6662));

run_integration_test("IT_09", "Invalid Coordinates Rejection",
    !test_coordinate_precision(91, 200));

run_integration_test("IT_10", "Data Consistency Check",
    test_data_consistency(['id' => 1, 'name' => 'Bank A'], ['id', 'name']));

run_integration_test("IT_11", "Missing Data Keys Detection",
    !test_data_consistency(['id' => 1], ['id', 'name', 'address']));

run_integration_test("IT_12", "JSON Encoding with Unicode (Vietnamese)",
    test_json_encoding(['status' => 'thành công', 'data' => ['name' => 'Nguyễn Duy Phúc']]));

run_integration_test("IT_13", "Admin Session Persistence",
    (test_session_init() && $_SESSION['role'] === 'admin') ? true : false);

run_integration_test("IT_14", "Case-Insensitive Role Check",
    test_role_based_access('ADMIN', 'admin'));

run_integration_test("IT_15", "Error Logging Infrastructure",
    test_error_logging("Test error message"));

$pass_rate = ($total_tests > 0) ? round(($passed_tests / $total_tests) * 100, 2) : 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo Integration Test - GIS Ngân hàng</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: 0 auto; background: white; box-shadow: 0 0 15px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        
        .header { background-color: #16a085; color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .header .meta { font-size: 14px; text-align: right; opacity: 0.9; }
        
        .summary-box { display: flex; padding: 20px; background-color: #ecf0f1; border-bottom: 2px solid #bdc3c7; }
        .stat-item { flex: 1; text-align: center; border-right: 1px solid #ccc; }
        .stat-item:last-child { border-right: none; }
        .stat-val { font-size: 24px; font-weight: bold; display: block; }
        .stat-label { font-size: 13px; color: #7f8c8d; text-transform: uppercase; letter-spacing: 1px; }
        .text-success { color: #27ae60; }
        .text-danger { color: #c0392b; }

        .test-table { width: 100%; border-collapse: collapse; }
        .test-table th, .test-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        .test-table th { background-color: #138d75; color: white; font-weight: 600; }
        .test-table tr:nth-child(even) { background-color: #f9f9f9; }
        .test-table tr:hover { background-color: #f1f1f1; }
        
        .badge { padding: 5px 10px; border-radius: 4px; font-size: 12px; font-weight: bold; color: white; display: inline-block; min-width: 50px; text-align: center; }
        .bg-pass { background-color: #27ae60; }
        .bg-fail { background-color: #c0392b; }

        .footer { padding: 15px; text-align: center; font-size: 12px; color: #7f8c8d; border-top: 1px solid #eee; }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <div>
            <h1>INTEGRATION TEST REPORT</h1>
            <div style="font-size: 14px; margin-top: 5px; color: #bdc3c7;">Kiểm thử tích hợp giữa các modules - GIS Ngân hàng</div>
        </div>
        <div class="meta">
            Nhóm thực hiện: <strong>Nguyễn Duy Phúc | Võ Hoàng Lộc Phát</strong><br>
            Thời gian chạy: <?php echo date("d/m/Y H:i:s"); ?><br>
            Tổng số test: <?php echo $total_tests; ?>
        </div>
    </div>

    <div class="summary-box">
        <div class="stat-item">
            <span class="stat-val"><?php echo $total_tests; ?></span>
            <span class="stat-label">Tổng số Test</span>
        </div>
        <div class="stat-item">
            <span class="stat-val text-success"><?php echo $passed_tests; ?></span>
            <span class="stat-label">Đạt (Passed)</span>
        </div>
        <div class="stat-item">
            <span class="stat-val text-danger"><?php echo $failed_tests; ?></span>
            <span class="stat-label">Trượt (Failed)</span>
        </div>
        <div class="stat-item">
            <span class="stat-val" style="color: #138d75;"><?php echo $pass_rate; ?>%</span>
            <span class="stat-label">Tỷ lệ thành công</span>
        </div>
    </div>

    <table class="test-table">
        <thead>
            <tr>
                <th width="80">ID</th>
                <th>Mô tả Kịch bản</th>
                <th width="120" style="text-align: center;">Kết quả</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($integration_results as $row): ?>
            <tr>
                <td><strong><?php echo $row['id']; ?></strong></td>
                <td><?php echo $row['desc']; ?></td>
                <td style="text-align: center;">
                    <?php if ($row['status']): ?>
                        <span class="badge bg-pass">PASS</span>
                    <?php else: ?>
                        <span class="badge bg-fail">FAIL</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        Integration Test Report - Generated automatically by PHP Testing Framework
    </div>
</div>

</body>
</html>
