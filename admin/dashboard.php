<?php
// Start session
session_start();

// Include configuration
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// Check if user is logged in
if (!isset($_SESSION['authenticated']) || $_SESSION['authenticated'] !== true) {
    header('Location: login.php');
    exit;
}

// Session timeout (30 minutes)
$timeout = 1800;
if (isset($_SESSION['login_time']) && (time() - $_SESSION['login_time'] > $timeout)) {
    session_destroy();
    header('Location: login.php');
    exit;
}
$_SESSION['login_time'] = time();

// Get user info
$username = $_SESSION['username'] ?? 'Admin';

// Get statistics with caching (optional)
$stats = [];
$recentData = [];
$devices = [];
$notifications = [];
$activities = [];
$charts = [];
$systemInfo = [];

try {
    // 1. Get basic statistics
    $stats['total'] = $pdo->query("SELECT COUNT(*) FROM phone_data")->fetchColumn();
    $stats['today'] = $pdo->query("SELECT COUNT(*) FROM phone_data WHERE DATE(created_at) = CURDATE()")->fetchColumn();
    $stats['week'] = $pdo->query("SELECT COUNT(*) FROM phone_data WHERE YEARWEEK(created_at) = YEARWEEK(CURDATE())")->fetchColumn();
    $stats['month'] = $pdo->query("SELECT COUNT(*) FROM phone_data WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())")->fetchColumn();
    
    // 2. Get device statistics
    $stats['devices'] = $pdo->query("SELECT COUNT(DISTINCT device_info) FROM phone_data WHERE device_info IS NOT NULL")->fetchColumn();
    $stats['users'] = $pdo->query("SELECT COUNT(DISTINCT phone) FROM phone_data")->fetchColumn();
    
    // 3. Get status counts
    $statuses = $pdo->query("SELECT status, COUNT(*) as count FROM phone_data GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
    $stats['pending'] = $statuses['pending'] ?? 0;
    $stats['processed'] = $statuses['processed'] ?? 0;
    $stats['archived'] = $statuses['archived'] ?? 0;
    
    // 4. Get recent data with user info
    $recentData = $pdo->query("
        SELECT id, fullname, phone, email, location, latitude, longitude, 
               device_info, app_version, status, created_at 
        FROM phone_data 
        ORDER BY created_at DESC 
        LIMIT 20
    ")->fetchAll();
    
    // 5. Get device information
    $devices = $pdo->query("
        SELECT device_info, COUNT(*) as count, MAX(created_at) as last_seen 
        FROM phone_data 
        WHERE device_info IS NOT NULL 
        GROUP BY device_info 
        ORDER BY last_seen DESC 
        LIMIT 10
    ")->fetchAll();
    
    // 6. Get recent activities (simulated from logs)
    $activities = $pdo->query("
        SELECT endpoint, request_method, ip_address, created_at 
        FROM api_logs 
        ORDER BY created_at DESC 
        LIMIT 10
    ")->fetchAll();
    
    // 7. Get chart data - Daily submissions (last 7 days)
    $dailyData = $pdo->query("
        SELECT DATE(created_at) as date, COUNT(*) as count 
        FROM phone_data 
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) 
        GROUP BY DATE(created_at) 
        ORDER BY date
    ")->fetchAll();
    
    $charts['daily'] = $dailyData;
    
    // 8. Get monthly submissions (last 12 months)
    $monthlyData = $pdo->query("
        SELECT DATE_FORMAT(created_at, '%Y-%m') as month, COUNT(*) as count 
        FROM phone_data 
        WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH) 
        GROUP BY DATE_FORMAT(created_at, '%Y-%m') 
        ORDER BY month
    ")->fetchAll();
    
    $charts['monthly'] = $monthlyData;
    
    // 9. Get system information
    $systemInfo['php_version'] = phpversion();
    $systemInfo['server_time'] = date('Y-m-d H:i:s');
    $systemInfo['server_ip'] = $_SERVER['SERVER_ADDR'] ?? 'Unknown';
    $systemInfo['database'] = 'Connected';
    
    // 10. Check for notifications
    $notifications = [];
    
    // Check for new data in last 5 minutes
    $newData = $pdo->query("
        SELECT COUNT(*) FROM phone_data 
        WHERE created_at >= DATE_SUB(NOW(), INTERVAL 5 MINUTE)
    ")->fetchColumn();
    
    if ($newData > 0) {
        $notifications[] = [
            'type' => 'info',
            'message' => "$newData new records received in the last 5 minutes"
        ];
    }
    
    // Check for pending data
    if ($stats['pending'] > 0) {
        $notifications[] = [
            'type' => 'warning',
            'message' => "{$stats['pending']} records are pending processing"
        ];
    }
    
    // Check database status
    try {
        $pdo->query("SELECT 1");
        $systemInfo['database_status'] = 'Online';
    } catch (Exception $e) {
        $systemInfo['database_status'] = 'Offline';
        $notifications[] = [
            'type' => 'error',
            'message' => 'Database connection issue detected'
        ];
    }
    
} catch (Exception $e) {
    error_log("Dashboard error: " . $e->getMessage());
    $error = "Error loading dashboard data";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phone Data Management Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <!-- Chart.js for charts -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-mobile-alt"></i>
            <span>PhoneData</span>
        </div>
        
        <nav class="sidebar-nav">
            <a href="#" class="active" data-page="dashboard">
                <i class="fas fa-home"></i> Dashboard
            </a>
            <a href="#" data-page="records">
                <i class="fas fa-database"></i> Records
                <?php if ($stats['total'] > 0): ?>
                    <span class="badge"><?php echo $stats['total']; ?></span>
                <?php endif; ?>
            </a>
            <a href="#" data-page="devices">
                <i class="fas fa-tablet-alt"></i> Devices
                <?php if ($stats['devices'] > 0): ?>
                    <span class="badge"><?php echo $stats['devices']; ?></span>
                <?php endif; ?>
            </a>
            <a href="#" data-page="reports">
                <i class="fas fa-chart-bar"></i> Reports
            </a>
            <a href="#" data-page="location">
                <i class="fas fa-map-marker-alt"></i> Location Map
            </a>
            <a href="#" data-page="settings">
                <i class="fas fa-cog"></i> Settings
            </a>
      <a href="#" class="logout" onclick="logoutUser(event)">
    <i class="fas fa-sign-out-alt"></i> Logout
</a>
        </nav>
    </div>
    
    <!-- Main Content -->
    <div class="main-content">
        <!-- Top Bar -->
        <header class="top-bar">
            <div class="top-bar-left">
                <h1><i class="fas fa-tachometer-alt"></i> Dashboard</h1>
                <span class="date-time">
                    <i class="far fa-calendar-alt"></i> 
                    <?php echo date('l, F d, Y'); ?>
                    <span id="current-time">
                        <i class="far fa-clock"></i> 
                        <?php echo date('h:i:s A'); ?>
                    </span>
                </span>
            </div>
            <div class="top-bar-right">
                <div class="user-info">
                    <i class="fas fa-user-circle"></i>
                    <span><?php echo htmlspecialchars($username); ?></span>
                </div>
                <button class="btn-refresh" onclick="refreshData()">
                    <i class="fas fa-sync-alt"></i> Refresh
                </button>
                <button class="btn-notification" onclick="toggleNotifications()">
                    <i class="fas fa-bell"></i>
                    <?php if (!empty($notifications)): ?>
                        <span class="notification-dot"></span>
                    <?php endif; ?>
                </button>
            </div>
        </header>
        
        <!-- Notifications -->
        <?php if (!empty($notifications)): ?>
        <div class="notifications-container" id="notifications">
            <?php foreach ($notifications as $notification): ?>
                <div class="notification notification-<?php echo $notification['type']; ?>">
                    <i class="fas fa-<?php echo $notification['type'] === 'error' ? 'exclamation-circle' : ($notification['type'] === 'warning' ? 'exclamation-triangle' : 'info-circle'); ?>"></i>
                    <?php echo htmlspecialchars($notification['message']); ?>
                </div>
            <?php endforeach; ?>
        </div>
        <?php endif; ?>
        
        <!-- Dashboard Content -->
        <div class="dashboard-content">
            <!-- Statistics Cards -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon blue">
                        <i class="fas fa-database"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Total Records</h3>
                        <p class="stat-number"><?php echo number_format($stats['total'] ?? 0); ?></p>
                        <span class="stat-label">All time</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon green">
                        <i class="fas fa-calendar-day"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Today's Records</h3>
                        <p class="stat-number"><?php echo number_format($stats['today'] ?? 0); ?></p>
                        <span class="stat-label">
                            <?php 
                            $percent = $stats['today'] > 0 ? round(($stats['today'] / max(1, $stats['total'])) * 100, 1) : 0;
                            echo "$percent% of total";
                            ?>
                        </span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon purple">
                        <i class="fas fa-tablet-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Active Devices</h3>
                        <p class="stat-number"><?php echo number_format($stats['devices'] ?? 0); ?></p>
                        <span class="stat-label">Unique devices</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon orange">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Unique Users</h3>
                        <p class="stat-number"><?php echo number_format($stats['users'] ?? 0); ?></p>
                        <span class="stat-label">Registered users</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon red">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Pending</h3>
                        <p class="stat-number"><?php echo number_format($stats['pending'] ?? 0); ?></p>
                        <span class="stat-label">Need processing</span>
                    </div>
                </div>
                
                <div class="stat-card">
                    <div class="stat-icon teal">
                        <i class="fas fa-server"></i>
                    </div>
                    <div class="stat-info">
                        <h3>System Status</h3>
                        <p class="stat-number" style="font-size:20px;">
                            <span class="status-indicator <?php echo $systemInfo['database_status'] === 'Online' ? 'online' : 'offline'; ?>">
                                ●
                            </span>
                            <?php echo $systemInfo['database_status'] ?? 'Unknown'; ?>
                        </p>
                        <span class="stat-label">Database connection</span>
                    </div>
                </div>
            </div>
            
            <!-- Charts Row -->
            <div class="charts-row">
                <div class="chart-card">
                    <h3><i class="fas fa-chart-line"></i> Last 7 Days</h3>
                    <canvas id="dailyChart"></canvas>
                </div>
                <div class="chart-card">
                    <h3><i class="fas fa-chart-bar"></i> Monthly Trend</h3>
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
            
            <!-- Recent Data Table -->
            <div class="table-container">
                <div class="table-header">
                    <h3><i class="fas fa-list"></i> Recent Phone Data</h3>
                    <div class="table-actions">
                        <input type="text" id="searchInput" placeholder="Search records..." class="search-input">
                        <select id="filterStatus" class="filter-select">
                            <option value="">All Status</option>
                            <option value="pending">Pending</option>
                            <option value="processed">Processed</option>
                            <option value="archived">Archived</option>
                        </select>
                        <button onclick="exportData()" class="btn-export">
                            <i class="fas fa-file-export"></i> Export
                        </button>
                    </div>
                </div>
                
                <div class="table-wrapper">
                    <table id="dataTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Full Name</th>
                                <th>Phone</th>
                                <th>Email</th>
                                <th>Location</th>
                                <th>Device</th>
                                <th>Status</th>
                                <th>Time</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($recentData)): ?>
                                <?php foreach ($recentData as $row): ?>
                                    <tr>
                                        <td><?php echo $row['id']; ?></td>
                                        <td><strong><?php echo htmlspecialchars($row['fullname']); ?></strong></td>
                                        <td><?php echo htmlspecialchars($row['phone']); ?></td>
                                        <td><?php echo htmlspecialchars($row['email'] ?: '-'); ?></td>
                                        <td><?php echo htmlspecialchars($row['location'] ?: '-'); ?></td>
                                        <td>
                                            <span class="device-info" title="<?php echo htmlspecialchars($row['device_info']); ?>">
                                                <?php 
                                                $device = explode(' ', $row['device_info'] ?? '');
                                                echo htmlspecialchars($device[0] ?? 'Unknown');
                                                ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="status-badge status-<?php echo $row['status']; ?>">
                                                <?php echo htmlspecialchars($row['status']); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span title="<?php echo $row['created_at']; ?>">
                                                <?php echo date('H:i:s', strtotime($row['created_at'])); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <div class="action-buttons">
                                                <button onclick="viewRecord(<?php echo $row['id']; ?>)" class="btn-action view" title="View">
                                                    <i class="fas fa-eye"></i>
                                                </button>
                                                <button onclick="editRecord(<?php echo $row['id']; ?>)" class="btn-action edit" title="Edit">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button onclick="deleteRecord(<?php echo $row['id']; ?>)" class="btn-action delete" title="Delete">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="9" class="no-data">
                                        <i class="fas fa-inbox"></i>
                                        <p>No data available</p>
                                        <span>Start receiving data from your mobile app</span>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
                
                <div class="table-footer">
                    <span>Showing <?php echo count($recentData); ?> of <?php echo number_format($stats['total'] ?? 0); ?> records</span>
                    <div class="pagination">
                        <button class="page-btn">&laquo;</button>
                        <button class="page-btn active">1</button>
                        <button class="page-btn">2</button>
                        <button class="page-btn">3</button>
                        <button class="page-btn">&raquo;</button>
                    </div>
                </div>
            </div>
            
            <!-- Devices & Activities Row -->
            <div class="two-column">
                <!-- Device List -->
                <div class="column-card">
                    <h3><i class="fas fa-tablet-alt"></i> Connected Devices</h3>
                    <div class="device-list">
                        <?php if (!empty($devices)): ?>
                            <?php foreach ($devices as $device): ?>
                                <div class="device-item">
                                    <div class="device-icon">
                                        <i class="fas fa-mobile-alt"></i>
                                    </div>
                                    <div class="device-info">
                                        <div class="device-name">
                                            <?php echo htmlspecialchars($device['device_info'] ?: 'Unknown Device'); ?>
                                        </div>
                                        <div class="device-meta">
                                            <span><i class="far fa-clock"></i> Last seen: <?php echo date('H:i', strtotime($device['last_seen'])); ?></span>
                                            <span><i class="fas fa-database"></i> <?php echo $device['count']; ?> records</span>
                                        </div>
                                    </div>
                                    <span class="device-status online"></span>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-data">
                                <i class="fas fa-tablet-alt"></i>
                                <p>No devices connected yet</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                
                <!-- Recent Activity -->
                <div class="column-card">
                    <h3><i class="fas fa-history"></i> Recent Activity</h3>
                    <div class="activity-list">
                        <?php if (!empty($activities)): ?>
                            <?php foreach ($activities as $activity): ?>
                                <div class="activity-item">
                                    <div class="activity-icon">
                                        <?php 
                                        $icon = 'fa-code';
                                        if (strpos($activity['request_method'], 'POST') !== false) $icon = 'fa-upload';
                                        elseif (strpos($activity['request_method'], 'GET') !== false) $icon = 'fa-download';
                                        elseif (strpos($activity['request_method'], 'PUT') !== false) $icon = 'fa-pen';
                                        elseif (strpos($activity['request_method'], 'DELETE') !== false) $icon = 'fa-trash';
                                        ?>
                                        <i class="fas <?php echo $icon; ?>"></i>
                                    </div>
                                    <div class="activity-info">
                                        <div class="activity-action">
                                            <?php echo htmlspecialchars($activity['request_method']); ?> 
                                            <?php echo htmlspecialchars($activity['endpoint']); ?>
                                        </div>
                                        <div class="activity-meta">
                                            <span><i class="fas fa-network-wired"></i> <?php echo htmlspecialchars($activity['ip_address']); ?></span>
                                            <span><i class="far fa-clock"></i> <?php echo date('H:i:s', strtotime($activity['created_at'])); ?></span>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="no-data">
                                <i class="fas fa-history"></i>
                                <p>No recent activity</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            
            <!-- Location Map Section -->
            <div class="map-container" id="mapSection" style="display:none;">
                <h3><i class="fas fa-map-marked-alt"></i> Device Locations</h3>
                <div id="map">
                    <p class="map-placeholder">
                        <i class="fas fa-map"></i>
                        Google Maps integration will appear here
                        <br>
                        <small>Enable location data in your app to see devices on map</small>
                    </p>
                </div>
            </div>
            
            <!-- System Information -->
            <div class="system-info">
                <h3><i class="fas fa-server"></i> System Information</h3>
                <div class="system-grid">
                    <div class="system-item">
                        <label>PHP Version</label>
                        <span><?php echo $systemInfo['php_version'] ?? 'Unknown'; ?></span>
                    </div>
                    <div class="system-item">
                        <label>Server Time</label>
                        <span><?php echo $systemInfo['server_time'] ?? 'Unknown'; ?></span>
                    </div>
                    <div class="system-item">
                        <label>Server IP</label>
                        <span><?php echo $systemInfo['server_ip'] ?? 'Unknown'; ?></span>
                    </div>
                    <div class="system-item">
                        <label>Database</label>
                        <span class="status-indicator <?php echo $systemInfo['database_status'] === 'Online' ? 'online' : 'offline'; ?>">
                            <?php echo $systemInfo['database_status'] ?? 'Unknown'; ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions Floating Button -->
    <div class="quick-actions">
        <button class="quick-action-btn" onclick="addRecord()" title="Add Record">
            <i class="fas fa-plus"></i>
        </button>
        <button class="quick-action-btn" onclick="refreshData()" title="Refresh">
            <i class="fas fa-sync-alt"></i>
        </button>
        <button class="quick-action-btn" onclick="exportData()" title="Export">
            <i class="fas fa-file-export"></i>
        </button>
    </div>
    
    <!-- Modals -->
    <div id="viewModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('viewModal')">&times;</span>
            <h2>Record Details</h2>
            <div id="viewContent"></div>
        </div>
    </div>
    
    <div id="editModal" class="modal" style="display:none;">
        <div class="modal-content">
            <span class="modal-close" onclick="closeModal('editModal')">&times;</span>
            <h2>Edit Record</h2>
            <form id="editForm">
                <input type="hidden" id="editId">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" id="editFullname" required>
                </div>
                <div class="form-group">
                    <label>Phone</label>
                    <input type="text" id="editPhone" required>
                </div>
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" id="editEmail">
                </div>
                <div class="form-group">
                    <label>Location</label>
                    <input type="text" id="editLocation">
                </div>
                <div class="form-group">
                    <label>Status</label>
                    <select id="editStatus">
                        <option value="pending">Pending</option>
                        <option value="processed">Processed</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <button type="submit" class="btn-save">Save Changes</button>
            </form>
        </div>
    </div>
    
    <script src="dashboard.js"></script>
    <script>
        // Initialize charts
        <?php if (!empty($charts['daily'])): ?>
        const dailyData = <?php echo json_encode($charts['daily']); ?>;
        const ctx1 = document.getElementById('dailyChart').getContext('2d');
        new Chart(ctx1, {
            type: 'line',
            data: {
                labels: dailyData.map(d => d.date),
                datasets: [{
                    label: 'Daily Submissions',
                    data: dailyData.map(d => d.count),
                    backgroundColor: 'rgba(102, 126, 234, 0.2)',
                    borderColor: 'rgba(102, 126, 234, 1)',
                    borderWidth: 2,
                    tension: 0.3
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        <?php endif; ?>
        
        <?php if (!empty($charts['monthly'])): ?>
        const monthlyData = <?php echo json_encode($charts['monthly']); ?>;
        const ctx2 = document.getElementById('monthlyChart').getContext('2d');
        new Chart(ctx2, {
            type: 'bar',
            data: {
                labels: monthlyData.map(d => d.month),
                datasets: [{
                    label: 'Monthly Submissions',
                    data: monthlyData.map(d => d.count),
                    backgroundColor: 'rgba(118, 75, 162, 0.6)',
                    borderColor: 'rgba(118, 75, 162, 1)',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        display: false
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });
        <?php endif; ?>
        
        // Auto-refresh every 30 seconds
        setInterval(refreshData, 30000);
        
        // Update clock
        function updateClock() {
            const now = new Date();
            document.getElementById('current-time').innerHTML = 
                '<i class="far fa-clock"></i> ' + 
                now.toLocaleTimeString('en-US', { hour12: true });
        }
        setInterval(updateClock, 1000);
        
        // Search and filter functionality
        document.getElementById('searchInput').addEventListener('keyup', function() {
            filterTable();
        });
        
        document.getElementById('filterStatus').addEventListener('change', function() {
            filterTable();
        });
        
        function filterTable() {
            const input = document.getElementById('searchInput');
            const filter = input.value.toUpperCase();
            const statusFilter = document.getElementById('filterStatus').value;
            const table = document.getElementById('dataTable');
            const tr = table.getElementsByTagName('tr');
            
            for (let i = 1; i < tr.length; i++) {
                let tdName = tr[i].getElementsByTagName('td')[1];
                let tdPhone = tr[i].getElementsByTagName('td')[2];
                let tdEmail = tr[i].getElementsByTagName('td')[3];
                let tdStatus = tr[i].getElementsByTagName('td')[6];
                
                if (tdName && tdPhone && tdEmail && tdStatus) {
                    let txtValue = tdName.textContent + tdPhone.textContent + tdEmail.textContent;
                    let statusValue = tdStatus.textContent.trim().toLowerCase();
                    let filterValue = statusFilter.toLowerCase();
                    
                    let matchesSearch = txtValue.toUpperCase().indexOf(filter) > -1;
                    let matchesStatus = filterValue === '' || statusValue === filterValue;
                    
                    tr[i].style.display = (matchesSearch && matchesStatus) ? '' : 'none';
                }
            }
        }
        
        // Quick action functions
        function refreshData() {
            location.reload();
        }
        
        function addRecord() {
            alert('Add record functionality - open form modal');
        }
        
        function exportData() {
            window.location.href = '?export=true';
        }
        
        function viewRecord(id) {
            document.getElementById('viewModal').style.display = 'block';
            document.getElementById('viewContent').innerHTML = '<p>Loading record #' + id + '...</p>';
            // Fetch record details via AJAX
            fetch('../api/get_data.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data) {
                        const record = data.data[0];
                        document.getElementById('viewContent').innerHTML = `
                            <div class="record-details">
                                <p><strong>ID:</strong> ${record.id}</p>
                                <p><strong>Name:</strong> ${record.fullname}</p>
                                <p><strong>Phone:</strong> ${record.phone}</p>
                                <p><strong>Email:</strong> ${record.email || '-'}</p>
                                <p><strong>Location:</strong> ${record.location || '-'}</p>
                                <p><strong>Device:</strong> ${record.device_info || '-'}</p>
                                <p><strong>Status:</strong> ${record.status}</p>
                                <p><strong>Created:</strong> ${record.created_at}</p>
                            </div>
                        `;
                    } else {
                        document.getElementById('viewContent').innerHTML = '<p>Record not found</p>';
                    }
                })
                .catch(error => {
                    document.getElementById('viewContent').innerHTML = '<p>Error loading record</p>';
                });
        }
        
        function editRecord(id) {
            document.getElementById('editModal').style.display = 'block';
            document.getElementById('editId').value = id;
            
            // Fetch record data
            fetch('../api/get_data.php?id=' + id)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data) {
                        const record = data.data[0];
                        document.getElementById('editFullname').value = record.fullname;
                        document.getElementById('editPhone').value = record.phone;
                        document.getElementById('editEmail').value = record.email || '';
                        document.getElementById('editLocation').value = record.location || '';
                        document.getElementById('editStatus').value = record.status;
                    }
                });
        }
        
        function deleteRecord(id) {
            if (confirm('Are you sure you want to delete record #' + id + '?')) {
                fetch('../api/delete.php?id=' + id, {
                    method: 'DELETE',
                    headers: {
                        'X-API-Key': '<?php echo API_KEY; ?>'
                    }
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('Record deleted successfully');
                        refreshData();
                    } else {
                        alert('Error deleting record: ' + data.message);
                    }
                });
            }
        }
        
        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }
        
        function toggleNotifications() {
            const container = document.getElementById('notifications');
            container.style.display = container.style.display === 'none' ? 'block' : 'none';
        }
        
        // Edit form submission
        document.getElementById('editForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const id = document.getElementById('editId').value;
            const data = {
                id: id,
                fullname: document.getElementById('editFullname').value,
                phone: document.getElementById('editPhone').value,
                email: document.getElementById('editEmail').value,
                location: document.getElementById('editLocation').value,
                status: document.getElementById('editStatus').value
            };
            
            fetch('../api/update.php', {
                method: 'PUT',
                headers: {
                    'Content-Type': 'application/json',
                    'X-API-Key': '<?php echo API_KEY; ?>'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert('Record updated successfully');
                    closeModal('editModal');
                    refreshData();
                } else {
                    alert('Error updating record: ' + data.message);
                }
            });
        });
        
        // Navigation
        document.querySelectorAll('.sidebar-nav a').forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                const page = this.dataset.page;
                
                // Remove active class from all links
                document.querySelectorAll('.sidebar-nav a').forEach(l => l.classList.remove('active'));
                this.classList.add('active');
                
                // Handle page navigation
                if (page === 'dashboard') {
                    document.querySelector('.dashboard-content').style.display = 'block';
                    document.getElementById('mapSection').style.display = 'none';
                    document.querySelector('.charts-row').style.display = 'flex';
                    document.querySelector('.table-container').style.display = 'block';
                } else if (page === 'location') {
                    document.querySelector('.dashboard-content').style.display = 'block';
                    document.getElementById('mapSection').style.display = 'block';
                    document.querySelector('.charts-row').style.display = 'none';
                    document.querySelector('.table-container').style.display = 'none';
                } else if (page === 'records') {
                    document.querySelector('.dashboard-content').style.display = 'block';
                    document.getElementById('mapSection').style.display = 'none';
                    document.querySelector('.charts-row').style.display = 'none';
                    document.querySelector('.table-container').style.display = 'block';
                } else {
                    alert('Page: ' + page + ' (Coming soon)');
                }
            });
        });
        
        // Close modals when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
        }
    </script>
</body>
</html>