<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

include 'config.php';

// Handle form submissions
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['add_prelim'])) {
        $studentnumber = trim($_POST['studentnumber']);
        $studentname = $conn->real_escape_string(trim($_POST['studentname']));
        $semester = intval($_POST['semester']);
        $grade = floatval($_POST['grade']);
        $qar = floatval($_POST['qar']);
        $subject = $conn->real_escape_string(trim($_POST['subject']));
        $date = $conn->real_escape_string($_POST['date']);
        
        $sql = "INSERT INTO prelim (studentnumber, studentname, semester, grade, QAR, subject, date) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiddss", $studentnumber, $studentname, $semester, $grade, $qar, $subject, $date);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Prelim record added successfully!";
            $_SESSION['active_tab'] = 'prelim';
        } else {
            $_SESSION['error'] = "Error adding prelim record: " . $stmt->error;
        }
        $stmt->close();
        
    } elseif (isset($_POST['add_midterm'])) {
        $studentnumber = trim($_POST['studentnumber']);
        $studentname = $conn->real_escape_string(trim($_POST['studentname']));
        $semester = intval($_POST['semester']);
        $grade = floatval($_POST['grade']);
        $qar = floatval($_POST['qar']);
        $subject = $conn->real_escape_string(trim($_POST['subject']));
        $date = $conn->real_escape_string($_POST['date']);
        
        $sql = "INSERT INTO midterm (studentnumber, studentname, semester, grade, QAR, subject, date) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiddss", $studentnumber, $studentname, $semester, $grade, $qar, $subject, $date);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Midterm record added successfully!";
            $_SESSION['active_tab'] = 'midterm';
        } else {
            $_SESSION['error'] = "Error adding midterm record: " . $stmt->error;
        }
        $stmt->close();
        
    } elseif (isset($_POST['add_final'])) {
        $studentnumber = trim($_POST['studentnumber']);
        $studentname = $conn->real_escape_string(trim($_POST['studentname']));
        $semester = intval($_POST['semester']);
        $grade = floatval($_POST['grade']);
        $qar = floatval($_POST['qar']);
        $subject = $conn->real_escape_string(trim($_POST['subject']));
        $date = $conn->real_escape_string($_POST['date']);
        
        $sql = "INSERT INTO final (studentnumber, studentname, semester, grade, QAR, subject, date) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiddss", $studentnumber, $studentname, $semester, $grade, $qar, $subject, $date);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Final record added successfully!";
            $_SESSION['active_tab'] = 'final';
        } else {
            $_SESSION['error'] = "Error adding final record: " . $stmt->error;
        }
        $stmt->close();
        
    } elseif (isset($_POST['update_prelim'])) {
        $id = intval($_POST['id']);
        $studentnumber = trim($_POST['studentnumber']);
        $studentname = $conn->real_escape_string(trim($_POST['studentname']));
        $semester = intval($_POST['semester']);
        $grade = floatval($_POST['grade']);
        $qar = floatval($_POST['qar']);
        $subject = $conn->real_escape_string(trim($_POST['subject']));
        $date = $conn->real_escape_string($_POST['date']);
        
        $sql = "UPDATE prelim SET studentnumber = ?, studentname = ?, semester = ?, grade = ?, QAR = ?, subject = ?, date = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiddssi", $studentnumber, $studentname, $semester, $grade, $qar, $subject, $date, $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Prelim record updated successfully!";
            $_SESSION['active_tab'] = 'prelim';
        } else {
            $_SESSION['error'] = "Error updating prelim record: " . $stmt->error;
        }
        $stmt->close();
        
    } elseif (isset($_POST['update_midterm'])) {
        $id = intval($_POST['id']);
        $studentnumber = trim($_POST['studentnumber']);
        $studentname = $conn->real_escape_string(trim($_POST['studentname']));
        $semester = intval($_POST['semester']);
        $grade = floatval($_POST['grade']);
        $qar = floatval($_POST['qar']);
        $subject = $conn->real_escape_string(trim($_POST['subject']));
        $date = $conn->real_escape_string($_POST['date']);
        
        $sql = "UPDATE midterm SET studentnumber = ?, studentname = ?, semester = ?, grade = ?, QAR = ?, subject = ?, date = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiddssi", $studentnumber, $studentname, $semester, $grade, $qar, $subject, $date, $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Midterm record updated successfully!";
            $_SESSION['active_tab'] = 'midterm';
        } else {
            $_SESSION['error'] = "Error updating midterm record: " . $stmt->error;
        }
        $stmt->close();
        
    } elseif (isset($_POST['update_final'])) {
        $id = intval($_POST['id']);
        $studentnumber = trim($_POST['studentnumber']);
        $studentname = $conn->real_escape_string(trim($_POST['studentname']));
        $semester = intval($_POST['semester']);
        $grade = floatval($_POST['grade']);
        $qar = floatval($_POST['qar']);
        $subject = $conn->real_escape_string(trim($_POST['subject']));
        $date = $conn->real_escape_string($_POST['date']);
        
        $sql = "UPDATE final SET studentnumber = ?, studentname = ?, semester = ?, grade = ?, QAR = ?, subject = ?, date = ? WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ssiddssi", $studentnumber, $studentname, $semester, $grade, $qar, $subject, $date, $id);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Final record updated successfully!";
            $_SESSION['active_tab'] = 'final';
        } else {
            $_SESSION['error'] = "Error updating final record: " . $stmt->error;
        }
        $stmt->close();
        
    } elseif (isset($_POST['delete_record'])) {
        $id = intval($_POST['id']);
        $table = $_POST['table'];
        
        $sql = "DELETE FROM $table WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            $_SESSION['toast'] = "Record deleted successfully!";
            $_SESSION['active_tab'] = $table;
        } else {
            $_SESSION['error'] = "Error deleting record: " . $stmt->error;
        }
        $stmt->close();
    }
    
    header("Location: admin_dashboard.php");
    exit();
}

