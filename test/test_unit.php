<?php
// Mục tiêu: Kiểm thử đơn vị (Unit Test)

// --- 1. KHU VỰC LOGIC ---
date_default_timezone_set('Asia/Ho_Chi_Minh');
function validate_username($user) {
    if (empty($user)) return "Empty";
    if (strlen($user) < 3) return "TooShort";
    if (!preg_match('/^[a-zA-Z0-9_]+$/', $user)) return "InvalidChars";
    return "Valid";
}

function validate_password($pass, $repass) {
    if (empty($pass)) return "Empty";
    if ($pass !== $repass) return "NotMatch";
    if (strlen($pass) < 6) return "Weak";
    return "Valid";
}

function validate_coordinates($lat, $lng) {
    if (!is_numeric($lat) || !is_numeric($lng)) return "NotNumber";
    if ($lat < -90 || $lat > 90) return "InvalidLat";
    if ($lng < -180 || $lng > 180) return "InvalidLng";
    return "Valid";
}

function check_role_access($current_role, $required_role) {
    return strtolower($current_role) === strtolower($required_role);
}

// Biến đếm thống kê
$total_tests = 0;
$passed_tests = 0;
$failed_tests = 0;
$results = [];

// Hàm chạy test và lưu vào mảng thay vì echo ngay
function run_test($id, $desc, $input_desc, $expected, $actual) {
    global $total_tests, $passed_tests, $failed_tests, $results;
    
    // Xử lý hiển thị boolean
    $disp_expected = is_bool($expected) ? ($expected ? 'TRUE' : 'FALSE') : $expected;
    $disp_actual = is_bool($actual) ? ($actual ? 'TRUE' : 'FALSE') : $actual;

    $is_pass = ($expected === $actual);
    
    $total_tests++;
    if ($is_pass) $passed_tests++; else $failed_tests++;

    $results[] = [
        'id' => $id,
        'desc' => $desc,
        'input' => $input_desc,
        'expected' => $disp_expected,
        'actual' => $disp_actual,
        'status' => $is_pass
    ];
}

// --- 2. THỰC THI TEST CASE ---
run_test("UT_01", "Check User Rỗng", "User=''", "Empty", validate_username(""));
run_test("UT_02", "Check User Quá ngắn", "User='ab'", "TooShort", validate_username("ab"));
run_test("UT_03", "Check User Ký tự đặc biệt", "User='admin@'", "InvalidChars", validate_username("admin@"));
run_test("UT_04", "Check User Hợp lệ", "User='admin123'", "Valid", validate_username("admin123"));
run_test("UT_05", "Check User Có khoảng trắng", "User='ad min'", "InvalidChars", validate_username("ad min"));

run_test("UT_06", "Check Pass Rỗng", "Pass=''", "Empty", validate_password("", ""));
run_test("UT_07", "Check Pass Không khớp", "P='123', Re='456'", "NotMatch", validate_password("123", "456"));
run_test("UT_08", "Check Pass Quá ngắn", "P='123', Re='123'", "Weak", validate_password("123", "123"));
run_test("UT_09", "Check Pass Hợp lệ", "P='123456', Re='123456'", "Valid", validate_password("123456", "123456"));

run_test("UT_10", "Check Lat không phải số", "Lat='abc'", "NotNumber", validate_coordinates("abc", 105));
run_test("UT_11", "Check Lng không phải số", "Lng='xyz'", "NotNumber", validate_coordinates(10, "xyz"));
run_test("UT_12", "Check Lat vượt giới hạn", "Lat=95", "InvalidLat", validate_coordinates(95, 105));
run_test("UT_13", "Check Lat dưới giới hạn", "Lat=-91", "InvalidLat", validate_coordinates(-91, 105));
run_test("UT_14", "Check Lng vượt giới hạn", "Lng=181", "InvalidLng", validate_coordinates(10, 181));
run_test("UT_15", "Check Tọa độ Hợp lệ", "Lat=10.5, Lng=106.5", "Valid", validate_coordinates(10.5, 106.5));

run_test("UT_16", "Admin truy cập Admin", "Cur='admin', Req='admin'", true, check_role_access('admin', 'admin'));
run_test("UT_17", "User truy cập Admin", "Cur='user', Req='admin'", false, check_role_access('user', 'admin'));
run_test("UT_18", "Admin (hoa) truy cập Admin", "Cur='ADMIN', Req='admin'", true, check_role_access('ADMIN', 'admin'));
run_test("UT_19", "Khách truy cập Admin", "Cur='', Req='admin'", false, check_role_access('', 'admin'));
run_test("UT_20", "User truy cập User", "Cur='user', Req='user'", true, check_role_access('user', 'user'));

// --- 3. THÊM TESTCASE MỚI (UT_21-UT_25) ---
// Test Email Validation
function validate_email($email) {
    if (empty($email)) return "Empty";
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return "Invalid";
    return "Valid";
}

