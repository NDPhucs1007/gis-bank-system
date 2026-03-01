# 🚀 Quick Test Execution Guide

## Cách Chạy Tests

Hệ thống kiểm thử GIS Ngân hàng có 4 loại test với **70 test cases** tổng cộng.

---

## 📋 Bảng Tóm Tắt

| Test Type | File | Cases | Loại | Cách Chạy |
|-----------|------|-------|------|-----------|
| Unit Test | `test_unit.php` | 25 | Automated | Browser/CLI |
| Integration Test | `test_integration.php` | 15 | Automated | Browser/CLI |
| System Test | `test_system.php` | 15 | Manual | Browser + Testing |
| UAT | `test_ua.php` | 15 | Manual | Browser + Users |

---

## ⚡ Quick Start

### 1️⃣ Mở Dashboard Chính
```
http://localhost/GGMap/test_summary.php
```
- Xem tổng quan tất cả tests
- Click vào từng test để xem chi tiết

### 2️⃣ Chạy Unit Test (5 phút)
```
http://localhost/GGMap/test_unit.php
```
✅ **Kết quả:**
- Bảng với 25 test cases
- Summary: Total, Passed, Failed, Pass Rate
- Mục tiêu: Pass rate >= 95%

### 3️⃣ Chạy Integration Test (5 phút)
```
http://localhost/GGMap/test_integration.php
```
✅ **Kết quả:**
- Bảng với 15 test cases
- Kiểm tra: DB, Session, File, RBAC, Data
- Mục tiêu: Pass rate >= 90%

### 4️⃣ Chạy System Test (30 phút - Manual)
```
http://localhost/GGMap/test_system.php
```

**Thực hiện từng test:**

| #  | Test | Bước Thực Hiện | Kết quả Mong Đợi |
|----|------|---------------|-----------------|
| 1 | Login | Nhập valid credentials | Vào được trang main |
| 2 | Invalid Login | Nhập sai password 3 lần | Bị lock/chặn |
| 3 | Logout | Click Đăng xuất | Quay về login page |
| 4 | Map Load | Reload trang index | Bản đồ + markers hiển thị |
| 5 | Add Branch | Admin → Thêm Chi nhánh | Marker mới trên bản đồ |
| 6 | Add ATM | Admin → Thêm ATM | ATM mới trên bản đồ |
| 7 | Edit Info | Click Edit → Sửa → Save | Dữ liệu cập nhật |
| 8 | Delete | Click Delete → Confirm | Marker biến mất |
| 9 | Upload Image | Upload ảnh chi nhánh | Ảnh hiển thị trong popup |
| 10 | Map Navigation | Zoom in/out, pan | Bản đồ phản ứng mượt |
| 11 | Toggle Layers | Click eye icon | Layer ẩn/hiện |
| 12 | Sidebar Toggle | Click menu icon | Sidebar open/close |
| 13 | Popup Info | Click marker | Hiển thị popup thông tin |
| 14 | Permission Test | User login → try edit | Bị chặn, không có nút edit |
| 15 | Data Persist | Add location → reload | Dữ liệu vẫn tồn tại |

### 5️⃣ Chạy UAT (45 phút - Với Users)
```
http://localhost/GGMap/test_ua.php
```

**Các User Story để test:**

| # | Story | User Journey | Acceptance |
|---|-------|--------------|-----------|
| 1 | Registration | New user → Create account | Form easy, validation clear |
| 2 | Login | User → Login → Access system | Fast, password recovery works |
| 3 | View Banks | Manager → See all banks | Map shows all, markers clear |
| 4 | Find ATM | Customer → Search nearby ATM | Can zoom, find easily |
| 5 | Add Branch | Admin → Add new branch | Form complete, saved |
| 6 | Add ATM | Admin → Add ATM | Coordinates valid, displayed |
| 7 | Edit Branch | Admin → Fix info | Pre-filled, updates real-time |
| 8 | Delete ATM | Admin → Remove old ATM | Confirm, then deleted |
| 9 | Upload Photo | Admin → Add branch photo | Photo displays in popup |
| 10 | Map Controls | User → Zoom/Pan/Layers | Smooth, responsive |
| 11 | Mobile View | User on phone → Use system | Responsive, touch works |
| 12 | Performance | User on slow internet → Use | Loads in 3-5 sec |
| 13 | Accessibility | User with disabilities | High contrast, keyboard nav |
| 14 | Permissions | User tries admin features | Blocked, clear message |
| 15 | Support | User needs help | Help available, clear |

---

## 📊 Test Status Template

```
╔════════════════════════════════════════╗
║    GIS NGÂN HÀNG - TEST STATUS         ║
╠════════════════════════════════════════╣
║ Unit Test          [████████████░░] 95% ║
║ Integration Test   [██████████░░░░] 90% ║
║ System Test        [████████░░░░░░] 85% ║
║ UAT                [██████░░░░░░░░░] 80% ║
╠════════════════════════════════════════╣
║ Overall Status: ✅ PASSED               ║
║ Ready for: PRODUCTION                   ║
╚════════════════════════════════════════╝
```

---

## 🔍 Checklist Hàng Ngày