// Get record data for editing if ID is provided
$edit_data = null;
$edit_table = null;
if (isset($_GET['edit_id']) && isset($_GET['table'])) {
    $edit_id = intval($_GET['edit_id']);
    $edit_table = $_GET['table'];
    
    $sql = "SELECT * FROM $edit_table WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $edit_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows == 1) {
        $edit_data = $result->fetch_assoc();
    }
    $stmt->close();
}

// Display success/error messages
if (isset($_SESSION['success'])) {
    $display_success = $_SESSION['success'];
    unset($_SESSION['success']);
}
if (isset($_SESSION['error'])) {
    $display_error = $_SESSION['error'];
    unset($_SESSION['error']);
}
if (isset($_SESSION['toast'])) {
    $display_toast = $_SESSION['toast'];
    unset($_SESSION['toast']);
}

// Get active tab from session or default to dashboard
$active_tab = isset($_SESSION['active_tab']) ? $_SESSION['active_tab'] : 'dashboard';
unset($_SESSION['active_tab']);

// Get record counts for statistics
$prelim_count = $conn->query("SELECT COUNT(*) as count FROM prelim")->fetch_assoc()['count'];
$midterm_count = $conn->query("SELECT COUNT(*) as count FROM midterm")->fetch_assoc()['count'];
$final_count = $conn->query("SELECT COUNT(*) as count FROM final")->fetch_assoc()['count'];

