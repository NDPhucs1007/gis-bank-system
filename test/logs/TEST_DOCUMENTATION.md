# GIS Ngân hàng - Testing Framework Documentation

## 📋 Tổng Quan Kiểm Thử

Dự án GIS Ngân hàng (Google Map Stewie) có bộ kiểm thử toàn diện gồm **70 test cases** được phân chia thành 4 loại:

| Loại Test | Số Lượng | Mô Tả |
|-----------|---------|--------|
| **Unit Test** | 25 | Kiểm thử các hàm/module riêng lẻ |
| **Integration Test** | 15 | Kiểm thử tương tác giữa các module |
| **System Test** | 15 | Kiểm thử toàn bộ hệ thống |
| **User Acceptance Test (UAT)** | 15 | Kiểm thử từ góc độ người dùng |
| **TỔNG** | **70** | Bao phủ đầy đủ từ code đến user experience |

---

## 🧪 Chi Tiết Từng Loại Test

### 1️⃣ Unit Test (test_unit.php) - 25 Cases

**Mục tiêu:** Kiểm tra các hàm xác thực và logic riêng lẻ

**Phạm vi:** 
- Username validation (5 cases)
- Password validation (4 cases)
- Coordinate validation (4 cases)
- Role-based access control (3 cases)
- Email validation (3 cases)
- Phone validation (2 cases)

**Test Cases:**
```
UT_01 - UT_05: Username validation
UT_06 - UT_09: Password validation
UT_10 - UT_15: Coordinate validation
UT_16 - UT_20: Role access control
UT_21 - UT_25: Email & Phone validation
```

**Công cụ:** PHP Native, Assertions

**Chạy Test:** Truy cập http://localhost/GGMap/test_unit.php

---

### 2️⃣ Integration Test (test_integration.php) - 15 Cases

**Mục tiêu:** Kiểm tra tương tác giữa các module

**Phạm vi:**
- Database connection (1 case)
- Session management (3 cases)
- Role-based access control (3 cases)
- File upload handling (2 cases)
- Data consistency (3 cases)
- JSON encoding (2 cases)
- Error logging (1 case)

**Test Cases:**
```
IT_01: Database Connection Setup
IT_02-IT_03: Session Initialization & Role RBAC
IT_04-IT_05: Access Control & Denied Cases
IT_06: Session Termination
IT_07-IT_09: Input Sanitization & Coordinates
IT_10-IT_11: Data Consistency
IT_12: JSON Encoding
IT_13-IT_14: Role-Based Features
IT_15: Error Logging
```

**Công cụ:** PHP mysqli, Session functions

**Chạy Test:** Truy cập http://localhost/GGMap/test_integration.php

---

### 3️⃣ System Test (test_system.php) - 15 Cases

**Mục tiêu:** Kiểm tra toàn bộ hệ thống ở mức workflow

**Phạm vi:**
- Login/Logout workflow (2 cases)
- Map display & markers (1 case)
- CRUD operations (4 cases)
- Image upload (1 case)
- Map navigation (2 cases)
- Layer management (1 case)
- UI interactions (2 cases)
- Permission enforcement (1 case)
- Database persistence (1 case)

**Test Cases:**
```
ST_01-ST_03: Authentication (Login, Invalid creds, Logout)
ST_04-ST_06: Add new locations (Bank, Branch, ATM)
ST_07-ST_09: Edit & Delete, Image upload
ST_10-ST_13: Map navigation, Layer toggle, Popups
ST_14-ST_15: Permissions, Database persistence
```

**Công cụ:** Manual testing, Browser testing, Leaflet API

**Chạy Test:** Truy cập http://localhost/GGMap/test_system.php

---

### 4️⃣ User Acceptance Test (test_ua.php) - 15 Cases

**Mục tiêu:** Đảm bảo hệ thống đáp ứng yêu cầu người dùng

