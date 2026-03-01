<?php
// FILE: test_index.php
// Central Hub for All Testing Resources
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Testing Hub - GIS Ngân hàng</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .container { max-width: 1400px; margin: 0 auto; }
        
        .hero {
            text-align: center;
            color: white;
            margin-bottom: 50px;
            animation: slideIn 0.8s ease-out;
        }
        
        @keyframes slideIn {
            from { opacity: 0; transform: translateY(-30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .hero h1 {
            font-size: 48px;
            margin-bottom: 10px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }
        
        .hero p {
            font-size: 18px;
            opacity: 0.95;
            margin-bottom: 20px;
        }
        
        .breadcrumb {
            font-size: 14px;
            opacity: 0.8;
            background: rgba(255,255,255,0.1);
            padding: 10px 20px;
            border-radius: 20px;
            display: inline-block;
        }
        
        .main-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 25px;
            margin-bottom: 40px;
        }
        
        .card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            transition: transform 0.3s, box-shadow 0.3s;
            cursor: pointer;
        }
        
        .card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        
        .card-header {
            padding: 25px;
            color: white;
            font-size: 24px;
            font-weight: bold;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .card-unit { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .card-integration { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
        .card-system { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
        .card-uat { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
        .card-summary { background: linear-gradient(135deg, #30cfd0 0%, #330867 100%); }
        .card-results { background: linear-gradient(135deg, #a8edea 0%, #fed6e3 100%); }
        
        .card-icon {
            font-size: 40px;
        }
        
        .card-body {
            padding: 25px;
        }
        
        .card-title {
            font-size: 18px;
            font-weight: bold;
            color: #333;
            margin-bottom: 10px;
        }
        
        .card-description {
            font-size: 13px;
            color: #666;
            line-height: 1.6;
            margin-bottom: 15px;
        }
        
        .card-stats {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
            padding: 12px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 12px;
        }
        
        .stat {
            flex: 1;
            text-align: center;
        }
        
        .stat-number {
            font-weight: bold;
            color: #667eea;
            font-size: 20px;
        }
        
        .stat-label {
            color: #999;
            margin-top: 3px;
            font-size: 11px;
        }
        
        .card-button {
            display: inline-block;
            padding: 10px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
            transition: opacity 0.3s;
            border: none;
            cursor: pointer;
        }
        
        .card-button:hover {
            opacity: 0.9;
        }
        
        .docs-section {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .docs-section h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 24px;
        }
        
        .docs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }
        
        .doc-item {
            padding: 20px;
            background: #f8f9fa;
            border-left: 4px solid #667eea;
            border-radius: 8px;
            transition: transform 0.3s;
        }
        
        .doc-item:hover {
            transform: translateX(5px);
        }
        
        .doc-item h3 {
            color: #333;
            margin-bottom: 8px;
            font-size: 15px;
        }
        
        .doc-item p {
            font-size: 13px;
            color: #666;
            margin-bottom: 12px;
            line-height: 1.5;
        }
        
        .doc-item a {
            color: #667eea;
            text-decoration: none;
            font-weight: bold;
            font-size: 12px;
        }
        
        .doc-item a:hover {
            text-decoration: underline;
        }
        
        .quick-links {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .quick-links h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 24px;
        }
        
        .links-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 15px;
        }
        
        .link-card {
            padding: 15px 20px;
            background: #f8f9fa;
            border-radius: 8px;
            border: 2px solid #eee;
            transition: all 0.3s;
            text-decoration: none;
            color: #333;
            display: flex;
            align-items: center;
            gap: 15px;
        }
        
        .link-card:hover {
            background: #667eea;
            color: white;
            border-color: #667eea;
            transform: translateX(5px);
        }
        
        .link-icon {
            font-size: 24px;
            flex-shrink: 0;
        }
        
        .link-content h4 {
            font-size: 14px;
            margin-bottom: 3px;
        }
        
        .link-content p {
            font-size: 12px;
            opacity: 0.8;
        }
        
        .footer {
            text-align: center;
            color: white;
            font-size: 13px;
            padding: 30px 20px;
            opacity: 0.9;
        }
        
        .checklist {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
        }
        
        .checklist h2 {
            color: #667eea;
            margin-bottom: 20px;
            font-size: 24px;
        }
        
        .checklist-item {
            display: flex;
            align-items: center;
            padding: 12px;
            margin-bottom: 10px;
            background: #f8f9fa;
            border-radius: 8px;
            font-size: 14px;
            color: #333;
        }
        
        .checklist-box {
            width: 20px;
            height: 20px;
            border: 2px solid #667eea;
            border-radius: 4px;
            margin-right: 15px;
            flex-shrink: 0;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .checklist-box.checked {
            background: #667eea;
            color: white;
        }
    </style>
</head>
<body>

<div class="container">
    
    <!-- HERO SECTION -->
    <div class="hero">
        <h1>🧪 Testing Hub</h1>
        <p>GIS Ngân hàng - Google Map Stewie</p>
        <p style="font-size: 14px; margin-top: 15px;">Comprehensive Testing Framework with 70 Test Cases</p>
        <div class="breadcrumb">
            📍 Unit Tests • Integration Tests • System Tests • UAT
        </div>
    </div>

    <!-- MAIN TEST CARDS -->
    <div class="main-grid">
        
        <!-- Unit Test Card -->
        <div class="card">
            <div class="card-header card-unit">
                <div class="card-icon">🔍</div>
                <div>Unit Test</div>
            </div>
            <div class="card-body">
                <div class="card-title">Kiểm thử Hàm Riêng</div>
                <div class="card-description">
                    Xác thực các hàm validation (username, password, email, phone, coordinates, role access)
                </div>
                <div class="card-stats">
                    <div class="stat">
                        <div class="stat-number">25</div>
                        <div class="stat-label">Test Cases</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">5m</div>
                        <div class="stat-label">Duration</div>
                    </div>
                </div>
                <a href="test_unit.php" class="card-button">Chạy Test →</a>
            </div>
        </div>

        <!-- Integration Test Card -->
        <div class="card">
            <div class="card-header card-integration">
                <div class="card-icon">🔗</div>
                <div>Integration Test</div>
            </div>
            <div class="card-body">
                <div class="card-title">Kiểm thử Tích hợp</div>
                <div class="card-description">
                    Kiểm tra tương tác giữa database, session, file upload, và security modules
                </div>
                <div class="card-stats">
                    <div class="stat">
                        <div class="stat-number">15</div>
                        <div class="stat-label">Test Cases</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">5m</div>
                        <div class="stat-label">Duration</div>
                    </div>
                </div>
                <a href="test_integration.php" class="card-button">Chạy Test →</a>
            </div>
        </div>

        <!-- System Test Card -->
        <div class="card">
            <div class="card-header card-system">
                <div class="card-icon">⚙️</div>
                <div>System Test</div>
            </div>
            <div class="card-body">
                <div class="card-title">Kiểm thử Hệ thống</div>
                <div class="card-description">
                    Kiểm tra toàn bộ workflow: login, CRUD, map display, image upload, permissions
                </div>
                <div class="card-stats">
                    <div class="stat">
                        <div class="stat-number">15</div>
                        <div class="stat-label">Test Cases</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">30m</div>
                        <div class="stat-label">Duration</div>
                    </div>
                </div>
                <a href="test_system.php" class="card-button">Xem Kịch bản →</a>
            </div>
        </div>

        <!-- UAT Card -->
        <div class="card">
            <div class="card-header card-uat">
                <div class="card-icon">👤</div>
                <div>User Acceptance</div>
            </div>
            <div class="card-body">
                <div class="card-title">Kiểm thử Người dùng</div>
                <div class="card-description">
                    Kiểm tra từ góc độ người dùng: UX, accessibility, mobile, documentation
                </div>
                <div class="card-stats">
                    <div class="stat">
                        <div class="stat-number">15</div>
                        <div class="stat-label">User Stories</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">45m</div>
                        <div class="stat-label">Duration</div>
                    </div>
                </div>
                <a href="test_ua.php" class="card-button">Xem Kịch bản →</a>
            </div>
        </div>

        <!-- Summary Card -->
        <div class="card">
            <div class="card-header card-summary">
                <div class="card-icon">📊</div>
                <div>Dashboard</div>
            </div>
            <div class="card-body">
                <div class="card-title">Tổng Quan Kiểm thử</div>
                <div class="card-description">
                    Dashboard chính để theo dõi tất cả loại test, hướng dẫn và phân bố test cases
                </div>
                <div class="card-stats">
                    <div class="stat">
                        <div class="stat-number">70</div>
                        <div class="stat-label">Tổng Cases</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">4</div>
                        <div class="stat-label">Loại Test</div>
                    </div>
                </div>
                <a href="test_summary.php" class="card-button">Xem Dashboard →</a>
            </div>
        </div>

        <!-- Results Card -->
        <div class="card">
            <div class="card-header card-results">
                <div class="card-icon">📈</div>
                <div>Results Log</div>
            </div>
            <div class="card-body">
                <div class="card-title">Kết Quả Thực thi</div>
                <div class="card-description">
                    Lịch sử thực thi test, kết quả từng lần chạy, và khuyến nghị tiếp theo
                </div>
                <div class="card-stats">
                    <div class="stat">
                        <div class="stat-number">100%</div>
                        <div class="stat-label">Pass Rate</div>
                    </div>
                    <div class="stat">
                        <div class="stat-number">✅</div>
                        <div class="stat-label">Ready</div>
                    </div>
                </div>
                <a href="test_results_log.php" class="card-button">Xem Kết quả →</a>
            </div>
        </div>

    </div>

    <!-- DOCUMENTATION SECTION -->
    <div class="docs-section">
        <h2>📚 Tài Liệu & Hướng Dẫn</h2>
        <div class="docs-grid">
            <div class="doc-item">
                <h3>📖 Tài Liệu Đầy Đủ</h3>
                <p>Hướng dẫn chi tiết về tất cả loại test, kịch bản, công cụ và quy trình thực hiện</p>
                <a href="../TEST_DOCUMENTATION.md" target="_blank">Đọc Tài Liệu ↗</a>
            </div>
            <div class="doc-item">
                <h3>⚡ Hướng Dẫn Nhanh</h3>
                <p>Quick start guide với các bước nhanh nhất để chạy mỗi loại test, checklist hàng ngày</p>
                <a href="../QUICK_TEST_GUIDE.md" target="_blank">Đọc Hướng Dẫn ↗</a>
            </div>
            <div class="doc-item">
                <h3>🔧 Môi Trường Thử Nghiệm</h3>
                <p>Yêu cầu hệ thống, thiết lập môi trường, công cụ cần thiết và kiểm tra kết nối</p>
                <a href="#setup">Xem Hướng Dẫn ↗</a>
            </div>
            <div class="doc-item">
                <h3>📋 Khuôn Mẫu Báo Cáo</h3>
                <p>Template báo cáo lỗi, sign-off, test results log và các tài liệu cần thiết khác</p>
                <a href="#templates">Tải Khuôn Mẫu ↗</a>
            </div>
            <div class="doc-item">
                <h3>🎯 Chuẩn Acceptance</h3>
                <p>Tiêu chí chấp nhận cho từng loại test, mục tiêu pass rate và điều kiện go-live</p>
                <a href="#criteria">Xem Chuẩn ↗</a>
            </div>
            <div class="doc-item">
                <h3>📞 Hỗ Trợ & Liên Hệ</h3>
                <p>Danh sách liên hệ team, cách báo cáo issue, escalation process</p>
                <a href="#support">Liên Hệ Ngay ↗</a>
            </div>
        </div>
    </div>

    <!-- QUICK LINKS -->
    <div class="quick-links">
        <h2>🔗 Quick Links & Resources</h2>
        <div class="links-grid">
            <a href="http://localhost/GGMap" class="link-card">
                <div class="link-icon">🏠</div>
                <div class="link-content">
                    <h4>Main Application</h4>
                    <p>Truy cập ứng dụng chính</p>
                </div>
            </a>
            
            <a href="http://localhost/phpmyadmin" class="link-card">
                <div class="link-icon">🗄️</div>
                <div class="link-content">
                    <h4>phpMyAdmin</h4>
                    <p>Quản lý database</p>
                </div>
            </a>
            
            <a href="test_unit.php" class="link-card">
                <div class="link-icon">🔍</div>
                <div class="link-content">
                    <h4>Unit Tests</h4>
                    <p>25 function tests</p>
                </div>
            </a>
            
            <a href="test_integration.php" class="link-card">
                <div class="link-icon">🔗</div>
                <div class="link-content">
                    <h4>Integration Tests</h4>
                    <p>15 module tests</p>
                </div>
            </a>
            
            <a href="test_system.php" class="link-card">
                <div class="link-icon">⚙️</div>
                <div class="link-content">
                    <h4>System Tests</h4>
                    <p>15 workflow tests</p>
                </div>
            </a>
            
            <a href="test_ua.php" class="link-card">
                <div class="link-icon">👤</div>
                <div class="link-content">
                    <h4>UAT Scenarios</h4>
                    <p>15 user stories</p>
                </div>
            </a>
        </div>
    </div>

    <!-- TESTING CHECKLIST -->
    <div class="checklist">
        <h2>✅ Daily Testing Checklist</h2>
        <div class="checklist-item">
            <div class="checklist-box" onclick="this.classList.toggle('checked')">✓</div>
            <span>Run Unit Tests (test_unit.php) - Target: ≥95% pass rate</span>
        </div>
        <div class="checklist-item">
            <div class="checklist-box" onclick="this.classList.toggle('checked')">✓</div>
            <span>Run Integration Tests (test_integration.php) - Target: ≥90% pass rate</span>
        </div>
        <div class="checklist-item">
            <div class="checklist-box" onclick="this.classList.toggle('checked')">✓</div>
            <span>Execute 5 Critical System Tests (Login, Map Load, CRUD, Permissions)</span>
        </div>
        <div class="checklist-item">
            <div class="checklist-box" onclick="this.classList.toggle('checked')">✓</div>
            <span>Verify database persistence after changes</span>
        </div>
        <div class="checklist-item">
            <div class="checklist-box" onclick="this.classList.toggle('checked')">✓</div>
            <span>Document any issues found with test ID and severity</span>
        </div>
        <div class="checklist-item">
            <div class="checklist-box" onclick="this.classList.toggle('checked')">✓</div>
            <span>Check for any unresolved issues from previous runs</span>
        </div>
        <div class="checklist-item">
            <div class="checklist-box" onclick="this.classList.toggle('checked')">✓</div>
            <span>Update test results log (test_results_log.php)</span>
        </div>
        <div class="checklist-item">
            <div class="checklist-box" onclick="this.classList.toggle('checked')">✓</div>
            <span>Review overall status and readiness for deployment</span>
        </div>
    </div>

    <!-- FOOTER -->
    <div class="footer">
        <p><strong>GIS Ngân hàng Testing Framework v1.0</strong></p>
        <p>70 Test Cases across 4 Test Types | Comprehensive Quality Assurance</p>
        <p style="margin-top: 15px; font-size: 12px;">
            Created by: Nguyễn Duy Phúc | Võ Hoàng Lộc Phát<br>
            Last Updated: <?php echo date("d/m/Y H:i:s"); ?><br>
            Status: ✅ Ready for Production Testing
        </p>
    </div>

</div>

</body>
</html>
