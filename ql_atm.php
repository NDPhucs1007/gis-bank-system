<?php
// BƯỚC 1: INCLUDE HANDLER.PHP VÀ KIỂM TRA QUYỀN ADMIN
include 'handler.php'; 

// Dùng biến $is_admin để chỉ cho phép Admin truy cập trang này
if (!$is_admin) {
    header("Location: index.php");
    exit;
}

// BƯỚC 2: TRUY VẤN DỮ LIỆU ATM
$atms = [];
$sql = "
    SELECT 
        a.Maatm, 
        a.Tenatm, 
        a.Diachi, 
        a.Tinhtrang,
        cn.Tencn, 
        nh.Tennh
    FROM atm a
    JOIN chinhanh cn ON a.Macn = cn.Macn
    JOIN nganhang nh ON cn.Manh = nh.Manh
    ORDER BY a.Maatm DESC
";
$result = $conn->query($sql);
if ($result) {
    while($row = $result->fetch_assoc()) {
        $atms[] = $row;
    }
}

// Đóng kết nối CSDL
$conn->close();

?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quản lý ATM</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f9fa; padding: 20px; }
        .container { max-width: 1200px; margin: 0 auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 4px 12px rgba(0,0,0,0.05); }
        h1 { color: #007bff; border-bottom: 2px solid #eee; padding-bottom: 10px; margin-bottom: 20px; }
        .data-table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        .data-table th, .data-table td { padding: 12px 15px; text-align: left; border-bottom: 1px solid #dee2e6; }
        .data-table th { background-color: #007bff; color: white; font-weight: bold; }
        .data-table tr:nth-child(even) { background-color: #f8f9fa; }
        .data-table tr:hover { background-color: #e9ecef; }
        .action-btns button { 
            padding: 5px 10px; margin: 2px; border: none; border-radius: 4px; cursor: pointer;
            font-size: 0.9em; transition: background-color 0.3s;
        }
        .btn-edit { background-color: #ffc107; color: #333; }
        .btn-delete { background-color: #dc3545; color: white; }
        .btn-add { 
            background-color: #28a745; color: white; padding: 10px 15px; margin-bottom: 20px;
            border: none; border-radius: 4px; cursor: pointer; display: inline-block;
            font-weight: bold; text-decoration: none;
        }
        .status-active { color: #28a745; font-weight: bold; }
        .status-inactive { color: #dc3545; font-weight: bold; }
    </style>
</head>
<body>
    <div class="container">
        <h1><i class="fas fa-money-check-alt"></i> Quản lý Danh sách ATM</h1>
        
        <a href="index.php?action=add&type=atm" class="btn-add"><i class="fas fa-plus-circle"></i> Thêm ATM mới</a>
        
        <?php if (!empty($atms)): ?>
            <table class="data-table">
                <thead>
                    <tr>
                        <th>Mã ATM</th>
                        <th>Tên ATM</th>
                        <th>Địa chỉ</th>
                        <th>Tình trạng</th>
                        <th>Chi nhánh/Ngân hàng</th>
                        <th>Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($atms as $atm): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($atm['Maatm']); ?></td>
                            <td><?php echo htmlspecialchars($atm['Tenatm']); ?></td>
                            <td><?php echo htmlspecialchars($atm['Diachi']); ?></td>
                            <td>
                                <span class="<?php echo (strtolower($atm['Tinhtrang']) == 'hoạt động') ? 'status-active' : 'status-inactive'; ?>">
                                    <?php echo htmlspecialchars($atm['Tinhtrang']); ?>
                                </span>
                            </td>
                            <td><?php echo htmlspecialchars($atm['Tencn']); ?> (<?php echo htmlspecialchars($atm['Tennh']); ?>)</td>
                            <td class="action-btns">
                                <button class="btn-edit" 
                                    onclick="window.location.href='index.php?action=edit&type=atm&id=<?php echo $atm['Maatm']; ?>'">
                                    <i class="fas fa-edit"></i> Sửa
                                </button>
                                <button class="btn-delete" 
                                    onclick="window.location.href='index.php?action=delete&type=atm&id=<?php echo $atm['Maatm']; ?>'">
                                    <i class="fas fa-trash-alt"></i> Xóa
                                </button>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p>Không có dữ liệu ATM nào trong hệ thống.</p>
        <?php endif; ?>
        
        <p style="margin-top: 30px;"><a href="index.php"><i class="fas fa-map-marked-alt"></i> Quay lại Bản đồ Chính</a></p>
    </div>
</body>
</html>