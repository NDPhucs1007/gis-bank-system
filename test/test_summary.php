<?php
// FILE: test_summary.php
// Tóm tắt tất cả các loại test
// Mục tiêu: Dashboard chính để theo dõi tiến độ kiểm thử
date_default_timezone_set('Asia/Ho_Chi_Minh');
$test_types = [
    [
        'type' => 'Unit Test',
        'file' => 'test_unit.php',
        'count' => 25,
        'description' => 'Kiểm thử các hàm/module riêng lẻ',
        'focus' => 'Validation, Logic, Functions',
        'scope' => 'Xác thực username, password, tọa độ, quyền truy cập, email, phone',
        'tools' => 'PHP Native, Assert'
    ],
    [
        'type' => 'Integration Test',
        'file' => 'test_integration.php',
        'count' => 15,
        'description' => 'Kiểm thử tương tác giữa các module',
        'focus' => 'Database, Session, File Handling, Security',
        'scope' => 'Kết nối DB, Session management, Upload file, RBAC, Data consistency',
        'tools' => 'PHP mysqli, Session'
    ],
    [
        'type' => 'System Test',
        'file' => 'test_system.php',
        'count' => 15,
        'description' => 'Kiểm thử toàn bộ hệ thống',
        'focus' => 'Workflow, User Interface, Performance, Database',
        'scope' => 'Login, Map display, CRUD, Image upload, Map navigation, Permissions',
        'tools' => 'Manual Testing, Browser'
    ],
    [
        'type' => 'User Acceptance Test',
        'file' => 'test_ua.php',
        'count' => 15,
        'description' => 'Kiểm thử từ góc độ người dùng',
        'focus' => 'User Experience, Business Requirements, Usability',
        'scope' => 'Registration, Login, Search, CRUD operations, Mobile, Accessibility',
        'tools' => 'Manual Testing, User Feedback'
    ]
];