// Get recent records for dashboard
$recent_prelim = $conn->query("SELECT * FROM prelim ORDER BY date DESC, id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$recent_midterm = $conn->query("SELECT * FROM midterm ORDER BY date DESC, id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
$recent_final = $conn->query("SELECT * FROM final ORDER BY date DESC, id DESC LIMIT 5")->fetch_all(MYSQLI_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Grading System</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: #f8f9fa;
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #2c3e50;
            color: white;
            padding: 20px 0;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
        }

        .sidebar-header {
            padding: 0 20px 20px;
            border-bottom: 1px solid #34495e;
            margin-bottom: 20px;
        }

        .sidebar-header h2 {
            color: white;
            font-size: 1.3rem;
        }

        .sidebar-menu {
            list-style: none;
        }

        .menu-item {
            margin-bottom: 5px;
        }

        .menu-item a {
            display: block;
            padding: 12px 20px;
            color: #bdc3c7;
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
        }

        .menu-item a:hover,
        .menu-item a.active {
            background: #34495e;
            color: white;
            border-left: 4px solid #3498db;
        }

        .submenu {
            list-style: none;
            background: #34495e;
            display: none;
        }

        .submenu.active {
            display: block;
        }

        .submenu a {
            padding: 10px 20px 10px 40px;
            font-size: 0.9rem;
            color: #bdc3c7;
            text-decoration: none;
            display: block;
            cursor: pointer;
        }

        .submenu a:hover {
            background: #2c3e50;
            color: white;
        }

        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 20px;
        }

        .header {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .welcome-message h1 {
            color: #2c3e50;
            margin-bottom: 5px;
            font-size: 1.8rem;
        }

        .welcome-message p {
            color: #7f8c8d;
            font-size: 1rem;
        }

        .logout-btn {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s;
            font-size: 0.9rem;
        }

        .logout-btn:hover {
            background: #c0392b;
        }

        .content-area {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            min-height: 500px;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ecf0f1;
        }

        .table-header h2 {
            color: #2c3e50;
            font-size: 1.5rem;
        }

        .add-record-btn {
            background: #27ae60;
            color: white;
            padding: 12px 25px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            font-weight: bold;
            transition: background 0.3s;
        }

        .add-record-btn:hover {
            background: #219a52;
        }

        .table-container {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
        }

        th {
            background: #34495e;
            color: white;
            font-weight: bold;
            font-size: 0.9rem;
        }

        tr:hover {
            background: #f8f9fa;
        }

        td {
            color: #2c3e50;
            font-size: 0.9rem;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .edit-btn {
            background: #3498db;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            text-decoration: none;
        }

        .edit-btn:hover {
            background: #2980b9;
        }

        .delete-btn {
            background: #e74c3c;
            color: white;
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .delete-btn:hover {
            background: #c0392b;
        }

        .no-data {
            text-align: center;
            color: #7f8c8d;
            padding: 60px 20px;
            font-style: italic;
            font-size: 1.1rem;
        }

        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            text-align: center;
            border-left: 5px solid #3498db;
        }

        .stat-number {
            font-size: 2.5rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .stat-label {
            color: #7f8c8d;
            font-size: 1rem;
            font-weight: 500;
        }

        .alert {
            padding: 15px 20px;
            margin-bottom: 25px;
            border-radius: 5px;
            text-align: center;
            font-weight: 500;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        /* Recent Records Tables */
        .recent-records {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(400px, 1fr));
            gap: 25px;
            margin-top: 30px;
        }

        .recent-table-container {
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        .recent-table-header {
            background: #34495e;
            color: white;
            padding: 15px 20px;
            font-weight: bold;
            font-size: 1.1rem;
        }

        .recent-table {
            width: 100%;
            border-collapse: collapse;
        }

        .recent-table th,
        .recent-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #ecf0f1;
            font-size: 0.85rem;
        }

        .recent-table th {
            background: #f8f9fa;
            color: #2c3e50;
            font-weight: 600;
        }

        .recent-table tr:last-child td {
            border-bottom: none;
        }

        .view-all-link {
            display: block;
            text-align: center;
            padding: 12px;
            background: #f8f9fa;
            color: #3498db;
            text-decoration: none;
            font-weight: 500;
            transition: background 0.3s;
        }

        .view-all-link:hover {
            background: #ecf0f1;
        }

        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 1000;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            backdrop-filter: blur(5px);
            overflow-y: auto;
            padding: 20px 0;
        }

        .modal-content {
            background-color: white;
            margin: 20px auto;
            padding: 30px;
            border-radius: 10px;
            width: 500px;
            max-width: 90%;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
            animation: modalSlideIn 0.3s ease-out;
            position: relative;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #ecf0f1;
        }

        .modal-header h3 {
            color: #2c3e50;
            font-size: 1.3rem;
            margin: 0;
        }

        .close-btn {
            background: none;
            border: none;
            font-size: 28px;
            cursor: pointer;
            color: #7f8c8d;
            transition: color 0.3s;
            padding: 0;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .close-btn:hover {
            color: #34495e;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #2c3e50;
            font-weight: bold;
            font-size: 0.9rem;
        }

        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #bdc3c7;
            border-radius: 5px;
            font-size: 14px;
            transition: border-color 0.3s;
        }

        .form-group input:focus {
            border-color: #3498db;
            outline: none;
            box-shadow: 0 0 5px rgba(52, 152, 219, 0.3);
        }

        .submit-btn {
            background: #3498db;
            color: white;
            padding: 15px 30px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            width: 100%;
            transition: background 0.3s;
            margin-top: 10px;
        }

        .submit-btn:hover {
            background: #2980b9;
        }

        h2 {
            color: #2c3e50;
            margin-bottom: 20px;
            font-size: 1.8rem;
        }

        /* Toast Notification Styles */
.toast {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #27ae60;
    color: white;
    padding: 15px 25px;
    border-radius: 5px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    z-index: 1001;
    animation: slideInRight 0.3s ease-out;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
}

.toast.hiding {
    animation: slideOutRight 0.3s ease-in;
}

.toast.logout-toast {
    background: #3498db;
}

.toast.error-toast {
    background: #e74c3c;
}

.toast.warning-toast {
    background: #f39c12;
}

.toast-icon {
    font-size: 20px;
}

@keyframes slideInRight {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

@keyframes slideOutRight {
    from {
        transform: translateX(0);
        opacity: 1;
    }
    to {
        transform: translateX(100%);
        opacity: 0;
    }
}

        .toast-icon {
            font-size: 20px;
        }

        /* Delete Confirmation Modal */
        .delete-modal {
            display: none;
            position: fixed;
            z-index: 1002;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .delete-modal-content {
            background-color: white;
            margin: 20% auto;
            padding: 30px;
            border-radius: 10px;
            width: 400px;
            max-width: 90%;
            text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.3);
        }

        .delete-modal h3 {
            color: #e74c3c;
            margin-bottom: 15px;
        }

        .delete-modal p {
            color: #7f8c8d;
            margin-bottom: 25px;
        }

        .modal-buttons {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .confirm-delete-btn {
            background: #e74c3c;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .confirm-delete-btn:hover {
            background: #c0392b;
        }

        .cancel-delete-btn {
            background: #95a5a6;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
        }

        .cancel-delete-btn:hover {
            background: #7f8c8d;
        }

        /* Edit Modal Specific Styles */
        .edit-modal {
            display: none;
        }

        .edit-modal.active {
            display: block;
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h2>Admin Dashboard</h2>
        </div>
        <ul class="sidebar-menu">
            <li class="menu-item">
                <a href="#" class="<?php echo $active_tab == 'dashboard' ? 'active' : ''; ?>" onclick="showTab('dashboard')">
                    📊 Dashboard
                </a>
            </li>
            <li class="menu-item">
                <a href="#" onclick="toggleSubmenu('records')">
                    📁 Student Records ▼
                </a>
                <ul class="submenu" id="records-submenu">
                    <li><a href="#" class="<?php echo $active_tab == 'prelim' ? 'active' : ''; ?>" onclick="showTab('prelim')">Prelim Grades</a></li>
                    <li><a href="#" class="<?php echo $active_tab == 'midterm' ? 'active' : ''; ?>" onclick="showTab('midterm')">Midterm Grades</a></li>
                    <li><a href="#" class="<?php echo $active_tab == 'final' ? 'active' : ''; ?>" onclick="showTab('final')">Final Grades</a></li>
                </ul>
            </li>
        </ul>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="header">
            <div class="welcome-message">
                <h1>Welcome, Admin <?php echo $_SESSION['username']; ?>!</h1>
                <p>Manage student grades and system data</p>
            </div>
            <a href="logout.php" class="logout-btn">Logout</a>
        </div>

        <div class="content-area">
            <!-- Display success/error messages -->
            <?php if (isset($display_success)): ?>
                <div class="alert alert-success"><?php echo $display_success; ?></div>
            <?php endif; ?>
            
            <?php if (isset($display_error)): ?>
                <div class="alert alert-error"><?php echo $display_error; ?></div>
            <?php endif; ?>

            <!-- Dashboard Tab -->
            <div id="dashboard" class="tab-content <?php echo $active_tab == 'dashboard' ? 'active' : ''; ?>">
                <h2>System Overview</h2>
                <div class="stats-cards">
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $prelim_count; ?></div>
                        <div class="stat-label">Prelim Records</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $midterm_count; ?></div>
                        <div class="stat-label">Midterm Records</div>
                    </div>
                    <div class="stat-card">
                        <div class="stat-number"><?php echo $final_count; ?></div>
                        <div class="stat-label">Final Records</div>
                    </div>
                </div>

                <!-- Recent Records Section -->
                <h2 style="margin-top: 40px;">Recent Records</h2>
                <div class="recent-records">
                    <!-- Recent Prelim Records -->
                    <div class="recent-table-container">
                        <div class="recent-table-header">Recent Prelim Grades</div>
                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>Student No.</th>
                                    <th>Name</th>
                                    <th>Subject</th>
                                    <th>Grade</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recent_prelim)): ?>
                                    <?php foreach($recent_prelim as $record): ?>
                                        <tr>
                                            <td><?php echo $record['studentnumber']; ?></td>
                                            <td><?php echo $record['studentname']; ?></td>
                                            <td><?php echo $record['subject']; ?></td>
                                            <td><?php echo $record['grade']; ?></td>
                                            <td><?php echo $record['date']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: #7f8c8d; padding: 20px;">No prelim records found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <a href="#" class="view-all-link" onclick="showTab('prelim')">View All Prelim Records</a>
                    </div>

                    <!-- Recent Midterm Records -->
                    <div class="recent-table-container">
                        <div class="recent-table-header">Recent Midterm Grades</div>
                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>Student No.</th>
                                    <th>Name</th>
                                    <th>Subject</th>
                                    <th>Grade</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recent_midterm)): ?>
                                    <?php foreach($recent_midterm as $record): ?>
                                        <tr>
                                            <td><?php echo $record['studentnumber']; ?></td>
                                            <td><?php echo $record['studentname']; ?></td>
                                            <td><?php echo $record['subject']; ?></td>
                                            <td><?php echo $record['grade']; ?></td>
                                            <td><?php echo $record['date']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: #7f8c8d; padding: 20px;">No midterm records found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <a href="#" class="view-all-link" onclick="showTab('midterm')">View All Midterm Records</a>
                    </div>

                    <!-- Recent Final Records -->
                    <div class="recent-table-container">
                        <div class="recent-table-header">Recent Final Grades</div>
                        <table class="recent-table">
                            <thead>
                                <tr>
                                    <th>Student No.</th>
                                    <th>Name</th>
                                    <th>Subject</th>
                                    <th>Grade</th>
                                    <th>Date</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($recent_final)): ?>
                                    <?php foreach($recent_final as $record): ?>
                                        <tr>
                                            <td><?php echo $record['studentnumber']; ?></td>
                                            <td><?php echo $record['studentname']; ?></td>
                                            <td><?php echo $record['subject']; ?></td>
                                            <td><?php echo $record['grade']; ?></td>
                                            <td><?php echo $record['date']; ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center; color: #7f8c8d; padding: 20px;">No final records found</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                        <a href="#" class="view-all-link" onclick="showTab('final')">View All Final Records</a>
                    </div>
                </div>
            </div>

            <!-- Prelim Grades Tab -->
            <div id="prelim" class="tab-content <?php echo $active_tab == 'prelim' ? 'active' : ''; ?>">
                <div class="table-header">
                    <h2>Prelim Grades</h2>
                    <button class="add-record-btn" onclick="openModal('prelim')">+ Add Record</button>
                </div>
                <div class="table-container">
                    <?php
                    $prelim_query = "SELECT * FROM prelim ORDER BY date DESC";
                    $prelim_result = $conn->query($prelim_query);
                    
                    if ($prelim_result->num_rows > 0) {
                        echo '<table>';
                        echo '<tr><th>ID</th><th>Student Number</th><th>Student Name</th><th>Semester</th><th>Grade</th><th>QAR</th><th>Subject</th><th>Date</th><th>Actions</th></tr>';
                        while($row = $prelim_result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>'.$row['id'].'</td>';
                            echo '<td>'.$row['studentnumber'].'</td>';
                            echo '<td>'.$row['studentname'].'</td>';
                            echo '<td>'.$row['semester'].'</td>';
                            echo '<td>'.$row['grade'].'</td>';
                            echo '<td>'.$row['QAR'].'</td>';
                            echo '<td>'.$row['subject'].'</td>';
                            echo '<td>'.$row['date'].'</td>';
                            echo '<td class="action-buttons">';
                            echo '<button class="edit-btn" onclick="openEditModal('.$row['id'].', \'prelim\')">Edit</button>';
                            echo '<button class="delete-btn" onclick="confirmDelete('.$row['id'].', \'prelim\')">Delete</button>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                    } else {
                        echo '<div class="no-data">No prelim records found</div>';
                    }
                    ?>
                </div>
            </div>

            <!-- Midterm Grades Tab -->
            <div id="midterm" class="tab-content <?php echo $active_tab == 'midterm' ? 'active' : ''; ?>">
                <div class="table-header">
                    <h2>Midterm Grades</h2>
                    <button class="add-record-btn" onclick="openModal('midterm')">+ Add Record</button>
                </div>
                <div class="table-container">
                    <?php
                    $midterm_query = "SELECT * FROM midterm ORDER BY date DESC";
                    $midterm_result = $conn->query($midterm_query);
                    
                    if ($midterm_result->num_rows > 0) {
                        echo '<table>';
                        echo '<tr><th>ID</th><th>Student Number</th><th>Student Name</th><th>Semester</th><th>Grade</th><th>QAR</th><th>Subject</th><th>Date</th><th>Actions</th></tr>';
                        while($row = $midterm_result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>'.$row['id'].'</td>';
                            echo '<td>'.$row['studentnumber'].'</td>';
                            echo '<td>'.$row['studentname'].'</td>';
                            echo '<td>'.$row['semester'].'</td>';
                            echo '<td>'.$row['grade'].'</td>';
                            echo '<td>'.$row['QAR'].'</td>';
                            echo '<td>'.$row['subject'].'</td>';
                            echo '<td>'.$row['date'].'</td>';
                            echo '<td class="action-buttons">';
                            echo '<button class="edit-btn" onclick="openEditModal('.$row['id'].', \'midterm\')">Edit</button>';
                            echo '<button class="delete-btn" onclick="confirmDelete('.$row['id'].', \'midterm\')">Delete</button>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                    } else {
                        echo '<div class="no-data">No midterm records found</div>';
                    }
                    ?>
                </div>
            </div>

            <!-- Final Grades Tab -->
            <div id="final" class="tab-content <?php echo $active_tab == 'final' ? 'active' : ''; ?>">
                <div class="table-header">
                    <h2>Final Grades</h2>
                    <button class="add-record-btn" onclick="openModal('final')">+ Add Record</button>
                </div>
                <div class="table-container">
                    <?php
                    $final_query = "SELECT * FROM final ORDER BY date DESC";
                    $final_result = $conn->query($final_query);
                    
                    if ($final_result->num_rows > 0) {
                        echo '<table>';
                        echo '<tr><th>ID</th><th>Student Number</th><th>Student Name</th><th>Semester</th><th>Grade</th><th>QAR</th><th>Subject</th><th>Date</th><th>Actions</th></tr>';
                        while($row = $final_result->fetch_assoc()) {
                            echo '<tr>';
                            echo '<td>'.$row['id'].'</td>';
                            echo '<td>'.$row['studentnumber'].'</td>';
                            echo '<td>'.$row['studentname'].'</td>';
                            echo '<td>'.$row['semester'].'</td>';
                            echo '<td>'.$row['grade'].'</td>';
                            echo '<td>'.$row['QAR'].'</td>';
                            echo '<td>'.$row['subject'].'</td>';
                            echo '<td>'.$row['date'].'</td>';
                            echo '<td class="action-buttons">';
                            echo '<button class="edit-btn" onclick="openEditModal('.$row['id'].', \'final\')">Edit</button>';
                            echo '<button class="delete-btn" onclick="confirmDelete('.$row['id'].', \'final\')">Delete</button>';
                            echo '</td>';
                            echo '</tr>';
                        }
                        echo '</table>';
                    } else {
                        echo '<div class="no-data">No final records found</div>';
                    }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Record Modals -->
    <div id="prelimModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add Prelim Record</h3>
                <button class="close-btn" onclick="closeModal('prelimModal')">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="prelim_studentnumber">Student Number:</label>
                    <input type="text" id="prelim_studentnumber" name="studentnumber" required pattern="[0-9]+" title="Please enter numbers only" placeholder="Enter student number">
                </div>
                <div class="form-group">
                    <label for="prelim_studentname">Student Name:</label>
                    <input type="text" id="prelim_studentname" name="studentname" required placeholder="Enter student name">
                </div>
                <div class="form-group">
                    <label for="prelim_semester">Semester:</label>
                    <input type="number" id="prelim_semester" name="semester" required min="1" max="10" placeholder="Enter semester">
                </div>
                <div class="form-group">
                    <label for="prelim_grade">Grade:</label>
                    <input type="number" step="0.01" id="prelim_grade" name="grade" required min="0" max="100" placeholder="Enter grade">
                </div>
                <div class="form-group">
                    <label for="prelim_qar">QAR:</label>
                    <input type="number" step="0.01" id="prelim_qar" name="qar" required min="0" max="100" placeholder="Enter QAR">
                </div>
                <div class="form-group">
                    <label for="prelim_subject">Subject:</label>
                    <input type="text" id="prelim_subject" name="subject" required placeholder="Enter subject name">
                </div>
                <div class="form-group">
                    <label for="prelim_date">Date:</label>
                    <input type="date" id="prelim_date" name="date" required>
                </div>
                <button type="submit" name="add_prelim" class="submit-btn">Save Record</button>
            </form>
        </div>
    </div>

    <div id="midtermModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add Midterm Record</h3>
                <button class="close-btn" onclick="closeModal('midtermModal')">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="midterm_studentnumber">Student Number:</label>
                    <input type="text" id="midterm_studentnumber" name="studentnumber" required pattern="[0-9]+" title="Please enter numbers only" placeholder="Enter student number">
                </div>
                <div class="form-group">
                    <label for="midterm_studentname">Student Name:</label>
                    <input type="text" id="midterm_studentname" name="studentname" required placeholder="Enter student name">
                </div>
                <div class="form-group">
                    <label for="midterm_semester">Semester:</label>
                    <input type="number" id="midterm_semester" name="semester" required min="1" max="10" placeholder="Enter semester">
                </div>
                <div class="form-group">
                    <label for="midterm_grade">Grade:</label>
                    <input type="number" step="0.01" id="midterm_grade" name="grade" required min="0" max="100" placeholder="Enter grade">
                </div>
                <div class="form-group">
                    <label for="midterm_qar">QAR:</label>
                    <input type="number" step="0.01" id="midterm_qar" name="qar" required min="0" max="100" placeholder="Enter QAR">
                </div>
                <div class="form-group">
                    <label for="midterm_subject">Subject:</label>
                    <input type="text" id="midterm_subject" name="subject" required placeholder="Enter subject name">
                </div>
                <div class="form-group">
                    <label for="midterm_date">Date:</label>
                    <input type="date" id="midterm_date" name="date" required>
                </div>
                <button type="submit" name="add_midterm" class="submit-btn">Save Record</button>
            </form>
        </div>
    </div>

    <div id="finalModal" class="modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Add Final Record</h3>
                <button class="close-btn" onclick="closeModal('finalModal')">&times;</button>
            </div>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="final_studentnumber">Student Number:</label>
                    <input type="text" id="final_studentnumber" name="studentnumber" required pattern="[0-9]+" title="Please enter numbers only" placeholder="Enter student number">
                </div>
                <div class="form-group">
                    <label for="final_studentname">Student Name:</label>
                    <input type="text" id="final_studentname" name="studentname" required placeholder="Enter student name">
                </div>
                <div class="form-group">
                    <label for="final_semester">Semester:</label>
                    <input type="number" id="final_semester" name="semester" required min="1" max="10" placeholder="Enter semester">
                </div>
                <div class="form-group">
                    <label for="final_grade">Grade:</label>
                    <input type="number" step="0.01" id="final_grade" name="grade" required min="0" max="100" placeholder="Enter grade">
                </div>
                <div class="form-group">
                    <label for="final_qar">QAR:</label>
                    <input type="number" step="0.01" id="final_qar" name="qar" required min="0" max="100" placeholder="Enter QAR">
                </div>
                <div class="form-group">
                    <label for="final_subject">Subject:</label>
                    <input type="text" id="final_subject" name="subject" required placeholder="Enter subject name">
                </div>
                <div class="form-group">
                    <label for="final_date">Date:</label>
                    <input type="date" id="final_date" name="date" required>
                </div>
                <button type="submit" name="add_final" class="submit-btn">Save Record</button>
            </form>
        </div>
    </div>

    <!-- Edit Record Modals -->
    <div id="editPrelimModal" class="modal edit-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Prelim Record</h3>
                <button class="close-btn" onclick="closeEditModal('prelim')">&times;</button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="id" id="edit_prelim_id">
                <div class="form-group">
                    <label for="edit_prelim_studentnumber">Student Number:</label>
                    <input type="text" id="edit_prelim_studentnumber" name="studentnumber" required pattern="[0-9]+" title="Please enter numbers only" placeholder="Enter student number">
                </div>
                <div class="form-group">
                    <label for="edit_prelim_studentname">Student Name:</label>
                    <input type="text" id="edit_prelim_studentname" name="studentname" required placeholder="Enter student name">
                </div>
                <div class="form-group">
                    <label for="edit_prelim_semester">Semester:</label>
                    <input type="number" id="edit_prelim_semester" name="semester" required min="1" max="10" placeholder="Enter semester">
                </div>
                <div class="form-group">
                    <label for="edit_prelim_grade">Grade:</label>
                    <input type="number" step="0.01" id="edit_prelim_grade" name="grade" required min="0" max="100" placeholder="Enter grade">
                </div>
                <div class="form-group">
                    <label for="edit_prelim_qar">QAR:</label>
                    <input type="number" step="0.01" id="edit_prelim_qar" name="qar" required min="0" max="100" placeholder="Enter QAR">
                </div>
                <div class="form-group">
                    <label for="edit_prelim_subject">Subject:</label>
                    <input type="text" id="edit_prelim_subject" name="subject" required placeholder="Enter subject name">
                </div>
                <div class="form-group">
                    <label for="edit_prelim_date">Date:</label>
                    <input type="date" id="edit_prelim_date" name="date" required>
                </div>
                <button type="submit" name="update_prelim" class="submit-btn">Update Record</button>
            </form>
        </div>
    </div>

    <div id="editMidtermModal" class="modal edit-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Midterm Record</h3>
                <button class="close-btn" onclick="closeEditModal('midterm')">&times;</button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="id" id="edit_midterm_id">
                <div class="form-group">
                    <label for="edit_midterm_studentnumber">Student Number:</label>
                    <input type="text" id="edit_midterm_studentnumber" name="studentnumber" required pattern="[0-9]+" title="Please enter numbers only" placeholder="Enter student number">
                </div>
                <div class="form-group">
                    <label for="edit_midterm_studentname">Student Name:</label>
                    <input type="text" id="edit_midterm_studentname" name="studentname" required placeholder="Enter student name">
                </div>
                <div class="form-group">
                    <label for="edit_midterm_semester">Semester:</label>
                    <input type="number" id="edit_midterm_semester" name="semester" required min="1" max="10" placeholder="Enter semester">
                </div>
                <div class="form-group">
                    <label for="edit_midterm_grade">Grade:</label>
                    <input type="number" step="0.01" id="edit_midterm_grade" name="grade" required min="0" max="100" placeholder="Enter grade">
                </div>
                <div class="form-group">
                    <label for="edit_midterm_qar">QAR:</label>
                    <input type="number" step="0.01" id="edit_midterm_qar" name="qar" required min="0" max="100" placeholder="Enter QAR">
                </div>
                <div class="form-group">
                    <label for="edit_midterm_subject">Subject:</label>
                    <input type="text" id="edit_midterm_subject" name="subject" required placeholder="Enter subject name">
                </div>
                <div class="form-group">
                    <label for="edit_midterm_date">Date:</label>
                    <input type="date" id="edit_midterm_date" name="date" required>
                </div>
                <button type="submit" name="update_midterm" class="submit-btn">Update Record</button>
            </form>
        </div>
    </div>

    <div id="editFinalModal" class="modal edit-modal">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Final Record</h3>
                <button class="close-btn" onclick="closeEditModal('final')">&times;</button>
            </div>
            <form method="POST" action="">
                <input type="hidden" name="id" id="edit_final_id">
                <div class="form-group">
                    <label for="edit_final_studentnumber">Student Number:</label>
                    <input type="text" id="edit_final_studentnumber" name="studentnumber" required pattern="[0-9]+" title="Please enter numbers only" placeholder="Enter student number">
                </div>
                <div class="form-group">
                    <label for="edit_final_studentname">Student Name:</label>
                    <input type="text" id="edit_final_studentname" name="studentname" required placeholder="Enter student name">
                </div>
                <div class="form-group">
                    <label for="edit_final_semester">Semester:</label>
                    <input type="number" id="edit_final_semester" name="semester" required min="1" max="10" placeholder="Enter semester">
                </div>
                <div class="form-group">
                    <label for="edit_final_grade">Grade:</label>
                    <input type="number" step="0.01" id="edit_final_grade" name="grade" required min="0" max="100" placeholder="Enter grade">
                </div>
                <div class="form-group">
                    <label for="edit_final_qar">QAR:</label>
                    <input type="number" step="0.01" id="edit_final_qar" name="qar" required min="0" max="100" placeholder="Enter QAR">
                </div>
                <div class="form-group">
                    <label for="edit_final_subject">Subject:</label>
                    <input type="text" id="edit_final_subject" name="subject" required placeholder="Enter subject name">
                </div>
                <div class="form-group">
                    <label for="edit_final_date">Date:</label>
                    <input type="date" id="edit_final_date" name="date" required>
                </div>
                <button type="submit" name="update_final" class="submit-btn">Update Record</button>
            </form>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteModal" class="delete-modal">
        <div class="delete-modal-content">
            <h3>🗑️ Confirm Delete</h3>
            <p>Are you sure you want to delete this record? This action cannot be undone.</p>
            <form method="POST" action="" id="deleteForm">
                <input type="hidden" name="id" id="deleteId">
                <input type="hidden" name="table" id="deleteTable">
                <input type="hidden" name="delete_record" value="1">
                <div class="modal-buttons">
                    <button type="button" class="cancel-delete-btn" onclick="closeDeleteModal()">Cancel</button>
                    <button type="submit" class="confirm-delete-btn">Delete</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Toast Notification -->
    <?php if (isset($display_toast)): ?>
        <div class="toast" id="toast">
            <span class="toast-icon">✅</span>
            <span><?php echo $display_toast; ?></span>
        </div>
    <?php endif; ?>

    <script>
        // Tab navigation
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => {
                tab.classList.remove('active');
            });
            document.getElementById(tabName).classList.add('active');
            
            // Update active menu items
            document.querySelectorAll('.sidebar-menu a').forEach(link => {
                link.classList.remove('active');
            });
            
            // Set active state for current tab
            if (tabName === 'dashboard') {
                document.querySelector('.menu-item a').classList.add('active');
            } else {
                const activeLink = document.querySelector(`.submenu a[onclick="showTab('${tabName}')"]`);
                if (activeLink) {
                    activeLink.classList.add('active');
                    // Also activate the parent menu
                    activeLink.closest('.submenu').previousElementSibling.classList.add('active');
                }
            }
        }

        // Toggle submenu
        function toggleSubmenu(menu) {
            const submenu = document.getElementById(menu + '-submenu');
            submenu.classList.toggle('active');
        }

        // Add modal functions
        function openModal(type) {
            document.getElementById(type + 'Modal').style.display = 'block';
        }

        function closeModal(modalId) {
            document.getElementById(modalId).style.display = 'none';
        }

        // Edit modal functions
        function openEditModal(id, table) {
            // Redirect to same page with edit parameters
            window.location.href = `admin_dashboard.php?edit_id=${id}&table=${table}`;
        }

        function closeEditModal(table) {
            document.getElementById('edit' + table.charAt(0).toUpperCase() + table.slice(1) + 'Modal').style.display = 'none';
            // Remove edit parameters from URL
            window.history.replaceState({}, document.title, 'admin_dashboard.php');
        }

        // Delete confirmation functions
        function confirmDelete(id, table) {
            document.getElementById('deleteId').value = id;
            document.getElementById('deleteTable').value = table;
            document.getElementById('deleteModal').style.display = 'block';
        }

        function closeDeleteModal() {
            document.getElementById('deleteModal').style.display = 'none';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            if (event.target.classList.contains('modal')) {
                event.target.style.display = 'none';
            }
            if (event.target.classList.contains('delete-modal')) {
                closeDeleteModal();
            }
        }

        // Auto-hide toast notification
        document.addEventListener('DOMContentLoaded', function() {
            // Set today's date as default in date fields
            const today = new Date().toISOString().split('T')[0];
            document.querySelectorAll('input[type="date"]').forEach(input => {
                if (!input.value) {
                    input.value = today;
                }
            });

            // Auto-hide toast after 3 seconds
            const toast = document.getElementById('toast');
            if (toast) {
                setTimeout(() => {
                    toast.classList.add('hiding');
                    setTimeout(() => {
                        toast.remove();
                    }, 300);
                }, 3000);
            }

            // Auto-open edit modal if edit data is available
            <?php if ($edit_data && $edit_table): ?>
                setTimeout(() => {
                    const editModal = document.getElementById('edit<?php echo ucfirst($edit_table); ?>Modal');
                    if (editModal) {
                        editModal.style.display = 'block';
                        
                        // Populate form fields with existing data
                        document.getElementById('edit_<?php echo $edit_table; ?>_id').value = '<?php echo $edit_data['id']; ?>';
                        document.getElementById('edit_<?php echo $edit_table; ?>_studentnumber').value = '<?php echo $edit_data['studentnumber']; ?>';
                        document.getElementById('edit_<?php echo $edit_table; ?>_studentname').value = '<?php echo $edit_data['studentname']; ?>';
                        document.getElementById('edit_<?php echo $edit_table; ?>_semester').value = '<?php echo $edit_data['semester']; ?>';
                        document.getElementById('edit_<?php echo $edit_table; ?>_grade').value = '<?php echo $edit_data['grade']; ?>';
                        document.getElementById('edit_<?php echo $edit_table; ?>_qar').value = '<?php echo $edit_data['QAR']; ?>';
                        document.getElementById('edit_<?php echo $edit_table; ?>_subject').value = '<?php echo $edit_data['subject']; ?>';
                        document.getElementById('edit_<?php echo $edit_table; ?>_date').value = '<?php echo $edit_data['date']; ?>';
                        
                        // Show the correct tab
                        showTab('<?php echo $edit_table; ?>');
                    }
                }, 100);
            <?php endif; ?>
        });
    </script>
</body>
</html>