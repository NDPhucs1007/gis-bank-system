<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);
if (!isset($_SESSION['dadangnhap']) || $_SESSION['dadangnhap'] !== true) {
    header("Location: dangnhap.php"); 
    exit;
}
$current_role = $_SESSION['role'] ?? 'user';
$is_admin = (strtolower($current_role) === 'admin');

// Kết nối cơ sở dữ liệu từ file cấu hình
require_once 'config/database.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!$is_admin) {
        $_SESSION['message'] = 'LỖI: Bạn không có quyền Thêm/Sửa dữ liệu.';
        $_SESSION['message_type'] = 'error';
        $current_page_url = strtok($_SERVER["REQUEST_URI"], '?');
        header("Location: $current_page_url");
        exit;
    }

    $type = isset($_POST['type']) ? strtolower(trim($_POST['type'])) : '';
    $id_to_edit = isset($_POST['id_to_edit']) ? (int)$_POST['id_to_edit'] : 0;

    if (empty($_POST['ten']) || empty($_POST['dia_chi']) || empty($_POST['kinh_do']) || empty($_POST['vi_do'])) {
         $_SESSION['message'] = 'LỖI: Vui lòng điền đầy đủ Tên, Địa chỉ, Kinh độ và Vĩ độ.';
         $_SESSION['message_type'] = 'error';
    } else {
        $ten = $_POST['ten'];
        $dia_chi = $_POST['dia_chi'];
        $kinh_do = (float)trim($_POST['kinh_do']);
        $vi_do = (float)trim($_POST['vi_do']);
        $hinh_anh = null;

        if (isset($_FILES["hinh_anh"]) && $_FILES["hinh_anh"]["error"] == 0) {
             $target_dir = "uploads/";
             if (!is_dir($target_dir)) { mkdir($target_dir, 0777, true); }
             $hinh_anh = time() . "_" . basename($_FILES["hinh_anh"]["name"]);
             $target_file = $target_dir . $hinh_anh;

             if (!move_uploaded_file($_FILES["hinh_anh"]["tmp_name"], $target_file)) {
                 $_SESSION['message'] = 'LỖI: Có lỗi khi tải file hình ảnh lên.';
                 $_SESSION['message_type'] = 'error';
                 $hinh_anh = null;
             } else if ($id_to_edit > 0 && !empty($_POST['hinh_anh_old'])) {
                 $old_file = $target_dir . $_POST['hinh_anh_old'];
                 if (file_exists($old_file)) {
                     @unlink($old_file);
                 }
             }
        } elseif ($id_to_edit > 0 && isset($_POST['hinh_anh_old'])) {
             $hinh_anh = $_POST['hinh_anh_old'];
        }

        $hinh_anh = $hinh_anh ?? '';
        $sql = "";
        $types = "";
        $params = [];
        $action_name = ($id_to_edit > 0) ? 'Cập nhật' : 'Thêm';

        try {
            if ($type === 'nganhang') {
                $sdt = $_POST['sdt'] ?? '';
                if ($id_to_edit > 0) {
                    $stmt = $conn->prepare("UPDATE Nganhang SET TenNH=?, DiaChi=?, Sdt=?, KinhDo=?, ViDo=?, HinhAnh=? WHERE MaNH=?");
                    $stmt->bind_param("sssddsi", $ten, $dia_chi, $sdt, $kinh_do, $vi_do, $hinh_anh, $id_to_edit);
                } else {
                    $stmt = $conn->prepare("INSERT INTO Nganhang (TenNH, DiaChi, Sdt, KinhDo, ViDo, HinhAnh) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssdds", $ten, $dia_chi, $sdt, $kinh_do, $vi_do, $hinh_anh);
                }
            } 
            elseif ($type === 'chinhanh') {
                $sdt = $_POST['sdt'] ?? '';
                $manh = (int)$_POST['manh'];
                if ($id_to_edit > 0) {
                    $stmt = $conn->prepare("UPDATE Chinhanh SET Tencn=?, Diachi=?, Sdt=?, KinhDo=?, ViDo=?, HinhAnh=?, Manh=? WHERE Macn=?");
                    $stmt->bind_param("sssddsii", $ten, $dia_chi, $sdt, $kinh_do, $vi_do, $hinh_anh, $manh, $id_to_edit);
                } else {
                    $stmt = $conn->prepare("INSERT INTO Chinhanh (Tencn, Diachi, Sdt, KinhDo, ViDo, HinhAnh, Manh) VALUES (?, ?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("sssddsi", $ten, $dia_chi, $sdt, $kinh_do, $vi_do, $hinh_anh, $manh);
                }
            } 
            elseif ($type === 'atm') {
                $macn = (int)$_POST['macn'];
                if ($id_to_edit > 0) {
                    $stmt = $conn->prepare("UPDATE ATM SET Tenatm=?, DiaChi=?, KinhDo=?, ViDo=?, HinhAnh=?, Macn=? WHERE Maatm=?");
                    $stmt->bind_param("ssddsii", $ten, $dia_chi, $kinh_do, $vi_do, $hinh_anh, $macn, $id_to_edit);
                } else {
                    $stmt = $conn->prepare("INSERT INTO ATM (Tenatm, DiaChi, KinhDo, ViDo, HinhAnh, Macn) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmt->bind_param("ssddsi", $ten, $dia_chi, $kinh_do, $vi_do, $hinh_anh, $macn);
                }
            } else {
                throw new Exception("Loại dữ liệu không hợp lệ!");
            }

            // Thực thi câu lệnh đã chuẩn bị
            if ($stmt->execute()) {
                $_SESSION['message'] = "$action_name $type thành công!";
                $_SESSION['message_type'] = 'success';
            } else {
                throw new Exception($stmt->error);
            }
            $stmt->close();

        } catch (Exception $e) {
            $_SESSION['message'] = "LỖI LƯU DỮ LIỆU: " . $e->getMessage();
            $_SESSION['message_type'] = 'error';
            error_log("DB Error: " . $e->getMessage()); 
        }
    }


    $current_page_url = strtok($_SERVER["REQUEST_URI"], '?');
    $redirect_file = basename($current_page_url) === 'handler.php' ? 'index.php' : $current_page_url; 
    header("Location: $redirect_file");
    exit;
}


if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['type']) && isset($_GET['id'])) {
    if (!$is_admin) {
        $_SESSION['message'] = 'LỖI: Bạn không có quyền Xóa dữ liệu.';
        $_SESSION['message_type'] = 'error';
        $current_page_url = strtok($_SERVER["REQUEST_URI"], '?');
        header("Location: $current_page_url");
        exit;
    }

    $type = strtolower($_GET['type']);
    $id = (int)$_GET['id'];
    $tableName = "";
    $idColumn = "";

    switch ($type) {
        case 'nganhang':
            $tableName = 'Nganhang';
            $idColumn = 'MaNH';
            break;
        case 'chinhanh':
            $tableName = 'Chinhanh';
            $idColumn = 'Macn';
            break;
        case 'atm':
            $tableName = 'ATM';
            $idColumn = 'Maatm';
            break;
        default:
            $_SESSION['message'] = "LỖI: Loại dữ liệu xóa không hợp lệ.";
            $_SESSION['message_type'] = 'error';
            break;
    }

    if (!empty($tableName) && $id > 0) {
        $sql_delete = "DELETE FROM $tableName WHERE $idColumn = ?";
        if ($stmt_delete = $conn->prepare($sql_delete)) {
            $stmt_delete->bind_param("i", $id);

            if ($stmt_delete->execute()) {
                $_SESSION['message'] = "Xóa $type thành công!";
                $_SESSION['message_type'] = 'success';
            } else {
                $_SESSION['message'] = "LỖI XÓA DỮ LIỆU: " . $stmt_delete->error;
                $_SESSION['message_type'] = 'error';
            }
            $stmt_delete->close();
        } else {
             $_SESSION['message'] = "LỖI CHUẨN BỊ SQL DELETE: " . $conn->error;
             $_SESSION['message_type'] = 'error';
        }
    }


    $current_page_url = strtok($_SERVER["REQUEST_URI"], '?');

    $redirect_file = basename($current_page_url) === 'handler.php' ? 'index.php' : $current_page_url; 
    header("Location: $redirect_file");
    exit;
}

    $banks_data = [];
    $branches_data = [];
    $atms_data = [];
    $ngan_hangs = [];
    $chi_nhanhs = [];

    // n
    $sql_select_banks = "SELECT MaNH, TenNH, DiaChi, Sdt, KinhDo, ViDo, HinhAnh FROM Nganhang";
    $result_banks = $conn->query($sql_select_banks);
    if ($result_banks && $result_banks->num_rows > 0) {
        while($row = $result_banks->fetch_assoc()) {
            $banks_data[] = $row;
            $ngan_hangs[] = ['MaNH' => $row['MaNH'], 'TenNH' => $row['TenNH']];
        }
    }

    // c
    $sql_select_branches = "SELECT Macn, Tencn, Diachi, Sdt, KinhDo, ViDo, HinhAnh, Manh FROM Chinhanh";
    $result_branches = $conn->query($sql_select_branches);
    if ($result_branches && $result_branches->num_rows > 0) {
        while($row = $result_branches->fetch_assoc()) {
            $branches_data[] = [
                'type' => 'chinhanh',
                'MaCN' => $row['Macn'], 
                'TenCN' => $row['Tencn'], 
                'DiaChi' => $row['Diachi'], 
                'Sdt' => $row['Sdt'], 
                'KinhDo' => $row['KinhDo'], 
                'ViDo' => $row['ViDo'], 
                'HinhAnh' => $row['HinhAnh'], 
                'MaNH' => $row['Manh'] 
            ];
            $chi_nhanhs[] = ['MaCN' => $row['Macn'], 'TenCN' => $row['Tencn']];
        }
    }

    // a
    $sql_select_atms = "SELECT Maatm, Tenatm, DiaChi, KinhDo, ViDo, HinhAnh, Macn FROM ATM"; 
    $result_atms = $conn->query($sql_select_atms);
    if ($result_atms && $result_atms->num_rows > 0) {
        while($row = $result_atms->fetch_assoc()) {
            $atms_data[] = [
                'type' => 'atm',
                'Maatm' => $row['Maatm'], 
                'TenATM' => $row['Tenatm'], 
                'DiaChi' => $row['DiaChi'], 
                'KinhDo' => $row['KinhDo'], 
                'ViDo' => $row['ViDo'], 
                'HinhAnh' => $row['HinhAnh'], 
                'MaCN' => $row['Macn'] 
            ];
        }
    }


    $all_banks_for_edit = array_map(function($item) {
        return [
            'id' => $item['MaNH'],
            'ten' => $item['TenNH'],
            'dia_chi' => $item['DiaChi'],
            'sdt' => $item['Sdt'],
            'kinh_do' => $item['KinhDo'],
            'vi_do' => $item['ViDo'],
            'hinh_anh' => $item['HinhAnh']
        ];
    }, $banks_data);

    $all_branches_for_edit = array_map(function($item) {
        return [
            'id' => $item['MaCN'],
            'ten' => $item['TenCN'],
            'dia_chi' => $item['DiaChi'],
            'sdt' => $item['Sdt'],
            'kinh_do' => $item['KinhDo'],
            'vi_do' => $item['ViDo'],
            'hinh_anh' => $item['HinhAnh'],
            'manh' => $item['MaNH']
        ];
    }, $branches_data);

    $all_atms_for_edit = array_map(function($item) {
        return [
            'id' => $item['Maatm'],
            'ten' => $item['TenATM'],
            'dia_chi' => $item['DiaChi'], 
            'kinh_do' => $item['KinhDo'],
            'vi_do' => $item['ViDo'],
            'hinh_anh' => $item['HinhAnh'],
            'macn' => $item['MaCN']
        ];
    }, $atms_data);



    $all_data_for_map = [];


    $mapped_banks = array_map(function($item) {
        if (empty($item['KinhDo']) || empty($item['ViDo'])) return null;
        return [
            'type' => 'nganhang', 
            'id' => $item['MaNH'], 
            'name' => $item['TenNH'], 
            'lat' => (float)$item['ViDo'], 
            'lng' => (float)$item['KinhDo'], 
            'DiaChi' => $item['DiaChi'], 
            'HinhAnh' => $item['HinhAnh'], 
            'Sdt' => $item['Sdt']
        ];
    }, $banks_data);
    $all_data_for_map = array_merge($all_data_for_map, array_filter($mapped_banks));


    $mapped_branches = array_map(function($item) {
        if (empty($item['KinhDo']) || empty($item['ViDo'])) return null;
        return [
            'type' => 'chinhanh', 
            'id' => $item['MaCN'], 
            'name' => $item['TenCN'], 
            'lat' => (float)$item['ViDo'], 
            'lng' => (float)$item['KinhDo'], 
            'DiaChi' => $item['DiaChi'], 
            'HinhAnh' => $item['HinhAnh'], 
            'Sdt' => $item['Sdt'], 
            'MaNH' => $item['MaNH']
        ];
    }, $branches_data);
    $all_data_for_map = array_merge($all_data_for_map, array_filter($mapped_branches));


    $mapped_atms = array_map(function($item) {
        if (empty($item['KinhDo']) || empty($item['ViDo'])) return null;
        return [
            'type' => 'atm', 
            'id' => $item['Maatm'], 
            'name' => $item['TenATM'], 
            'lat' => (float)$item['ViDo'], 
            'lng' => (float)$item['KinhDo'], 
            'DiaChi' => $item['DiaChi'], 
            'HinhAnh' => $item['HinhAnh'], 
            'Sdt' => 'Không có SĐT', 
            'MaCN' => $item['MaCN']
        ];
    }, $atms_data);
    $all_data_for_map = array_merge($all_data_for_map, array_filter($mapped_atms));
    $conn->close();
    $all_data_for_map_json = json_encode($all_data_for_map, JSON_NUMERIC_CHECK | JSON_UNESCAPED_UNICODE | JSON_HEX_APOS | JSON_HEX_QUOT);
?>