// Test Phone Validation
function validate_phone($phone) {
    if (empty($phone)) return "Empty";
    if (!preg_match('/^[0-9]{10,11}$/', $phone)) return "InvalidFormat";
    return "Valid";
}

// Test String Sanitization
function sanitize_input($input) {
    $trimmed = trim($input);
    $sanitized = htmlspecialchars($trimmed, ENT_QUOTES, 'UTF-8');
    return $sanitized;
}

// Test Coordinate Format
function format_coordinates($lat, $lng) {
    if (!is_numeric($lat) || !is_numeric($lng)) return "Invalid";
    $formatted_lat = round((float)$lat, 6);
    $formatted_lng = round((float)$lng, 6);
    return ($formatted_lat . "," . $formatted_lng);
}

run_test("UT_21", "Email Rỗng", "Email=''", "Empty", validate_email(""));
run_test("UT_22", "Email Hợp lệ", "Email='admin@bank.vn'", "Valid", validate_email("admin@bank.vn"));
run_test("UT_23", "Email Sai định dạng", "Email='admin@'", "Invalid", validate_email("admin@"));
run_test("UT_24", "Phone Hợp lệ", "Phone='0912345678'", "Valid", validate_phone("0912345678"));
run_test("UT_25", "Phone Quá ngắn", "Phone='091'", "InvalidFormat", validate_phone("091"));

// Tính tỷ lệ
$pass_rate = ($total_tests > 0) ? round(($passed_tests / $total_tests) * 100, 2) : 0;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Báo cáo Unit Test - GIS Ngân hàng</title>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f4f6f9; color: #333; margin: 0; padding: 20px; }
        .container { max-width: 1100px; margin: 0 auto; background: white; box-shadow: 0 0 15px rgba(0,0,0,0.1); border-radius: 8px; overflow: hidden; }
        
        /* Header */
        .header { background-color: #2c3e50; color: white; padding: 20px; display: flex; justify-content: space-between; align-items: center; }
        .header h1 { margin: 0; font-size: 24px; }
        .header .meta { font-size: 14px; text-align: right; opacity: 0.9; }
        
        /* Summary Box */
        .summary-box { display: flex; padding: 20px; background-color: #ecf0f1; border-bottom: 2px solid #bdc3c7; }
        .stat-item { flex: 1; text-align: center; border-right: 1px solid #ccc; }
        .stat-item:last-child { border-right: none; }
        .stat-val { font-size: 24px; font-weight: bold; display: block; }
        .stat-label { font-size: 13px; color: #7f8c8d; text-transform: uppercase; letter-spacing: 1px; }
        .text-success { color: #27ae60; }
        .text-danger { color: #c0392b; }

        /* Table */
        .test-table { width: 100%; border-collapse: collapse; }
        .test-table th, .test-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #ddd; }
        .test-table th { background-color: #34495e; color: white; font-weight: 600; font-size: 14px; }
        .test-table tr:nth-child(even) { background-color: #f9f9f9; }
        .test-table tr:hover { background-color: #f1f1f1; }
        
        /* Status Badges */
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
            <h1>UNIT TEST REPORT</h1>
            <div style="font-size: 14px; margin-top: 5px; color: #bdc3c7;">Dự án: Hệ thống GIS Ngân hàng (Google Map Stewie)</div>
        </div>
        <div class="meta">
            Nhóm thực hiện: <strong>Nguyễn Duy Phúc | Võ Hoàng Lộc Phát</strong><br>
            Ngày chạy: <?php echo date("d/m/Y H:i:s"); ?><br>
            Môi trường: PHP <?php echo phpversion(); ?>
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
            <span class="stat-val" style="color: #2980b9;"><?php echo $pass_rate; ?>%</span>
            <span class="stat-label">Tỷ lệ thành công</span>
        </div>
    </div>

    <table class="test-table">
        <thead>
            <tr>
                <th width="80">ID</th>
                <th>Mô tả Kịch bản (Description)</th>
                <th>Dữ liệu đầu vào (Input)</th>
                <th>Mong đợi (Expected)</th>
                <th>Thực tế (Actual)</th>
                <th width="100" style="text-align: center;">Trạng thái</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($results as $row): ?>
            <tr>
                <td><strong><?php echo $row['id']; ?></strong></td>
                <td><?php echo $row['desc']; ?></td>
                <td><code style="background: #eee; padding: 2px 5px; border-radius: 3px; color: #c7254e;"><?php echo $row['input']; ?></code></td>
                <td><?php echo $row['expected']; ?></td>
                <td><?php echo $row['actual']; ?></td>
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
        Generated automatically by Custom PHP Unit Testing Script created by Nguyen Duy Phuc.
    </div>
</div>

</body>
</html>