**Phạm vi:**
- Registration workflow (1 case)
- Login experience (1 case)
- View locations (1 case)
- Search & find ATM (1 case)
- CRUD from user perspective (4 cases)
- Mobile responsiveness (1 case)
- Performance (1 case)
- Accessibility (1 case)
- Role visibility (1 case)
- Error messaging (1 case)
- Support & documentation (1 case)

**Test Cases:**
```
UAT_01: User Registration Process
UAT_02: User Login Experience
UAT_03-UAT_04: View locations, Search ATM
UAT_05-UAT_08: Add, Edit, Delete, Upload
UAT_09-UAT_11: Map controls, Mobile, Performance
UAT_12: Accessibility Features
UAT_13-UAT_15: Role visibility, Errors, Support
```

**Phương pháp:** Manual testing, User feedback, Scenario-based

**Chạy Test:** Truy cập http://localhost/GGMap/test_ua.php

---

## 🚀 Quy Trình Thực Hiện Test

### Bước 1: Unit Testing
```
1. Chạy test_unit.php
2. Kiểm tra tất cả functions hoạt động đúng
3. Pass rate phải >= 95%
4. Nếu fail → Fix code
```

### Bước 2: Integration Testing
```
1. Chạy test_integration.php
2. Kiểm tra modules tương tác đúng
3. Kiểm tra database connection
4. Pass rate phải >= 90%
```

### Bước 3: System Testing
```
1. Mở browser → http://localhost/GGMap
2. Thực hiện các step theo test_system.php
3. Kiểm tra UI, UX, workflow
4. Ghi lại các issue tìm được
```

### Bước 4: User Acceptance Testing
```
1. Cho user thực tế sử dụng hệ thống
2. Kiểm tra theo các user story
3. Đảm bảo acceptance criteria được đáp ứng
4. Thu thập feedback từ user
```

---

## 📝 Hướng Dẫn Chi Tiết

### Chạy Unit Test
```php
// Trên terminal
php test_unit.php

// Hoặc qua browser
http://localhost/GGMap/test_unit.php
```

**Kết quả:**
- Hiển thị HTML table với chi tiết từng test
- Summary box: Tổng, Pass, Fail, Pass Rate
- Color coding: Green = Pass, Red = Fail

### Chạy Integration Test
```
http://localhost/GGMap/test_integration.php
```

**Kiểm tra:**
- Database connection
- Session handling
- File upload readiness
- Data consistency
- JSON encoding

### Chạy System Test
```
http://localhost/GGMap/test_system.php
```

**Các bước thủ công:**
1. Thử đăng nhập với username/password hợp lệ
2. Kiểm tra bản đồ tải đầy đủ markers
3. Thêm/sửa/xóa location
4. Upload ảnh
5. Ẩn/hiển thị layers
6. Kiểm tra sidebar, popup

### Chạy UAT
```
http://localhost/GGMap/test_ua.php
```

**Thực hiện với người dùng:**
- Cho user mới thực hiện registration
- User thực hiện các workflow chính
- Thu thập feedback
- Đánh giá acceptance criteria

---

## 📊 Test Summary Dashboard

Xem tóm tắt tất cả test:
```
http://localhost/GGMap/test_summary.php
```

**Chức năng:**
- Tổng quan tất cả test types
- Links nhanh đến từng test file
- Hướng dẫn thực hiện test
- Phân bố chi tiết test cases

---

## 🔍 Các Kịch Bản Test Chi Tiết

### Unit Test Examples

**Test UT_04: Valid Username**
- Input: `admin123`
- Expected: `Valid`
- Check: Độ dài >= 3, chỉ chứa alphanumeric + underscore

**Test UT_09: Valid Password**
- Input: Pass=`123456`, Repass=`123456`
- Expected: `Valid`
- Check: Khớp nhau, độ dài >= 6

**Test UT_15: Valid Coordinates**
- Input: Lat=`10.8231`, Lng=`106.6662`
- Expected: `Valid`
- Check: Là số, Lat trong [-90, 90], Lng trong [-180, 180]

