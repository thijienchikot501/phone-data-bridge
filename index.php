<?php
// Start session for user management
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📱 Phone Data Receiver Dashboard</title>
    
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* ========== CSS VARIABLES ========== */
        :root {
            --primary: #4F46E5;
            --primary-dark: #4338CA;
            --primary-light: #818CF8;
            --secondary: #10B981;
            --danger: #EF4444;
            --warning: #F59E0B;
            --info: #3B82F6;
            --dark: #1E293B;
            --gray: #64748B;
            --light-gray: #F1F5F9;
            --white: #FFFFFF;
            --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --radius: 12px;
            --transition: all 0.3s ease;
        }

        /* ========== RESET & BASE ========== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Inter', sans-serif;
            background: var(--light-gray);
            color: var(--dark);
            min-height: 100vh;
        }

        /* ========== SIDEBAR ========== */
        .sidebar {
            position: fixed;
            left: 0;
            top: 0;
            width: 260px;
            height: 100vh;
            background: var(--dark);
            color: var(--white);
            padding: 20px 0;
            transition: var(--transition);
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 0 20px 30px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-brand i {
            font-size: 32px;
            color: var(--primary-light);
        }

        .sidebar-brand h2 {
            font-size: 20px;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary-light), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 0;
        }

        .sidebar-menu li {
            padding: 12px 20px;
            margin: 4px 12px;
            border-radius: var(--radius);
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.7);
        }

        .sidebar-menu li:hover {
            background: rgba(255,255,255,0.1);
            color: var(--white);
        }

        .sidebar-menu li.active {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);
        }

        .sidebar-menu li i {
            width: 20px;
            font-size: 18px;
        }

        .sidebar-menu li .badge {
            margin-left: auto;
            background: var(--danger);
            color: white;
            padding: 2px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .sidebar-footer {
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            padding: 20px;
            border-top: 1px solid rgba(255,255,255,0.1);
        }

        .sidebar-footer .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .sidebar-footer .avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 18px;
        }

        /* ========== MAIN CONTENT ========== */
        .main-content {
            margin-left: 260px;
            padding: 20px 30px;
            min-height: 100vh;
        }

        /* ========== TOP NAVBAR ========== */
        .top-nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            margin-bottom: 25px;
            border-bottom: 1px solid #E2E8F0;
        }

        .top-nav-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .menu-toggle {
            display: none;
            background: none;
            border: none;
            font-size: 24px;
            cursor: pointer;
            color: var(--dark);
        }

        .top-nav h1 {
            font-size: 24px;
            font-weight: 600;
        }

        .top-nav h1 span {
            color: var(--gray);
            font-weight: 400;
            font-size: 16px;
        }

        .top-nav-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .search-box {
            display: flex;
            align-items: center;
            background: var(--white);
            padding: 8px 16px;
            border-radius: 50px;
            box-shadow: var(--shadow);
        }

        .search-box input {
            border: none;
            outline: none;
            padding: 5px 10px;
            font-size: 14px;
            width: 200px;
        }

        .search-box i {
            color: var(--gray);
        }

        .notification-btn {
            position: relative;
            background: var(--white);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            box-shadow: var(--shadow);
            transition: var(--transition);
        }

        .notification-btn:hover {
            transform: scale(1.05);
        }

        .notification-btn .dot {
            position: absolute;
            top: 8px;
            right: 8px;
            width: 10px;
            height: 10px;
            background: var(--danger);
            border-radius: 50%;
            border: 2px solid var(--white);
        }

        /* ========== STATS CARDS ========== */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--white);
            padding: 20px 24px;
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
        }

        .stat-left h3 {
            font-size: 14px;
            color: var(--gray);
            font-weight: 500;
            margin-bottom: 5px;
        }

        .stat-left .number {
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .stat-icon.blue { background: #DBEAFE; color: #2563EB; }
        .stat-icon.green { background: #D1FAE5; color: #059669; }
        .stat-icon.yellow { background: #FEF3C7; color: #D97706; }
        .stat-icon.red { background: #FEE2E2; color: #DC2626; }

        /* ========== QUICK ACTIONS ========== */
        .quick-actions {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
            flex-wrap: wrap;
        }

        .action-btn {
            padding: 12px 24px;
            border: none;
            border-radius: var(--radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .action-btn.primary {
            background: var(--primary);
            color: var(--white);
        }

        .action-btn.primary:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 15px rgba(79, 70, 229, 0.4);
        }

        .action-btn.secondary {
            background: var(--white);
            color: var(--dark);
            border: 2px solid #E2E8F0;
        }

        .action-btn.secondary:hover {
            border-color: var(--primary);
            color: var(--primary);
        }

        .action-btn.success {
            background: var(--secondary);
            color: var(--white);
        }

        .action-btn.success:hover {
            background: #059669;
            transform: translateY(-2px);
        }

        /* ========== DATA TABLE ========== */
        .table-container {
            background: var(--white);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .table-header {
            padding: 20px 24px;
            border-bottom: 1px solid #E2E8F0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-header h3 {
            font-size: 18px;
            font-weight: 600;
        }

        .table-header .table-controls {
            display: flex;
            gap: 10px;
        }

        .table-controls select,
        .table-controls input {
            padding: 8px 12px;
            border: 1px solid #E2E8F0;
            border-radius: 8px;
            font-size: 14px;
            outline: none;
        }

        .table-controls select:focus,
        .table-controls input:focus {
            border-color: var(--primary);
        }

        .table-wrapper {
            overflow-x: auto;
            padding: 0 24px 24px 24px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        thead {
            background: var(--light-gray);
        }

        thead th {
            padding: 12px 16px;
            text-align: left;
            font-weight: 600;
            color: var(--gray);
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #E2E8F0;
        }

        tbody td {
            padding: 14px 16px;
            border-bottom: 1px solid #F1F5F9;
        }

        tbody tr:hover {
            background: #FAFBFC;
        }

        .status-badge {
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-badge.pending {
            background: #FEF3C7;
            color: #D97706;
        }

        .status-badge.processed {
            background: #D1FAE5;
            color: #059669;
        }

        .status-badge.failed {
            background: #FEE2E2;
            color: #DC2626;
        }

        .status-badge.received {
            background: #DBEAFE;
            color: #2563EB;
        }

        .action-icons {
            display: flex;
            gap: 10px;
        }

        .action-icons i {
            cursor: pointer;
            transition: var(--transition);
            color: var(--gray);
        }

        .action-icons i:hover {
            color: var(--primary);
            transform: scale(1.1);
        }

        .action-icons i.fa-trash:hover {
            color: var(--danger);
        }

        /* ========== LOADING ========== */
        .loading {
            text-align: center;
            padding: 40px;
            color: var(--gray);
        }

        .loading i {
            font-size: 30px;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* ========== TOAST NOTIFICATION ========== */
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 16px 24px;
            border-radius: var(--radius);
            color: var(--white);
            font-weight: 500;
            box-shadow: var(--shadow-lg);
            transform: translateX(400px);
            transition: transform 0.3s ease;
            z-index: 9999;
            max-width: 400px;
        }

        .toast.show {
            transform: translateX(0);
        }

        .toast.success {
            background: var(--secondary);
        }

        .toast.error {
            background: var(--danger);
        }

        .toast.info {
            background: var(--info);
        }

        /* ========== RESPONSIVE ========== */
        @media (max-width: 1024px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }

            .menu-toggle {
                display: block;
            }

            .search-box input {
                width: 140px;
            }
        }

        @media (max-width: 768px) {
            .main-content {
                padding: 15px;
            }

            .stats-grid {
                grid-template-columns: 1fr;
            }

            .top-nav {
                flex-direction: column;
                align-items: stretch;
                gap: 15px;
            }

            .top-nav-right {
                justify-content: space-between;
            }

            .search-box input {
                width: 100px;
            }

            .quick-actions {
                flex-direction: column;
            }

            .action-btn {
                justify-content: center;
            }

            .table-header {
                flex-direction: column;
                gap: 15px;
                align-items: stretch;
            }

            .table-controls {
                flex-wrap: wrap;
            }

            .table-controls select,
            .table-controls input {
                flex: 1;
                min-width: 100px;
            }
        }

        @media (max-width: 480px) {
            .stat-card {
                flex-direction: column;
                text-align: center;
                gap: 10px;
            }

            .top-nav h1 {
                font-size: 18px;
            }

            .top-nav h1 span {
                display: none;
            }

            .notification-btn {
                width: 35px;
                height: 35px;
            }

            .search-box input {
                width: 80px;
            }
        }

        /* ========== SCROLLBAR ========== */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: var(--light-gray);
        }

        ::-webkit-scrollbar-thumb {
            background: var(--primary-light);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: var(--primary);
        }
    </style>
</head>
<body>
    <!-- ========== SIDEBAR ========== -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <i class="fas fa-mobile-alt"></i>
            <h2>DataReceiver</h2>
        </div>
        
        <ul class="sidebar-menu">
            <li class="active">
                <i class="fas fa-home"></i>
                <span>Dashboard</span>
            </li>
            <li>
                <i class="fas fa-database"></i>
                <span>All Data</span>
                <span class="badge" id="totalCount">0</span>
            </li>
            <li>
                <i class="fas fa-chart-line"></i>
                <span>Analytics</span>
            </li>
            <li>
                <i class="fas fa-users"></i>
                <span>Devices</span>
                <span class="badge" id="deviceCount">0</span>
            </li>
            <li>
                <i class="fas fa-cog"></i>
                <span>Settings</span>
            </li>
            <li>
                <i class="fas fa-question-circle"></i>
                <span>Help</span>
            </li>
        </ul>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="avatar">A</div>
                <div>
                    <div style="font-weight: 600;">Admin User</div>
                    <div style="font-size: 12px; color: rgba(255,255,255,0.5);">admin@example.com</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- ========== MAIN CONTENT ========== -->
    <main class="main-content">
        <!-- Top Navbar -->
        <nav class="top-nav">
            <div class="top-nav-left">
                <button class="menu-toggle" id="menuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                <h1>
                    Dashboard 
                    <span>| Real-time phone data</span>
                </h1>
            </div>
            <div class="top-nav-right">
                <div class="search-box">
                    <i class="fas fa-search"></i>
                    <input type="text" placeholder="Search data..." id="searchInput">
                </div>
                <button class="notification-btn" id="notifBtn">
                    <i class="fas fa-bell"></i>
                    <span class="dot"></span>
                </button>
            </div>
        </nav>

        <!-- Stats Cards -->
        <div class="stats-grid" id="statsGrid">
            <div class="stat-card">
                <div class="stat-left">
                    <h3>Total Records</h3>
                    <div class="number" id="totalRecords">0</div>
                </div>
                <div class="stat-icon blue">
                    <i class="fas fa-database"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-left">
                    <h3>Today's Data</h3>
                    <div class="number" id="todayRecords">0</div>
                </div>
                <div class="stat-icon green">
                    <i class="fas fa-calendar-day"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-left">
                    <h3>Pending</h3>
                    <div class="number" id="pendingRecords">0</div>
                </div>
                <div class="stat-icon yellow">
                    <i class="fas fa-clock"></i>
                </div>
            </div>
            <div class="stat-card">
                <div class="stat-left">
                    <h3>Unique Devices</h3>
                    <div class="number" id="uniqueDevices">0</div>
                </div>
                <div class="stat-icon red">
                    <i class="fas fa-mobile-alt"></i>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="quick-actions">
            <button class="action-btn primary" onclick="sendTestData()">
                <i class="fas fa-paper-plane"></i>
                Send Test Data
            </button>
            <button class="action-btn secondary" onclick="refreshData()">
                <i class="fas fa-sync"></i>
                Refresh
            </button>
            <button class="action-btn success" onclick="exportData()">
                <i class="fas fa-file-export"></i>
                Export CSV
            </button>
            <button class="action-btn secondary" onclick="clearFilters()">
                <i class="fas fa-filter"></i>
                Clear Filters
            </button>
        </div>

        <!-- Data Table -->
        <div class="table-container">
            <div class="table-header">
                <h3>
                    <i class="fas fa-list" style="color: var(--primary);"></i>
                    Recent Data
                </h3>
                <div class="table-controls">
                    <select id="statusFilter" onchange="applyFilters()">
                        <option value="">All Status</option>
                        <option value="pending">Pending</option>
                        <option value="processed">Processed</option>
                        <option value="failed">Failed</option>
                    </select>
                    <select id="limitFilter" onchange="applyFilters()">
                        <option value="10">10 rows</option>
                        <option value="25" selected>25 rows</option>
                        <option value="50">50 rows</option>
                        <option value="100">100 rows</option>
                    </select>
                </div>
            </div>
            <div class="table-wrapper">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Device ID</th>
                            <th>Phone Number</th>
                            <th>Message</th>
                            <th>Location</th>
                            <th>Received At</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="dataBody">
                        <tr>
                            <td colspan="8" class="loading">
                                <i class="fas fa-spinner"></i>
                                Loading data...
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <!-- Toast Notification -->
    <div class="toast" id="toast"></div>

    <script>
        // ========== SIDEBAR TOGGLE ==========
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('active');
        });

        // Close sidebar on outside click (mobile)
        document.addEventListener('click', function(e) {
            const sidebar = document.getElementById('sidebar');
            const toggle = document.getElementById('menuToggle');
            if (window.innerWidth <= 1024) {
                if (!sidebar.contains(e.target) && !toggle.contains(e.target)) {
                    sidebar.classList.remove('active');
                }
            }
        });

        // ========== TOAST NOTIFICATION ==========
        function showToast(message, type = 'success') {
            const toast = document.getElementById('toast');
            toast.textContent = message;
            toast.className = `toast ${type}`;
            
            // Show
            setTimeout(() => {
                toast.classList.add('show');
            }, 100);

            // Hide after 3 seconds
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }

        // ========== FETCH DATA ==========
        async function fetchData() {
            try {
                const statusFilter = document.getElementById('statusFilter').value;
                const limit = document.getElementById('limitFilter').value;
                const search = document.getElementById('searchInput').value;

                let url = `api/get_data.php?limit=${limit}`;
                if (statusFilter) url += `&status=${statusFilter}`;
                if (search) url += `&search=${encodeURIComponent(search)}`;

                const response = await fetch(url);
                const result = await response.json();

                if (result.status === 'success') {
                    updateTable(result.data);
                    updateStats(result.data);
                    updateBadges(result.data);
                } else {
                    showToast('Error loading data: ' + result.message, 'error');
                }
            } catch (error) {
                console.error('Fetch error:', error);
                showToast('Failed to load data', 'error');
            }
        }

        // ========== UPDATE TABLE ==========
        function updateTable(data) {
            const tbody = document.getElementById('dataBody');
            
            if (!data || data.length === 0) {
                tbody.innerHTML = `
                    <tr>
                        <td colspan="8" style="text-align: center; padding: 40px; color: var(--gray);">
                            <i class="fas fa-inbox" style="font-size: 40px; display: block; margin-bottom: 10px;"></i>
                            No data received yet
                        </td>
                    </tr>
                `;
                return;
            }

            tbody.innerHTML = data.map(item => `
                <tr>
                    <td><strong>#${item.id}</strong></td>
                    <td>
                        <i class="fas fa-mobile-alt" style="color: var(--gray); margin-right: 5px;"></i>
                        ${item.device_id || 'N/A'}
                    </td>
                    <td>${item.phone_number || 'N/A'}</td>
                    <td style="max-width: 150px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        ${item.message || 'N/A'}
                    </td>
                    <td>
                        ${item.location_lat ? 
                            `<i class="fas fa-map-marker-alt" style="color: var(--danger);"></i> 
                             ${item.location_lat.toFixed(4)}, ${item.location_lng.toFixed(4)}` : 
                            'N/A'
                        }
                    </td>
                    <td>${formatDate(item.received_at)}</td>
                    <td>
                        <span class="status-badge ${item.status}">
                            <i class="fas ${getStatusIcon(item.status)}"></i>
                            ${item.status.charAt(0).toUpperCase() + item.status.slice(1)}
                        </span>
                    </td>
                    <td>
                        <div class="action-icons">
                            <i class="fas fa-eye" title="View" onclick="viewData(${item.id})"></i>
                            <i class="fas fa-edit" title="Edit" onclick="editData(${item.id})"></i>
                            <i class="fas fa-trash" title="Delete" onclick="deleteData(${item.id})"></i>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        // ========== UPDATE STATS ==========
        function updateStats(data) {
            const total = data.length;
            const today = data.filter(item => {
                const date = new Date(item.received_at);
                const todayDate = new Date();
                return date.toDateString() === todayDate.toDateString();
            }).length;
            const pending = data.filter(item => item.status === 'pending').length;
            const devices = new Set(data.map(item => item.device_id)).size;

            document.getElementById('totalRecords').textContent = total;
            document.getElementById('todayRecords').textContent = today;
            document.getElementById('pendingRecords').textContent = pending;
            document.getElementById('uniqueDevices').textContent = devices;
        }

        // ========== UPDATE BADGES ==========
        function updateBadges(data) {
            document.getElementById('totalCount').textContent = data.length;
            const devices = new Set(data.map(item => item.device_id)).size;
            document.getElementById('deviceCount').textContent = devices;
        }

        // ========== HELPER FUNCTIONS ==========
        function formatDate(dateString) {
            const date = new Date(dateString);
            const now = new Date();
            const diff = (now - date) / 1000;

            if (diff < 60) return 'Just now';
            if (diff < 3600) return Math.floor(diff / 60) + 'm ago';
            if (diff < 86400) return Math.floor(diff / 3600) + 'h ago';
            return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'});
        }

        function getStatusIcon(status) {
            const icons = {
                'pending': 'fa-clock',
                'processed': 'fa-check-circle',
                'failed': 'fa-times-circle',
                'received': 'fa-check'
            };
            return icons[status] || 'fa-circle';
        }

        // ========== ACTIONS ==========
        function applyFilters() {
            fetchData();
        }

        function clearFilters() {
            document.getElementById('statusFilter').value = '';
            document.getElementById('searchInput').value = '';
            fetchData();
        }

        function refreshData() {
            showToast('Refreshing data...', 'info');
            fetchData();
        }

        async function sendTestData() {
            const testData = {
                api_key: 'YOUR_API_KEY_HERE',
                device_id: 'TEST_' + Math.random().toString(36).substring(7).toUpperCase(),
                phone_number: '+1' + Math.floor(Math.random() * 10000000000),
                message: 'Test message from dashboard at ' + new Date().toLocaleTimeString(),
                location_lat: (Math.random() * 180 - 90).toFixed(6),
                location_lng: (Math.random() * 360 - 180).toFixed(6)
            };

            try {
                const response = await fetch('api/receive_data.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(testData)
                });
                const result = await response.json();

                if (result.status === 'success') {
                    showToast('✅ Test data sent successfully! (ID: ' + result.data_id + ')', 'success');
                    fetchData();
                } else {
                    showToast('❌ Failed: ' + result.message, 'error');
                }
            } catch (error) {
                showToast('Error sending test data', 'error');
            }
        }

        function exportData() {
            showToast('Exporting data to CSV...', 'info');
            // Implementation would go here
            setTimeout(() => {
                showToast('✅ Export complete!', 'success');
            }, 1500);
        }

        function viewData(id) {
            showToast('Viewing data ID: ' + id, 'info');
        }

        function editData(id) {
            showToast('Editing data ID: ' + id, 'info');
        }

        async function deleteData(id) {
            if (confirm('Are you sure you want to delete this record?')) {
                showToast('Deleting record ' + id + '...', 'info');
                // Implementation would go here
                setTimeout(() => {
                    showToast('✅ Record deleted!', 'success');
                    fetchData();
                }, 1000);
            }
        }

        // ========== SEARCH WITH DEBOUNCE ==========
        let searchTimeout;
        document.getElementById('searchInput').addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                fetchData();
            }, 300);
        });

        // ========== NOTIFICATION BUTTON ==========
        document.getElementById('notifBtn').addEventListener('click', function() {
            showToast('📬 No new notifications', 'info');
        });

        // ========== AUTO-REFRESH ==========
        setInterval(fetchData, 30000);

        // ========== INITIAL LOAD ==========
        document.addEventListener('DOMContentLoaded', fetchData);
    </script>
</body>
</html>