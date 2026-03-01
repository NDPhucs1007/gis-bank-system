<?php 

include 'handler.php'; 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Bản đồ Ngân hàng</title>
    <link rel="stylesheet" href="style.css">
    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css"/>
</head>
<body>
    <?php

    if (isset($_SESSION['message'])) {
        $message_type = $_SESSION['message_type'] ?? 'info';
        $alert_class = ($message_type === 'success') ? 'alert-success' : 'alert-danger';

        echo '<div class="alert ' . $alert_class . '">';
        echo htmlspecialchars($_SESSION['message']);
        echo '<button type="button" class="close" onclick="this.parentElement.style.display=\'none\';">×</button>';
        echo '</div>';

        unset($_SESSION['message']);
        unset($_SESSION['message_type']);
    }
    ?>

    <span class="open-btn" id="openMenuBtn"><i class="fas fa-bars"></i></span>

    <div class="sidebar" id="mySidebar">
        <div class="sidebar-header">
            <h2><i class="fas fa-map-marked-alt"></i> Google Map Stewie </h2>
            
            <span class="close-btn" id="closeMenuBtn">×</span>
        </div>
        <ul class="sidebar-list">

            <?php if ($is_admin): ?>
                <li class="list-header"><i class="fas fa-plus-circle"></i> THÊM MỚI</li>
                <li id="showBankFormBtn"><i class="fas fa-university"></i> Nhập thông tin Ngân hàng</li>
                <li id="showBranchFormBtn"><i class="fas fa-code-branch"></i> Nhập thông tin Chi nhánh</li>
                <li id="showATMFormBtn"><i class="fas fa-money-check-alt"></i> Nhập thông tin ATM</li>

                <li class="list-header" style="margin-top: 20px;"><i class="fas fa-edit"></i> SỬA ĐỐI TƯỢNG</li>
                <li onclick="toggleSubMenu('bankSubmenu')"><i class="fas fa-angle-right"></i> Ngân hàng (<?php echo count($all_banks_for_edit); ?>)</li>
                <ul id="bankSubmenu" class="sidebar-submenu">
                    <?php foreach ($all_banks_for_edit as $bank): ?>
                        <li class="list-item"
                            data-type="nganhang"
                            data-info='<?php echo json_encode(array_merge($bank, ['type' => 'nganhang']), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_NUMERIC_CHECK); ?>'
                        >
                             <i class="far fa-circle"></i> <?php echo htmlspecialchars($bank['ten']); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <li onclick="toggleSubMenu('branchSubmenu')"><i class="fas fa-angle-right"></i> Chi nhánh (<?php echo count($all_branches_for_edit); ?>)</li>
                <ul id="branchSubmenu" class="sidebar-submenu">
                    <?php foreach ($all_branches_for_edit as $branch): ?>
                        <li class="list-item"
                            data-type="chinhanh"
                            data-info='<?php echo json_encode(array_merge($branch, ['type' => 'chinhanh']), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_NUMERIC_CHECK); ?>'
                        >
                            <i class="far fa-circle"></i> <?php echo htmlspecialchars($branch['ten']); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <li onclick="toggleSubMenu('atmSubmenu')"><i class="fas fa-angle-right"></i> ATM (<?php echo count($all_atms_for_edit); ?>)</li>
                <ul id="atmSubmenu" class="sidebar-submenu">
                    <?php foreach ($all_atms_for_edit as $atm): ?>
                        <li class="list-item"
                            data-type="atm"
                            data-info='<?php echo json_encode(array_merge($atm, ['type' => 'atm']), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_NUMERIC_CHECK); ?>'
                        >
                            <i class="far fa-circle"></i> <?php echo htmlspecialchars($atm['ten']); ?>
                        </li>
                    <?php endforeach; ?>
                </ul>


            <?php endif; ?>

            <li class="logout-item" style="margin-top: 20px;"><a href="dangxuat.php" style="text-decoration:none; color:inherit;"><i class="fas fa-sign-out-alt"></i> Đăng xuất (<?php echo htmlspecialchars($current_role); ?>)</a></li>
        </ul>

        <div class="control-group">
            <div><i class="fas fa-layer-group"></i> KIỂM SOÁT HIỂN THỊ</div>
            <div class="control-item" id="toggleBank" data-layer="bank">
                <span><i class="fas fa-university"></i> Ngân hàng</span> <span class="eye-icon" id="iconBank"><i class="fas fa-eye"></i></span>
            </div>
            <div class="control-item" id="toggleBranch" data-layer="branch">
                <span><i class="fas fa-code-branch"></i> Chi nhánh</span> <span class="eye-icon" id="iconBranch"><i class="fas fa-eye"></i></span>
            </div>
            <div class="control-item" id="toggleATM" data-layer="atm">
                <span><i class="fas fa-money-check-alt"></i> ATM</span> <span class="eye-icon" id="iconATM"><i class="fas fa-eye"></i></span>
            </div>
        </div>
    </div>

    <div id="mapid">
        <div id="searchContainer">
            <input type="text" id="searchBox" placeholder="Tìm kiếm Ngân hàng, Chi nhánh, ATM...">
            <div id="searchResults">
            </div>
        </div>
        
        <div id="location-tools">
            <button id="locateButton" onclick="locateUser()">
                <i class="fas fa-crosshairs"></i> Tìm Vị Trí Của Tôi
            </button>
            <p id="locateStatus">Chưa có vị trí.</p>
        </div>
         <button id="resetFilterBtn" onclick="resetFilter()">
            <i class="fas fa-undo"></i> Hủy Lọc
        </button>
    </div>
    

    <div id="infoPanel" class="info-panel">
        <div class="info-panel-header">
            <h3 id="infoTitle">Thông tin chi tiết</h3>
            <span class="close-info-btn" id="closeInfoBtn">×</span>
        </div>
        <div class="info-content">
        </div>
    </div>

    <div id="inputPanel" class="input-panel">
        <div class="panel-header">
            <h2 id="panelTitle">Nhập thông tin</h2>
            <span class="close-panel-btn" id="closePanelBtn">×</span>
        </div>
        <form action="index.php" method="post" enctype="multipart/form-data"> 
            <input type="hidden" id="type" name="type" value="">
            <input type="hidden" id="id_to_edit" name="id_to_edit" value="0">
            <input type="hidden" id="hinh_anh_old" name="hinh_anh_old" value="">

            <label for="ten">Tên</label>
            <input type="text" id="ten" name="ten" required>

            <label for="dia_chi">Địa chỉ</label>
            <input type="text" id="dia_chi" name="dia_chi" required>

            <div id="sdt_group">
                <label for="sdt">Số điện thoại</label>
                <input type="text" id="sdt" name="sdt">
            </div>

            <div id="manh_group" style="display:none;">
                <label for="manh">Ngân hàng chủ quản</label>
                <select id="manh" name="manh">
                    <?php foreach ($ngan_hangs as $nh) { echo "<option value='{$nh['MaNH']}'>{$nh['TenNH']}</option>"; } ?>
                </select>
            </div>

            <div id="macn_group" style="display:none;">
                <label for="macn">Chi nhánh chủ quản</label>
                <select id="macn" name="macn">
                    <?php foreach ($chi_nhanhs as $cn) { echo "<option value='{$cn['MaCN']}'>{$cn['TenCN']}</option>"; } ?>
                </select>
            </div>

            <label for="kinh_do">Kinh độ</label>
            <input type="text" id="kinh_do" name="kinh_do" required>

            <label for="vi_do">Vĩ độ </label>
            <input type="text" id="vi_do" name="vi_do" required>

            <label for="hinh_anh">Hình ảnh (Chỉ chọn khi muốn thay đổi)</label>
            <input type="file" id="hinh_anh" name="hinh_anh" accept="image/*">

            <p style="margin-top: 10px; font-size: 0.85em; color: #6c757d;">* Để lấy tọa độ, vui lòng mở form và click vào vị trí mong muốn trên bản đồ.</p>
            <button type="submit" id="submitButton">Lưu thông tin</button>
        </form>
        <div class="bottom-panel" id="bottomPanel">
        <div class="panel-header">
            <button class="toggle-btn" id="togglePanelBtn" onclick="toggleBottomPanel()">
                <i class="fas fa-chevron-up"></i> Danh sách (Ngân hàng, Chi nhánh, ATM)
            </button>
            <button class="close-btn" onclick="closeBottomPanel()">
                <i class="fas fa-times"></i>
            </button>
        </div>
        
        <div class="panel-content">
            <div class="tab-container">
                <button class="tab-button active" onclick="openTab(event, 'banks')">
                    <i class="fas fa-university"></i> Ngân Hàng
                </button>
                <button class="tab-button" onclick="openTab(event, 'branches')">
                    <i class="fas fa-code-branch"></i> Chi Nhánh
                </button>
                <button class="tab-button" onclick="openTab(event, 'atms')">
                    <i class="fas fa-money-check-alt"></i> ATM
                </button>
            </div>
            
            <div id="banks" class="tab-content" style="display: block;">
                <ul id="bankList" class="data-list"></ul>
            </div>
            
            <div id="branches" class="tab-content" style="display: none;">
                <ul id="branchList" class="data-list"></ul>
            </div>
            
            <div id="atms" class="tab-content" style="display: none;">
                <ul id="atmList" class="data-list"></ul>
            </div>
        </div>
    </div>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-routing-machine@latest/dist/leaflet-routing-machine.js"></script>

    <script>

        const bottomPanel = document.getElementById('bottomPanel');
        const togglePanelBtn = document.getElementById('togglePanelBtn');

        // =========================================================
        // CHỨC NĂNG BOTTOM PANEL
        // =========================================================

        window.toggleBottomPanel = function() {
            if (bottomPanel.classList.contains('collapsed')) {
                bottomPanel.classList.remove('collapsed');
                togglePanelBtn.innerHTML = '<i class="fas fa-chevron-down"></i> Thu gọn danh sách';
            } else {
                bottomPanel.classList.add('collapsed');
                togglePanelBtn.innerHTML = '<i class="fas fa-chevron-up"></i> Danh sách (Ngân hàng, Chi nhánh, ATM)';
            }
        }

        window.closeBottomPanel = function() {
            bottomPanel.style.height = '0';
            bottomPanel.classList.add('collapsed');
            togglePanelBtn.innerHTML = '<i class="fas fa-chevron-up"></i> Danh sách (Ngân hàng, Chi nhánh, ATM)';
        }

        window.openTab = function(evt, tabName) {
            let i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tab-button");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }
  
        
        var mymap = L.map('mapid').setView([10.0305, 105.7831], 13); 

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: 'Bản đồ &copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(mymap);

        const is_admin_js = <?php echo json_encode($is_admin); ?>;
        
        //icon
        var bankIcon = new L.Icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/128/1669/1669668.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [45, 45], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });

        var branchIcon = new L.Icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/128/7211/7211110.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [35, 35], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });

        var atmIcon = new L.Icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/128/9885/9885864.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [30, 30], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });

        var selectedPointIcon = new L.Icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/128/149/149059.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [35, 35], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [20, 20]
        });


        var bankLayer = L.layerGroup().addTo(mymap);
        var branchLayer = L.layerGroup().addTo(mymap);
        var atmLayer = L.layerGroup().addTo(mymap);

        const sidebar = document.getElementById('mySidebar');
        const closeBtn = document.getElementById('closeMenuBtn');
        const openBtn = document.getElementById('openMenuBtn');
        const infoPanel = document.getElementById('infoPanel');
        const infoTitle = document.getElementById('infoTitle');
        const infoContent = infoPanel.querySelector('.info-content');
        const inputPanel = document.getElementById('inputPanel');
        const panelTitle = document.getElementById('panelTitle');
        const typeInput = document.getElementById('type');
        const idToEditInput = document.getElementById('id_to_edit');
        const hinhAnhOldInput = document.getElementById('hinh_anh_old');
        const sdtGroup = document.getElementById('sdt_group');
        const sdtInput = document.getElementById('sdt');
        const manhGroup = document.getElementById('manh_group');
        const macnGroup = document.getElementById('macn_group');
        const kinhDoInput = document.getElementById('kinh_do');
        const viDoInput = document.getElementById('vi_do');
        const submitButton = document.getElementById('submitButton');

        // Maps for quick lookup (Dữ liệu đã được tạo trong handler.php)
        const bankMap = new Map();
        <?php 
        foreach ($ngan_hangs as $nh) { 
            // Dùng json_encode để tự động bọc nháy kép và escape các ký tự đặc biệt
            $safe_name = json_encode($nh['TenNH'], JSON_HEX_APOS | JSON_HEX_QUOT);
            echo "bankMap.set({$nh['MaNH']}, {$safe_name});\n"; 
        } 
        ?>
        
        const branchMap = new Map();
        <?php 
        foreach ($chi_nhanhs as $cn) { 
            $safe_name = json_encode($cn['TenCN'], JSON_HEX_APOS | JSON_HEX_QUOT);
            echo "branchMap.set({$cn['MaCN']}, {$safe_name});\n"; 
        } 
        ?>

        // Dữ liệu chung cho map và tìm kiếm (đã được tạo trong handler.php)
        const all_data_for_map = <?php echo json_encode($all_data_for_map, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_NUMERIC_CHECK); ?>;

        const all_data_map_id = {};
        all_data_for_map.forEach(item => {
            all_data_map_id[`${item.type}-${item.id}`] = item;
        });

        // Dữ liệu cho Edit Form (đã được tạo trong handler.php)
        const all_banks_for_edit_js = <?php echo json_encode($all_banks_for_edit, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_NUMERIC_CHECK); ?>;
        const all_branches_for_edit_js = <?php echo json_encode($all_branches_for_edit, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_NUMERIC_CHECK); ?>;
        const all_atms_for_edit_js = <?php echo json_encode($all_atms_for_edit, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_NUMERIC_CHECK); ?>;
        

        // ==========================================================
        // KHỐI CHỨC NĂNG ĐỊNH VỊ VÀ TÍNH TOÁN KHOẢNG CÁCH
        // ==========================================================
        var userLocation = null;
        var userMarker = null;
        var routingControl = null;
        var routeLine = null; // fallback / temporary polyline when routing not available

        var userIcon = new L.Icon({
            iconUrl: 'https://cdn-icons-png.flaticon.com/128/727/727636.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [45, 45], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });

        // Hàm tính khoảng cách đường chim bay (Haversine formula)
        function getDistance(lat1, lon1, lat2, lon2) {
            const R = 6371; // Bán kính Trái đất bằng km
            const dLat = (lat2 - lat1) * (Math.PI / 180);
            const dLon = (lon2 - lon1) * (Math.PI / 180);
            const a =
                Math.sin(dLat / 2) * Math.sin(dLat / 2) +
                Math.cos(lat1 * (Math.PI / 180)) * Math.cos(lat2 * (Math.PI / 180)) *
                Math.sin(dLon / 2) * Math.sin(dLon / 2);
            const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
            const distance = R * c; // Khoảng cách tính bằng km
            return distance.toFixed(2);
        }

        function locateUser() {
            if ("geolocation" in navigator) {
                document.getElementById('locateStatus').textContent = 'Đang tìm vị trí...';
                document.getElementById('locateStatus').style.color = '#007bff';

                navigator.geolocation.getCurrentPosition(
                    function(position) {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        userLocation = [lat, lng];

                        if (userMarker) {
                            mymap.removeLayer(userMarker);
                        }
                        userMarker = L.marker(userLocation, {icon: userIcon}).addTo(mymap);
                        userMarker.bindPopup("<b>Vị trí của tôi</b>").openPopup();

                        mymap.setView(userLocation, 15);
                        document.getElementById('locateStatus').textContent = 'Đã tìm thấy vị trí.';
                        document.getElementById('locateStatus').style.color = '#28a745';

                        // Cập nhật khoảng cách trong kết quả tìm kiếm nếu đang mở
                        const searchBox = document.getElementById('searchBox');
                        if (searchBox.value.trim() !== '' || document.getElementById('searchResults').style.display === 'block') {
                            searchAndDisplayResults(searchBox.value.trim().toLowerCase(), true);
                        }
                    },
                    function(error) {
                        let errorMessage = "Không tìm thấy vị trí. Vui lòng bật GPS.";
                        if (error.code === error.PERMISSION_DENIED) {
                            errorMessage = "Bạn đã từ chối yêu cầu định vị.";
                        }
                        document.getElementById('locateStatus').textContent = `Lỗi: ${errorMessage}`;
                        document.getElementById('locateStatus').style.color = '#dc3545';
                        userLocation = null;
                        if (userMarker) {
                            mymap.removeLayer(userMarker);
                            userMarker = null;
                        }
                    },
                    { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
                );
            } else {
                document.getElementById('locateStatus').textContent = 'Trình duyệt không hỗ trợ định vị.';
                document.getElementById('locateStatus').style.color = '#dc3545';
                userLocation = null;
            }
        }

        function _clearRouteLayers() {
            try {
                if (routingControl) {
                    mymap.removeControl(routingControl);
                    routingControl = null;
                }
            } catch (err) {
                console.warn('Xóa routingControl lỗi:', err);
                routingControl = null;
            }
            if (routeLine) {
                try {
                    mymap.removeLayer(routeLine);
                } catch (e) {}
                routeLine = null;
            }
        }

        function showRouteOnMap(startLat, startLng, endLat, endLng) {
            closeAllPanels();
            startLat = parseFloat(startLat);
            startLng = parseFloat(startLng);
            endLat = parseFloat(endLat);
            endLng = parseFloat(endLng);

            if ([startLat, startLng, endLat, endLng].some(v => isNaN(v))) {
                console.error('Tọa độ không hợp lệ:', startLat, startLng, endLat, endLng);
                alert('Tọa độ không hợp lệ. Vui lòng thử lại.');
                return;
            }

            _clearRouteLayers();

            // Kiểm tra plugin routing có nạp không
            if (typeof L === 'undefined' || !L.Routing) {
                console.error('L.Routing chưa nạp. Vẽ tuyến thẳng tạm thời.');
                routeLine = L.polyline([[startLat, startLng], [endLat, endLng]], {
                    color: '#007bff',
                    weight: 6,
                    opacity: 0.8
                }).addTo(mymap);
                mymap.fitBounds(routeLine.getBounds(), { padding: [50, 50] });
                document.getElementById('locateStatus').textContent = 'Hiển thị tuyến tạm thời (plugin định tuyến chưa sẵn sàng).';
                document.getElementById('locateStatus').style.color = '#ffc107';
                return;
            }

            console.log('Yêu cầu định tuyến:', startLat, startLng, '→', endLat, endLng);

            routingControl = L.Routing.control({
                waypoints: [
                    L.latLng(startLat, startLng),
                    L.latLng(endLat, endLng)
                ],
                router: L.Routing.osrmv1({
                    serviceUrl: 'https://router.project-osrm.org/route/v1',
                    profile: 'driving',
                    timeout: 30 * 1000
                }),
                routeWhileDragging: false,
                fitSelectedRoutes: true,
                showAlternatives: false,
                lineOptions: {
                    styles: [{color: '#007bff', opacity: 0.8, weight: 6}]
                },
                altLineOptions: {
                    styles: [{color: 'grey', opacity: 0.5, weight: 4}]
                },
                language: 'vi',
                collapsible: true,
                autoRoute: true,
            })
            .on('routesfound', function(e) {
                if (!e.routes || e.routes.length === 0) {
                    console.warn('Không có tuyến trả về từ dịch vụ');
                    return;
                }

                try {
                    // Plugin tự vẽ polyline; chỉ cần fit bounds/hiển thị summary
                    const route = e.routes[0];

                    // Try to use route.bounds if available
                    if (route.bounds) {
                        mymap.fitBounds([[route.bounds.getSouth(), route.bounds.getWest()], [route.bounds.getNorth(), route.bounds.getEast()]], { padding: [50, 50] });
                    } else if (route.coordinates && route.coordinates.length) {
                        const latlngs = route.coordinates.map(c => Array.isArray(c) ? L.latLng(c[1], c[0]) : L.latLng(c.lat, c.lng));
                        mymap.fitBounds(L.latLngBounds(latlngs), { padding: [50, 50] });
                    } else if (routingControl && routingControl.getPlan) {
                        const wps = routingControl.getPlan().getWaypoints().filter(w => w.latLng).map(w => w.latLng);
                        if (wps.length) mymap.fitBounds(L.latLngBounds(wps), { padding: [50, 50] });
                    }

                    if (route.summary) {
                        const dist = route.summary.totalDistance ? route.summary.totalDistance / 1000 : null;
                        const time = route.summary.totalTime ? Math.round(route.summary.totalTime / 60) : null;
                        document.getElementById('locateStatus').textContent = dist ? `Tuyến: ${dist.toFixed(2)} km, ~${time} phút` : 'Tuyến tìm thấy';
                        document.getElementById('locateStatus').style.color = '#28a745';
                    }
                } catch (err) {
                    console.warn('Lỗi xử lý routesfound:', err);
                }
            })
            .on('routingerror', function(e) {
                console.error('routingerror', e);
                // fallback: vẽ đường thẳng giữa 2 điểm để người dùng thấy hướng
                try {
                    routeLine = L.polyline([[startLat, startLng], [endLat, endLng]], {
                        color: '#ff4d4d',
                        weight: 4,
                        dashArray: '6,8'
                    }).addTo(mymap);
                    mymap.fitBounds(routeLine.getBounds(), { padding: [50, 50] });
                    document.getElementById('locateStatus').textContent = 'Không lấy được tuyến thực tế, hiển thị đường thẳng tạm thời.';
                    document.getElementById('locateStatus').style.color = '#dc3545';
                } catch (err) {
                    console.warn('Lỗi fallback routing:', err);
                }

                if (routingControl) {
                    try { mymap.removeControl(routingControl); } catch (err) {}
                    routingControl = null;
                }
            })
            .addTo(mymap);
        }

            function resetFilter() {
        // 1. Xóa các marker đã lọc
        bankLayer.clearLayers();
        branchLayer.clearLayers();
        atmLayer.clearLayers();

        // 2. Thêm lại tất cả marker
        all_data_for_map.forEach(item => {
            addMarker(item.lat, item.lng, item, item.type);
        });

        // 3. Cập nhật lại danh sách gốc trong Bottom Panel
        // (Lấy lại dữ liệu gốc)
        const banks_data_list = all_data_for_map.filter(item => item.type === 'nganhang');
        const branches_data_list = all_data_for_map.filter(item => item.type === 'chinhanh');
        const atms_data_list = all_data_for_map.filter(item => item.type === 'atm');
        
        displayDataList(banks_data_list, document.getElementById('bankList'));
        displayDataList(branches_data_list, document.getElementById('branchList'));
        displayDataList(atms_data_list, document.getElementById('atmList'));
        
        // 4. Ẩn nút Reset
        let resetBtn = document.getElementById('resetFilterBtn');
        if (resetBtn) {
            resetBtn.style.display = 'none';
        }
        }
        
        function filterByBank(bankId, bankName) {
    // CHỈNH SỬA 1: Chuyển bankId thành SỐ NGUYÊN để đảm bảo so sánh chính xác
    const bankIdNum = parseInt(bankId, 10);

    // 1. Lấy ngân hàng gốc (để vẫn hiển thị)
    // SỬA LẠI: Dùng bankIdNum
    const bank = all_data_for_map.find(item => item.type === 'nganhang' && item.id === bankIdNum);
    
    // 2. Lọc các chi nhánh thuộc ngân hàng này
    // SỬA LẠI: Dùng bankIdNum
    const filteredBranches = all_data_for_map.filter(item => 
        item.type === 'chinhanh' && item.MaNH === bankIdNum
    );

    // 3. Lấy ID của các chi nhánh đã lọc
    const filteredBranchIds = filteredBranches.map(item => item.id);

    // 4. Lọc các ATM thuộc các chi nhánh đã lọc (dựa trên MaCN)
    const filteredATMs = all_data_for_map.filter(item => 
        item.type === 'atm' && filteredBranchIds.includes(item.MaCN)
    );

    // 5. Gộp tất cả dữ liệu đã lọc (Ngân hàng + Chi nhánh + ATM)
    const filteredData = [bank, ...filteredBranches, ...filteredATMs].filter(Boolean); // filter(Boolean) để loại bỏ bank nếu không tìm thấy

    // 6. Xóa các marker hiện tại
    bankLayer.clearLayers();
    branchLayer.clearLayers();
    atmLayer.clearLayers();

    // 7. Thêm các marker đã lọc
    filteredData.forEach(item => {
        addMarker(item.lat, item.lng, item, item.type);
    });

    // 8. Cập nhật danh sách trong Bottom Panel
    displayDataList(filteredData.filter(item => item.type === 'bank'), document.getElementById('bankList'));
    displayDataList(filteredData.filter(item => item.type === 'chinhanh'), document.getElementById('branchList'));
    displayDataList(filteredData.filter(item => item.type === 'atm'), document.getElementById('atmList'));

    // 9. Hiển thị nút Reset
    showResetButton(bankName);

    // 10. Đóng Info Panel
    closeAllPanels();
    
    // 11. Tự động mở Bottom Panel và chuyển sang Tab Chi nhánh
    if (bottomPanel.classList.contains('collapsed')) {
        toggleBottomPanel(); // Mở panel nếu đang đóng
    }
    openTab(new Event('click'), 'branches'); // Chuyển sang tab chi nhánh
}

        /**
         * Hiển thị nút Hủy Lọc
         */
        function showResetButton(bankName) {
            // Tạo nút nếu chưa có
            let resetBtn = document.getElementById('resetFilterBtn');
            if (!resetBtn) {
                resetBtn = document.createElement('button');
                resetBtn.id = 'resetFilterBtn';
                resetBtn.style.position = 'absolute';
                resetBtn.style.top = '100px'; // Dưới thanh tìm kiếm
                resetBtn.style.left = '50%';
                resetBtn.style.transform = 'translateX(-50%)';
                resetBtn.style.zIndex = '1000';
                resetBtn.style.padding = '10px 15px';
                resetBtn.style.backgroundColor = '#dc3545';
                resetBtn.style.color = 'white';
                resetBtn.style.border = 'none';
                resetBtn.style.borderRadius = '4px';
                resetBtn.style.cursor = 'pointer';
                resetBtn.style.fontWeight = 'bold';
                resetBtn.style.boxShadow = '0 2px 5px rgba(0,0,0,0.2)';
                document.getElementById('mapid').parentNode.appendChild(resetBtn); // Thêm vào cha của mapid
            }
            
            resetBtn.innerHTML = `<i class="fas fa-times"></i> Đang lọc theo: ${bankName} (Hủy Lọc)`;
            resetBtn.style.display = 'block';
            resetBtn.onclick = resetFilter;
        }

        /**
         * Hủy lọc, hiển thị lại tất cả
         */
        function resetFilter() {
            // 1. Xóa các marker đã lọc
            bankLayer.clearLayers();
            branchLayer.clearLayers();
            atmLayer.clearLayers();

            // 2. Thêm lại tất cả marker
            all_data_for_map.forEach(item => {
                addMarker(item.lat, item.lng, item, item.type);
            });

            // 3. Cập nhật lại danh sách gốc trong Bottom Panel
            const banks_data_list = all_data_for_map.filter(item => item.type === 'bank');
            const branches_data_list = all_data_for_map.filter(item => item.type === 'chinhanh');
            const atms_data_list = all_data_for_map.filter(item => item.type === 'atm');
            
            displayDataList(banks_data_list, document.getElementById('bankList'));
            displayDataList(branches_data_list, document.getElementById('branchList'));
            displayDataList(atms_data_list, document.getElementById('atmList'));
            
            // 4. Ẩn nút Reset
            let resetBtn = document.getElementById('resetFilterBtn');
            if (resetBtn) {
                resetBtn.style.display = 'none';
            }
        }

        // ==========================================================
        // HÀM XỬ LÝ GIAO DIỆN & FORM
        // ==========================================================
        function closeAllPanels() {
            inputPanel.classList.remove('open');
            infoPanel.classList.remove('open');
            if (selectedPointMarker) {
                mymap.removeLayer(selectedPointMarker);
                selectedPointMarker = null;
            }
            // Đảm bảo không còn tuyến đường khi đóng panel
            _clearRouteLayers();
        }

        document.getElementById('closeInfoBtn').addEventListener('click', closeAllPanels);
        document.getElementById('closePanelBtn').addEventListener('click', closeAllPanels);

        // Sidebar logic
        openBtn.addEventListener('click', function() {
            sidebar.classList.add('open');
            openBtn.style.left = '315px';
            openBtn.style.opacity = '0';
            setTimeout(() => { mymap.invalidateSize(); }, 500);
        });

        closeBtn.addEventListener('click', function() {
            sidebar.classList.remove('open');
            openBtn.style.left = '15px';
            openBtn.style.opacity = '1';
            setTimeout(() => { mymap.invalidateSize(); }, 500);
        });

        function toggleSubMenu(id) {
            const submenu = document.getElementById(id);
            if (submenu.style.maxHeight) {
                submenu.style.maxHeight = null;
                submenu.parentNode.querySelector('.fa-angle-right').classList.replace('fa-angle-down', 'fa-angle-right');
            } else {
                submenu.style.maxHeight = submenu.scrollHeight + "px";
                submenu.parentNode.querySelector('.fa-angle-right').classList.replace('fa-angle-right', 'fa-angle-down');
            }
        }

        function showInfoPanel(data) {
            closeAllPanels();
            infoPanel.classList.add('open');
            mymap.setView([data.lat, data.lng], 15);

            // Xóa marker cũ, thêm marker mới cho điểm đang xem
            if (selectedPointMarker) {
                mymap.removeLayer(selectedPointMarker);
            }
            selectedPointMarker = L.marker([data.lat, data.lng], {icon: selectedPointIcon}).addTo(mymap);
            selectedPointMarker.on('click', function() { showInfoPanel(data); });
            selectedPointMarker.data_type = data.type;
            selectedPointMarker.data_id = data.id;

            const typeDisplay = (data.type === 'nganhang') ? 'Ngân hàng' : (data.type === 'chinhanh') ? 'Chi nhánh' : 'ATM';
            infoTitle.innerHTML = `<i class="fas fa-info-circle"></i> ${typeDisplay}: ${data.name}`;

            let contentHTML = '';
            if (data.HinhAnh) {
                contentHTML += `<img src="uploads/${data.HinhAnh}" alt="${data.name}">`;
            }

            contentHTML += `<p><strong>Địa chỉ:</strong> ${data.DiaChi}</p>`;

            if (data.Sdt && data.Sdt !== 'Không có SĐT' && data.Sdt !== null && data.Sdt !== '') {
                contentHTML += `<p><strong>Số điện thoại:</strong> <a href="tel:${data.Sdt}">${data.Sdt}</a></p>`;
            }
            contentHTML += `<p><strong>Tọa độ (Lng, Lat):</strong> ${data.lng}, ${data.lat}</p>`;

            let directionButton = '';
            if (userLocation) {
                const distance = getDistance(userLocation[0], userLocation[1], data.lat, data.lng);
                contentHTML += `<p style="color:#28a745; font-weight:bold;"><strong>Khoảng cách:</strong> ${distance} km (đường chim bay)</p>`;
                const routeFuncCall = `showRouteOnMap(${userLocation[0]}, ${userLocation[1]}, ${data.lat}, ${data.lng})`;
                directionButton = `
                    <button onclick="${routeFuncCall}" style="margin-top: 10px; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-weight: bold; transition: background-color 0.3s;">
                        <i class="fas fa-route"></i> HIỂN THỊ ĐƯỜNG ĐI TRÊN MAP
                    </button>`;
            } else {
                 contentHTML += `<p style="color:#dc3545; font-weight:bold;">Vui lòng định vị để xem khoảng cách và đường đi.</p>`;
            }

            if (data.type === 'chinhanh' && bankMap.has(data.MaNH)) {
                 contentHTML += `<p><strong>Thuộc Ngân hàng:</strong> ${bankMap.get(data.MaNH)}</p>`;
            } else if (data.type === 'atm' && branchMap.has(data.MaCN)) {
                 contentHTML += `<p><strong>Thuộc Chi nhánh:</strong> ${branchMap.get(data.MaCN)}</p>`;
            }

            if (data.type === 'nganhang') {
                contentHTML += `
                    <button onclick="filterByBank(${data.id}, '${data.name}')" 
                            style="margin-top: 10px; padding: 10px; background-color: #007bff; color: white; border: none; border-radius: 4px; cursor: pointer; width: 100%; font-weight: bold;">
                        <i class="fas fa-filter"></i> Lọc và Xem các Chi nhánh
                    </button>
                `;
            }

            if (is_admin_js) {
                contentHTML += `
                    <div class="admin-actions">
                        <button class="edit-btn" onclick="openEditFromInfo('${data.type}', ${data.id})">
                            <i class="fas fa-pen"></i> Sửa
                        </button>
                        <button class="delete-btn" onclick="confirmAndDelete('${data.type}', ${data.id}, '${data.name}')">
                            <i class="fas fa-trash-alt"></i> Xóa
                        </button>
                    </div>
                `;
            }

            infoContent.innerHTML = contentHTML;
            infoContent.innerHTML += directionButton;
            infoPanel.classList.add('open');
        }

        function openEditFromInfo(type, id) {
             let data;
             if (type === 'nganhang') {
                 data = all_banks_for_edit_js.find(item => item.id === id);
             } else if (type === 'chinhanh') {
                 data = all_branches_for_edit_js.find(item => item.id === id);
             } else if (type === 'atm') {
                 data = all_atms_for_edit_js.find(item => item.id === id);
             }

             if (!data) {
                 alert('Không tìm thấy dữ liệu để sửa.');
                 return;
             }
             showEditForm(type, data);
        }

        function confirmAndDelete(type, id, name) {
            if (confirm(`Bạn có chắc chắn muốn XÓA ${type} "${name}" không?`)) {
                window.location.href = `index.php?action=delete&type=${type}&id=${id}`; 
            }
        }

        function showEditForm(type, data) {
             if (!is_admin_js) return;

             closeAllPanels();
             inputPanel.classList.add('open');
             sidebar.classList.remove('open');
             openBtn.style.left = '15px';
             openBtn.style.opacity = '1';
             
             document.querySelector('.input-panel form').action = 'index.php';
             panelTitle.innerText = `SỬA thông tin ${type === 'nganhang' ? 'Ngân hàng' : (type === 'chinhanh' ? 'Chi nhánh' : 'ATM')}`;
             submitButton.innerText = 'Cập nhật thông tin';

             typeInput.value = type;
             idToEditInput.value = data.id;
             document.getElementById('ten').value = data.ten;
             document.getElementById('dia_chi').value = data.dia_chi;
             document.getElementById('kinh_do').value = data.kinh_do;
             document.getElementById('vi_do').value = data.vi_do;
             hinhAnhOldInput.value = data.hinh_anh || '';

             sdtGroup.style.display = 'none';
             sdtInput.required = false;
             manhGroup.style.display = 'none';
             macnGroup.style.display = 'none';

             if (type === 'nganhang') {
                 sdtGroup.style.display = 'block';
                 sdtInput.required = true;
                 sdtInput.value = data.sdt;
             } else if (type === 'chinhanh') {
                 sdtGroup.style.display = 'block';
                 sdtInput.required = true;
                 sdtInput.value = data.sdt;
                 manhGroup.style.display = 'block';
                 document.getElementById('manh').value = data.manh;
             } else if (type === 'atm') {
                 macnGroup.style.display = 'block';
                 document.getElementById('macn').value = data.macn;
             }

             mymap.setView([data.vi_do, data.kinh_do], 15);
             if (selectedPointMarker) {
                 mymap.removeLayer(selectedPointMarker);
             }
             selectedPointMarker = L.marker([data.vi_do, data.kinh_do], {icon: selectedPointIcon}).addTo(mymap);

             setTimeout(() => { mymap.invalidateSize(); }, 500);
        }

        function showForm(type) {
             if (!is_admin_js) return;

             closeAllPanels();
             inputPanel.classList.add('open');
             sidebar.classList.remove('open');
             openBtn.style.left = '15px';
             openBtn.style.opacity = '1';
             
             document.querySelector('.input-panel form').action = 'index.php'; 
             document.querySelector('.input-panel form').reset();
             typeInput.value = type;
             idToEditInput.value = 0;
             hinhAnhOldInput.value = '';
             submitButton.innerText = 'Lưu thông tin';

             sdtGroup.style.display = 'none';
             sdtInput.required = false;
             manhGroup.style.display = 'none';
             macnGroup.style.display = 'none';

             if (type === 'nganhang') {
                 panelTitle.innerText = 'Nhập thông tin Ngân hàng mới';
                 sdtGroup.style.display = 'block';
                 sdtInput.required = true;
             } else if (type === 'chinhanh') {
                 panelTitle.innerText = 'Nhập thông tin Chi nhánh mới';
                 sdtGroup.style.display = 'block';
                 sdtInput.required = true;
                 manhGroup.style.display = 'block';
             } else if (type === 'atm') {
                 panelTitle.innerText = 'Nhập thông tin ATM mới';
                 macnGroup.style.display = 'block';
             }

             if (selectedPointMarker) {
                 mymap.removeLayer(selectedPointMarker);
                 selectedPointMarker = null;
             }

             setTimeout(() => { mymap.invalidateSize(); }, 500);
        }

        if (is_admin_js) {
            document.getElementById('showBankFormBtn').addEventListener('click', () => showForm('nganhang'));
            document.getElementById('showBranchFormBtn').addEventListener('click', () => showForm('chinhanh'));
            document.getElementById('showATMFormBtn').addEventListener('click', () => showForm('atm'));

            document.querySelectorAll('.sidebar-submenu .list-item').forEach(item => {
                item.addEventListener('click', function() {
                    const type = this.getAttribute('data-type');
                    const info = JSON.parse(this.getAttribute('data-info'));
                    showEditForm(type, info);
                });
            });


            mymap.on('click', function(e) {
                if (inputPanel.classList.contains('open')) {
                    kinhDoInput.value = e.latlng.lng.toFixed(6);
                    viDoInput.value = e.latlng.lat.toFixed(6);
                  
                    if (selectedPointMarker) {
                        mymap.removeLayer(selectedPointMarker);
                    }
                    selectedPointMarker = L.marker(e.latlng, {icon: selectedPointIcon}).addTo(mymap);
                }
            });
        }


        var selectedPointMarker = null;

        function addMarker(lat, lon, data, type) {
            lat = parseFloat(lat);
            lon = parseFloat(lon);

            if (isNaN(lat) || isNaN(lon) || (lat === 0 && lon === 0)) {
                return;
            }

            let icon;
            let targetLayer;

            if (type === 'nganhang') {
                icon = bankIcon;
                targetLayer = bankLayer;
            } else if (type === 'chinhanh') {
                icon = branchIcon;
                targetLayer = branchLayer;
            } else if (type === 'atm') {
                icon = atmIcon;
                targetLayer = atmLayer;
            }

            var marker = L.marker([lat, lon], {icon: icon});
            marker.addTo(targetLayer);

            marker.on('click', function() {
                sidebar.classList.remove('open');
                openBtn.style.left = '15px';
                openBtn.style.opacity = '1';
                showInfoPanel({
                    type: type,
                    id: data.id,
                    name: data.name,
                    DiaChi: data.DiaChi,
                    Sdt: data.Sdt,
                    HinhAnh: data.HinhAnh,
                    lng: lon,
                    lat: lat,
                    MaNH: data.MaNH,
                    MaCN: data.MaCN
                });
            });
            return marker;
        }

        all_data_for_map.forEach(item => {
            addMarker(item.lat, item.lng, item, item.type);
        });

        // ==========================================================
        // KHỐI LOGIC ẨN/HIỆN MARKER
        // ==========================================================
        function toggleLayer(layerName) {
            let layer;
            let iconElement;

            if (layerName === 'bank') {
                layer = bankLayer;
                iconElement = document.getElementById('iconBank');
            } else if (layerName === 'branch') {
                layer = branchLayer;
                iconElement = document.getElementById('iconBranch');
            } else if (layerName === 'atm') {
                layer = atmLayer;
                iconElement = document.getElementById('iconATM');
            } else {
                return;
            }

            if (mymap.hasLayer(layer)) {
                mymap.removeLayer(layer);
                iconElement.innerHTML = '<i class="fas fa-eye-slash"></i>';
                iconElement.classList.add('hidden-icon');
            } else {
                mymap.addLayer(layer);
                iconElement.innerHTML = '<i class="fas fa-eye"></i>';
                iconElement.classList.remove('hidden-icon');
            }
        }

        document.getElementById('toggleBank').addEventListener('click', () => toggleLayer('bank'));
        document.getElementById('toggleBranch').addEventListener('click', () => toggleLayer('branch'));
        document.getElementById('toggleATM').addEventListener('click', () => toggleLayer('atm'));

        // ==========================================================
        // KHỐI CHỨC NĂNG TÌM KIẾM
        // ==========================================================
        const searchBox = document.getElementById('searchBox');
        const searchResultsContainer = document.getElementById('searchResults');
        let searchTimer;

        function searchAndDisplayResults(searchText, showDirections = false) {
            searchResultsContainer.innerHTML = '';
            searchResultsContainer.style.display = 'none';

            if (searchText.length < 2 && !showDirections) {
                return;
            }

            let results = all_data_for_map.filter(item =>
                item.name.toLowerCase().includes(searchText) ||
                item.DiaChi.toLowerCase().includes(searchText)
            );

            if (userLocation && showDirections) {
                results.forEach(item => {
                    const itemLat = parseFloat(item.lat);
                    const itemLng = parseFloat(item.lng);
                    if (!isNaN(itemLat) && !isNaN(itemLng)) {
                        item.distance = getDistance(userLocation[0], userLocation[1], itemLat, itemLng);
                    } else {
                        item.distance = Infinity;
                    }
                });
                results.sort((a, b) => (parseFloat(a.distance) || Infinity) - (parseFloat(b.distance) || Infinity));
            } else {
                results.sort((a, b) => a.name.localeCompare(b.name));
            }

            if (results.length > 0) {
                results.slice(0, 10).forEach(item => {
                    const resultElement = document.createElement('div');
                    resultElement.className = 'search-item';

                    let distText = '';
                    if (showDirections && item.distance !== Infinity) {
                        distText = `<span class="distance">${item.distance} km</span>`;
                    }

                    resultElement.innerHTML = `
                        <div>
                            <strong>${item.name}</strong>
                            <div style="font-size: 0.85em; color: #6c757d;">${item.DiaChi}</div>
                        </div>
                        <span class="item-type">${item.type === 'nganhang' ? 'NH' : item.type === 'chinhanh' ? 'CN' : 'ATM'}</span>
                        ${distText}
                    `;
                    resultElement.onclick = function() {
                        showInfoPanel(item);
                        searchResultsContainer.style.display = 'none';
                        // Đảm bảo map zoom tới vị trí sau khi click
                        mymap.setView([item.lat, item.lng], 15);
                    };
                    searchResultsContainer.appendChild(resultElement);
                });
                searchResultsContainer.style.display = 'block';

                if (showDirections && results[0].distance !== Infinity) {
                    const nearestItem = { ...results[0] };
                    setTimeout(() => { showInfoPanel(nearestItem); }, 100);
                }

            } else {
                const noResultElement = document.createElement('div');
                noResultElement.className = 'search-item';
                noResultElement.style.justifyContent = 'center';
                noResultElement.style.cursor = 'default';
                noResultElement.style.fontStyle = 'italic';
                noResultElement.innerHTML = 'Không tìm thấy kết quả phù hợp.';
                searchResultsContainer.appendChild(noResultElement);
                searchResultsContainer.style.display = 'block';
            }
        }

        searchBox.addEventListener('keyup', function(e) {
            clearTimeout(searchTimer);
            const searchText = e.target.value.trim().toLowerCase();

            searchTimer = setTimeout(() => {
                // Kiểm tra xem đã định vị chưa để hiển thị khoảng cách
                const showDirections = userLocation !== null;
                searchAndDisplayResults(searchText, showDirections);
            }, 300);
        });

        document.addEventListener('click', function(e) {
            if (!document.getElementById('searchContainer').contains(e.target)) {
                searchResultsContainer.style.display = 'none';
            }

            const ALL_DATA = <?php echo json_encode($all_data_for_map ?? []); ?>;

// Khai báo các biến danh sách
const bankList = document.getElementById('bankList');
const branchList = document.getElementById('branchList');
const atmList = document.getElementById('atmList');

// Phân loại dữ liệu
const banks = ALL_DATA.filter(item => item.type === 'bank');
const branches = ALL_DATA.filter(item => item.type === 'chinhanh');
const atms = ALL_DATA.filter(item => item.type === 'atm');

/**
 * Hàm tạo và hiển thị danh sách các mục
 * @param {Array} data - Dữ liệu (banks, branches, hoặc atms)
 * @param {HTMLElement} listElement - Phần tử UL để thêm vào
 */
function displayDataList(data, listElement) {
    listElement.innerHTML = ''; // Xóa nội dung cũ
    
    if (data.length === 0) {
        listElement.innerHTML = '<li style="padding: 10px; font-style: italic; color: #6c757d;">Không có dữ liệu.</li>';
        return;
    }
    
    data.forEach(item => {
        const li = document.createElement('li');
        li.className = 'data-item';
        // Sử dụng hàm flyToMarker có sẵn (nếu bạn đã định nghĩa) hoặc zoom trực tiếp
        li.onclick = () => { 
            map.flyTo([item.lat, item.lng], 15); // Zoom đến vị trí
            showInfoPanel(item); // Hiển thị chi tiết (cần đảm bảo hàm này có sẵn)
        };
        
        let subInfo = '';
        if (item.type === 'chinhanh') {
            subInfo = `(Mã NH: ${item.MaNH})`;
        } else if (item.type === 'atm') {
            subInfo = `(TT: ${item.TinhTrang})`;
        }
        
        li.innerHTML = `
            <strong>${item.name}</strong> 
            <span class="sub-info">${subInfo}</span>
            <div class="address">${item.DiaChi || item.Diachi || 'Chưa rõ địa chỉ'}</div>
        `;
        listElement.appendChild(li);
    });
        }

        displayDataList(banks, bankList);
        displayDataList(branches, branchList);
        displayDataList(atms, atmList);

        window.openTab = function(evt, tabName) {
            var i, tabcontent, tablinks;
            tabcontent = document.getElementsByClassName("tab-content");
            for (i = 0; i < tabcontent.length; i++) {
                tabcontent[i].style.display = "none";
            }
            tablinks = document.getElementsByClassName("tab-button");
            for (i = 0; i < tablinks.length; i++) {
                tablinks[i].className = tablinks[i].className.replace(" active", "");
            }
            document.getElementById(tabName).style.display = "block";
            evt.currentTarget.className += " active";
        }

        addAllMarkers();
        
        });
        
    </script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/js/all.min.js"></script>
</body>
</html>