### Integration Test Examples

**Test IT_03: Role-Based Access Control**
- Setup: Admin role = `admin`
- Check: `admin` truy cập `admin` resource → Pass

**Test IT_08: Coordinate Precision**
- Input: Lat=`10.8231`, Lng=`106.6662`
- Expected: Valid coordinates
- Check: Số học, phạm vi địa lý hợp lệ

### System Test Examples

**Test ST_04: Map Display & Initialization**
- Action: Mở index.php đã login
- Expected: 
  - Bản đồ Leaflet tải
  - Markers hiển thị (Bank, Branch, ATM)
  - Sidebar mở

**Test ST_05: Add New Bank Branch**
- Action: Click "Nhập thông tin Chi nhánh" → Fill form → Submit
- Expected:
  - Dữ liệu lưu vào CSDL
  - Marker mới hiển thị trên bản đồ
  - Success notification

### UAT Examples

**UAT_03: View All Bank Locations**
- User Story: "Quản lý chi nhánh muốn xem tất cả vị trí ngân hàng"
- Acceptance Criteria:
  - ✓ Bản đồ hiển thị đầy đủ locations
  - ✓ Markers rõ ràng, phân biệt được loại
  - ✓ Popup thông tin chi tiết

**UAT_09: Toggle Map Layers**
- User Story: "User muốn ẩn/hiển thị các layer riêng biệt"
- Acceptance Criteria:
  - ✓ Có nút toggle rõ ràng
  - ✓ Layers ẩn/hiện ngay tức thời
  - ✓ Trạng thái lưu được

---

## 🐛 Báo Cáo Lỗi

Khi tìm thấy lỗi, ghi lại:

```
Test ID: [Ví dụ: ST_05]
Test Name: [Ví dụ: Add New Bank Branch]
Severity: [Critical/High/Medium/Low]
Steps to Reproduce:
1. ...
2. ...
3. ...

Expected Result:
- ...

Actual Result:
- ...

Screenshots/Logs:
- [Attachment]

Environment:
- Browser: Chrome 120
- OS: Windows 11
- PHP Version: 7.4.33
```

---

## 📈 Chỉ Số Thành Công

**Chuẩn Acceptance:**
- Unit Test: Pass rate >= 95%
- Integration Test: Pass rate >= 90%
- System Test: Pass rate >= 85%
- UAT: Pass rate >= 80%

**Overall:**
- Toàn bộ test suite phải có pass rate >= 85%

---

## 🔧 Công Cụ & Môi Trường

**Yêu cầu:**
- PHP >= 7.4
- MySQL >= 5.7
- XAMPP/WAMP đang chạy
- Browser: Chrome, Firefox, Safari

**Cơ sở dữ liệu:** ggmap
**Máy chủ:** localhost:80
**Port MySQL:** 3306

---

## 📚 Tài Liệu Liên Quan

- `test_unit.php` - Unit test implementation
- `test_integration.php` - Integration test implementation
- `test_system.php` - System test implementation
- `test_ua.php` - User acceptance test implementation
- `test_summary.php` - Test dashboard & overview

---

## ✅ Checklist Kiểm Thử

- [ ] Chạy Unit Test - Pass >= 95%
- [ ] Chạy Integration Test - Pass >= 90%
- [ ] Thực hiện System Test - Ghi lại issues
- [ ] Thực hiện UAT với users - Collected feedback
- [ ] Fix tất cả critical issues
- [ ] Re-test các issues đã fix
- [ ] Approval từ Stakeholders
- [ ] Deploy to Production

---

## 📞 Liên Hệ & Hỗ Trợ

**Team QA:**
- Nguyễn Duy Phúc
- Võ Hoàng Lộc Phát

**Ghi lại issues:** GitHub Issues, Email, Slack

---

**Last Updated:** 2026-01-25
**Version:** 1.0
**Status:** Active Testing