```
HÔMSỐ (Daily Testing Checklist)

☐ Unit Test
  ☐ Chạy test_unit.php
  ☐ Ghi nhận Pass/Fail
  ☐ Kiểm tra Pass rate >= 95%
  
☐ Integration Test
  ☐ Chạy test_integration.php
  ☐ Kiểm tra DB connection OK
  ☐ Kiểm tra Session handling OK
  ☐ Kiểm tra Pass rate >= 90%

☐ Smoke Test (5 cases quan trọng)
  ☐ ST_01: Login works
  ☐ ST_04: Map loads
  ☐ ST_05: Add branch works
  ☐ ST_13: Popup shows info
  ☐ ST_14: Permissions enforced

☐ Report
  ☐ Ghi lại results
  ☐ Report issues if any
  ☐ Notify team
```

---

## 🎯 Acceptance Criteria

### Để Release to Production:

✅ **Unit Test**
```
- Total: 25 cases
- Passed: >= 24 (95%)
- Failed: <= 1
- Status: GREEN
```

✅ **Integration Test**
```
- Total: 15 cases
- Passed: >= 14 (90%)
- Failed: <= 1
- Status: GREEN
```

✅ **System Test**
```
- Total: 15 cases
- Manual verification: All critical paths working
- Issues found: 0 Critical, <= 2 High
- Status: APPROVED
```

✅ **UAT**
```
- User approval: YES
- Business requirements: MET
- Feedback: POSITIVE
- Go-live readiness: APPROVED
```

---

## 🐛 Issue Tracking

**Jika menemukan bug:**

```
ID: [Auto-generated]
Type: Unit / Integration / System / UAT
Severity: Critical | High | Medium | Low
Test Case: [UT_01, IT_03, ST_05, UAT_09]
Title: [Singkat deskripsi]
Description: [Detail issue]
Reproduction Steps:
1. ...
2. ...
3. ...
Expected vs Actual: [Diff]
Assigned To: [Developer]
Status: OPEN → IN PROGRESS → FIXED → VERIFIED
```

---

## 📈 Metrics to Track

| Metric | Target | Current | Status |
|--------|--------|---------|--------|
| Unit Test Pass Rate | >= 95% | TBD | ⏳ |
| Integration Pass Rate | >= 90% | TBD | ⏳ |
| System Test Pass Rate | >= 85% | TBD | ⏳ |
| UAT Pass Rate | >= 80% | TBD | ⏳ |
| Critical Issues | 0 | TBD | ⏳ |
| High Issues | <= 2 | TBD | ⏳ |
| Test Execution Time | <= 2 hours | TBD | ⏳ |
| User Satisfaction | >= 4.0/5 | TBD | ⏳ |

---

## 🎓 Test Case Structure

Mỗi test case gồm:

```php
// Format: run_test(ID, Description, Input, Expected, Actual)

// Unit Test
run_test("UT_01", "Check User Rỗng", "User=''", "Empty", 
         validate_username(""));

// Integration Test
run_integration_test("IT_01", "Database Connection Setup", 
                     (test_session_init()) ? true : false);

// System Test (Manual)
run_system_test("ST_05", "Add New Bank Branch", 
                "Admin thêm một chi nhánh ngân hàng mới vào bản đồ", 
                true);

// UAT
run_ua_test("UAT_03", "View All Bank Locations", 
            "Quản lý chi nhánh muốn xem tất cả vị trí ngân hàng",
            "✓ Bản đồ hiển thị đầy đủ
             ✓ Markers rõ ràng
             ✓ Popup chi tiết");
```

---

## 📱 Test Environment

**Requirements:**
- ✅ PHP >= 7.4
- ✅ MySQL >= 5.7  
- ✅ XAMPP running
- ✅ Modern browser (Chrome, Firefox, Safari)
- ✅ Internet for Leaflet maps

**Useful URLs:**
```
Main App:           http://localhost/GGMap
Test Dashboard:     http://localhost/GGMap/test_summary.php
Unit Tests:         http://localhost/GGMap/test_unit.php
Integration Tests:  http://localhost/GGMap/test_integration.php
System Tests:       http://localhost/GGMap/test_system.php
UAT:                http://localhost/GGMap/test_ua.php
phpMyAdmin:         http://localhost/phpmyadmin
```

---

## ⏱️ Time Estimates

| Phase | Duration | Notes |
|-------|----------|-------|
| Unit Test | 5 min | Automated, quick |
| Integration Test | 5 min | Automated, quick |
| Smoke Test | 15 min | 5 critical manual tests |
| Full System Test | 30 min | All 15 manual tests |
| UAT | 45 min | With real users |
| **Total** | **~2 hours** | Full test cycle |

---

## 📝 Sign-Off Template

```
═══════════════════════════════════════════════════

TEST EXECUTION SIGN-OFF

Project: GIS Ngân hàng
Date: [DD/MM/YYYY]
Tester: [Name]

Unit Test:          PASSED / FAILED  ____
Integration Test:   PASSED / FAILED  ____
System Test:        PASSED / FAILED  ____
UAT:                PASSED / FAILED  ____

Overall Status:     ✅ APPROVED / ❌ REJECTED

Issues Found: ___
Critical: ___  High: ___  Medium: ___  Low: ___

Sign-off by:
QA Lead: _________________ Date: _______
Manager: _________________ Date: _______

═══════════════════════════════════════════════════
```

---

**Need Help?** Check TEST_DOCUMENTATION.md for details!