$total_all_tests = array_sum(array_column($test_types, 'count'));
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Test Summary Dashboard - GIS Ngân hàng</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: #333; 
            padding: 30px 20px;
        }
        
        .container { 
            max-width: 1200px; 
            margin: 0 auto;
        }
        
        .header {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            text-align: center;
        }
        
        .header h1 {
            font-size: 32px;
            color: #667eea;
            margin-bottom: 10px;
        }
        
        .header p {
            font-size: 16px;
            color: #666;
            margin-bottom: 15px;
        }
        
        .header-stats {
            display: flex;
            justify-content: space-around;
            margin-top: 20px;
            border-top: 2px solid #eee;
            padding-top: 20px;
        }
        
        .stat-box {
            text-align: center;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: bold;
            color: #667eea;
        }
        
        .stat-label {
            font-size: 12px;
            color: #999;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-top: 5px;
        }
        
        .test-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .test-card {
            background: white;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        
        .test-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
        }
        
        .test-card-header {
            display: flex;
            align-items: center;
            margin-bottom: 15px;
        }
        
        .test-icon {
            font-size: 32px;
            margin-right: 15px;
        }
        
        .test-card-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        
        .test-count {
            font-size: 24px;
            font-weight: bold;
            color: #667eea;
            margin-bottom: 15px;
        }
        
        .test-description {
            font-size: 13px;
            color: #666;
            line-height: 1.5;
            margin-bottom: 12px;
            padding-bottom: 12px;
            border-bottom: 1px solid #eee;
        }
        
        .test-detail {
            font-size: 12px;
            color: #888;
            margin-bottom: 8px;
        }
        
        .test-detail-label {
            font-weight: bold;
            color: #333;
        }
        
        .test-link {
            display: inline-block;
            margin-top: 15px;
            padding: 8px 15px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 12px;
            transition: background 0.3s;
        }
        
        .test-link:hover {
            background: #764ba2;
        }
        
        .guidelines {
            background: white;
            border-radius: 10px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .guidelines h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 20px;
        }
        
        .guidelines-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .guideline-item {
            padding: 15px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            border-radius: 5px;
        }
        
        .guideline-item h3 {
            color: #667eea;
            margin-bottom: 8px;
            font-size: 14px;
        }
        
        .guideline-item p {
            font-size: 13px;
            color: #666;
            line-height: 1.5;
        }
        
        .footer {
            background: white;
            border-radius: 10px;
            padding: 20px;
            text-align: center;
            font-size: 12px;
            color: #999;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .color-unit { color: #3498db; }
        .color-integration { color: #16a085; }
        .color-system { color: #d35400; }
        .color-ua { color: #8e44ad; }
    </style>
</head>
<body>

<div class="container">
    
    <!-- HEADER -->
    <div class="header">
        <h1>🧪 TEST SUMMARY DASHBOARD</h1>
        <p>Hệ thống Quản lý Bản đồ GIS Ngân hàng (Google Map Stewie)</p>
        <div class="header-stats">
            <div class="stat-box">
                <div class="stat-number"><?php echo $total_all_tests; ?></div>
                <div class="stat-label">Tổng số Test Case</div>
            </div>
            <div class="stat-box">
                <div class="stat-number">4</div>
                <div class="stat-label">Loại Kiểm thử</div>
            </div>
            <div class="stat-box">
                <div class="stat-number"><?php echo date('d/m/Y'); ?></div>
                <div class="stat-label">Ngày Cập nhật</div>
            </div>
        </div>
    </div>

    <!-- TEST CARDS -->
    <div class="test-cards">
        <?php foreach ($test_types as $index => $test): ?>
        <div class="test-card">
            <div class="test-card-header">
                <div class="test-icon">
                    <?php 
                        $icons = ['🔍', '🔗', '⚙️', '👤'];
                        echo $icons[$index];
                    ?>
                </div>
                <div class="test-card-title"><?php echo $test['type']; ?></div>
            </div>
            
            <div class="test-count"><?php echo $test['count']; ?> Cases</div>
            
            <div class="test-description">
                <?php echo $test['description']; ?>
            </div>
            
            <div class="test-detail">
                <span class="test-detail-label">Focus:</span> <?php echo $test['focus']; ?>
            </div>
            
            <div class="test-detail">
                <span class="test-detail-label">Scope:</span> <?php echo $test['scope']; ?>
            </div>
            
            <div class="test-detail">
                <span class="test-detail-label">Tools:</span> <?php echo $test['tools']; ?>
            </div>
            
            <a href="<?php echo $test['file']; ?>" class="test-link">Xem Chi tiết →</a>
        </div>
        <?php endforeach; ?>
    </div>

    <!-- GUIDELINES -->
    <div class="guidelines">
        <h2>📋 Hướng dẫn Thực hiện Test</h2>
        
        <div class="guidelines-grid">
            <div class="guideline-item">
                <h3>Unit Test (UT)</h3>
                <p>Chạy kiểm thử các hàm riêng lẻ. Kiểm tra input/output, edge cases, validation logic. Nên chạy sau mỗi lần thay đổi code.</p>
            </div>
            
            <div class="guideline-item">
                <h3>Integration Test (IT)</h3>
                <p>Kiểm tra tương tác giữa DB, Session, File Upload. Đảm bảo các module hoạt động đúng khi kết hợp với nhau.</p>
            </div>
            
            <div class="guideline-item">
                <h3>System Test (ST)</h3>
                <p>Kiểm tra toàn bộ flow: login, CRUD, map display. Kiểm tra UI, performance, database persistence. Thực hiện thủ công.</p>
            </div>
            
            <div class="guideline-item">
                <h3>UAT (User Acceptance)</h3>
                <p>Kiểm tra từ góc độ người dùng cuối. Đảm bảo hệ thống đáp ứng business requirements. Thực hiện với user thực tế.</p>
            </div>
            
            <div class="guideline-item">
                <h3>Quy trình Kiểm thử</h3>
                <p>1. Unit Test → 2. Integration Test → 3. System Test → 4. UAT. Mỗi bước phải pass trước khi sang bước tiếp theo.</p>
            </div>
            
            <div class="guideline-item">
                <h3>Báo cáo Lỗi</h3>
                <p>Ghi chi tiết: ID test, mô tả lỗi, steps to reproduce, expected vs actual result, severity level.</p>
            </div>
        </div>
    </div>

    <!-- DETAILED TEST BREAKDOWN -->
    <div class="guidelines">
        <h2>📊 Phân bố Chi tiết Test Case</h2>
        
        <table style="width: 100%; font-size: 13px; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa; border-bottom: 2px solid #ddd;">
                    <th style="padding: 12px; text-align: left;">Loại Test</th>
                    <th style="padding: 12px; text-align: center;">Số Lượng</th>
                    <th style="padding: 12px; text-align: left;">Mục Tiêu Chính</th>
                    <th style="padding: 12px; text-align: left;">Phương Pháp</th>
                </tr>
            </thead>
            <tbody>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px; font-weight: bold; color: #3498db;">Unit Test</td>
                    <td style="padding: 12px; text-align: center; font-weight: bold;">25</td>
                    <td style="padding: 12px;">Validation, Logic, Functions</td>
                    <td style="padding: 12px;">Automated, Assert</td>
                </tr>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px; font-weight: bold; color: #16a085;">Integration Test</td>
                    <td style="padding: 12px; text-align: center; font-weight: bold;">15</td>
                    <td style="padding: 12px;">Module Interaction, Security, DB</td>
                    <td style="padding: 12px;">Automated, Manual</td>
                </tr>
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 12px; font-weight: bold; color: #d35400;">System Test</td>
                    <td style="padding: 12px; text-align: center; font-weight: bold;">15</td>
                    <td style="padding: 12px;">Full Workflows, Performance, UI</td>
                    <td style="padding: 12px;">Manual, Browser Testing</td>
                </tr>
                <tr>
                    <td style="padding: 12px; font-weight: bold; color: #8e44ad;">UAT</td>
                    <td style="padding: 12px; text-align: center; font-weight: bold;">15</td>
                    <td style="padding: 12px;">User Experience, Requirements</td>
                    <td style="padding: 12px;">Manual, User Feedback</td>
                </tr>
                <tr style="background: #f0f0f0; font-weight: bold;">
                    <td style="padding: 12px;">TỔNG CỘNG</td>
                    <td style="padding: 12px; text-align: center;"><?php echo $total_all_tests; ?></td>
                    <td style="padding: 12px;">Toàn diện, Từ lập trình đến người dùng</td>
                    <td style="padding: 12px;">Hybrid (Automated + Manual)</td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p>Generated: <?php echo date("d/m/Y H:i:s"); ?> | GIS Ngân hàng Testing Framework</p>
        <p>Thực hiện bởi: Nguyễn Duy Phúc | Võ Hoàng Lộc Phát</p>
    </div>

</div>

</body>
</html>
