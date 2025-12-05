<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: login.php");
    exit();
}

include 'config.php';

$student_number = '';
$grades = [];
$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['search'])) {
    $student_number = trim($_POST['studentnumber']);
    
    if (empty($student_number)) {
        $error = "Please enter your student number!";
    } else {
        // Search for grades in all three tables
        $search_number = $conn->real_escape_string($student_number);
        
        // Prepare queries for each grading period
        $prelim_query = "SELECT * FROM prelim WHERE studentnumber = ?";
        $midterm_query = "SELECT * FROM midterm WHERE studentnumber = ?";
        $final_query = "SELECT * FROM final WHERE studentnumber = ?";
        
        // Store all grades
        $grades = [
            'prelim' => [],
            'midterm' => [],
            'final' => []
        ];
        
        // Search prelim grades
        $stmt = $conn->prepare($prelim_query);
        $stmt->bind_param("s", $search_number);
        $stmt->execute();
        $prelim_result = $stmt->get_result();
        while($row = $prelim_result->fetch_assoc()) {
            $grades['prelim'][] = $row;
        }
        $stmt->close();
        
        // Search midterm grades
        $stmt = $conn->prepare($midterm_query);
        $stmt->bind_param("s", $search_number);
        $stmt->execute();
        $midterm_result = $stmt->get_result();
        while($row = $midterm_result->fetch_assoc()) {
            $grades['midterm'][] = $row;
        }
        $stmt->close();
        
        // Search final grades
        $stmt = $conn->prepare($final_query);
        $stmt->bind_param("s", $search_number);
        $stmt->execute();
        $final_result = $stmt->get_result();
        while($row = $final_result->fetch_assoc()) {
            $grades['final'][] = $row;
        }
        $stmt->close();
        
        // Check if any grades were found
        $total_records = count($grades['prelim']) + count($grades['midterm']) + count($grades['final']);
        if ($total_records == 0) {
            $error = "No grade records found for student number: $student_number";
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Grades - User Dashboard</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 15px;
        }

        .dashboard-container {
            width: 100%;
            max-width: 1200px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.15);
            overflow: hidden;
            animation: fadeIn 0.4s ease-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .header {
            background: linear-gradient(135deg, #10a850 0%, #0c7e3e 100%);
            color: white;
            padding: 20px 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        .welcome-section h1 {
            font-size: 1.5rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .welcome-section p {
            font-size: 0.9rem;
            opacity: 0.9;
        }

        .home-btn {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.3s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
            display: flex;
            align-items: center;
            gap: 8px;
            white-space: nowrap;
        }

        .home-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .home-btn:active {
            transform: translateY(0);
        }

        .search-container {
            padding: 25px;
            background: #f8fafc;
        }

        .search-box {
            max-width: 500px;
            margin: 0 auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 1px solid #e5e7eb;
        }

        .search-box h3 {
            color: #1a1a1a;
            margin-bottom: 20px;
            text-align: center;
            font-size: 1.3rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: #374151;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .input-wrapper {
            position: relative;
        }

        .input-wrapper input {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: all 0.3s ease;
            background: #f9fafb;
            font-family: inherit;
        }

        .input-wrapper input:focus {
            border-color: #10a850;
            background: white;
            box-shadow: 0 0 0 3px rgba(16, 168, 80, 0.1);
            outline: none;
        }

        .input-wrapper::before {
            content: '🎓';
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1rem;
            z-index: 1;
        }

        .search-btn {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #10a850 0%, #0c7e3e 100%);
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            margin-top: 5px;
            font-family: inherit;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }

        .search-btn:hover {
            background: linear-gradient(135deg, #0c7e3e 0%, #095f2f 100%);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(16, 168, 80, 0.3);
        }

        .search-btn:active {
            transform: translateY(0);
        }

        .results-container {
            padding: 25px;
            background: #ffffff;
        }

        .results-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid #f3f4f6;
            flex-wrap: wrap;
            gap: 15px;
        }

        .results-header h2 {
            color: #1a1a1a;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .student-number-display {
            background: #e8f4fc;
            color: #1e3a8a;
            padding: 8px 16px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.9rem;
            border: 1px solid #bfdbfe;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .grades-tabs {
            display: flex;
            gap: 10px;
            margin-bottom: 20px;
            padding: 10px;
            background: #f8fafc;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            flex-wrap: wrap;
        }

        .tab-btn {
            flex: 1;
            padding: 12px 18px;
            background: transparent;
            border: 2px solid transparent;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            color: #6b7280;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            min-width: 120px;
        }

        .tab-btn:hover {
            background: #e5e7eb;
            color: #374151;
        }

        .tab-btn.active {
            background: white;
            color: #10a850;
            border-color: #10a850;
            box-shadow: 0 3px 10px rgba(16, 168, 80, 0.1);
        }

        .tab-count {
            background: #e5e7eb;
            color: #374151;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .tab-btn.active .tab-count {
            background: #10a850;
            color: white;
        }

        .grades-section {
            display: none;
            margin-top: 15px;
            animation: slideUp 0.3s ease;
        }

        @keyframes slideUp {
            from { 
                opacity: 0; 
                transform: translateY(10px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }

        .grades-section.active {
            display: block;
        }

        .no-records {
            text-align: center;
            padding: 40px 20px;
            color: #9ca3af;
            font-style: italic;
            background: #f9fafb;
            border-radius: 10px;
            border: 2px dashed #d1d5db;
            margin-top: 15px;
            font-size: 1rem;
        }

        .grades-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-radius: 10px;
            overflow: hidden;
            border: 1px solid #e5e7eb;
        }

        .grades-table thead {
            background: #34495e;
        }

        .grades-table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            color: white;
            font-size: 0.9rem;
            white-space: nowrap;
        }

        .grades-table td {
            padding: 15px;
            border-bottom: 1px solid #f3f4f6;
            color: #374151;
            font-size: 0.9rem;
            word-break: break-word;
        }

        .grades-table tr:last-child td {
            border-bottom: none;
        }

        .grades-table tr:hover td {
            background: #f8fafc;
        }

        .grade-value {
            font-weight: 700;
            padding: 6px 12px;
            border-radius: 20px;
            min-width: 50px;
            text-align: center;
            display: inline-block;
            font-size: 0.9rem;
        }

        .grade-A { 
            background: #10b981;
            color: white;
        }
        .grade-B { 
            background: #fbbf24;
            color: white;
        }
        .grade-C { 
            background: #f59e0b;
            color: white;
        }
        .grade-D { 
            background: #ef4444;
            color: white;
        }

        .alert {
            padding: 15px;
            margin: 15px 25px;
            border-radius: 8px;
            text-align: center;
            font-weight: 500;
            font-size: 0.95rem;
            animation: slideDown 0.3s ease;
            border-left: 4px solid;
        }

        @keyframes slideDown {
            from { 
                opacity: 0; 
                transform: translateY(-10px); 
            }
            to { 
                opacity: 1; 
                transform: translateY(0); 
            }
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border-color: #991b1b;
        }

        .empty-state {
            text-align: center;
            padding: 50px 25px;
            color: #9ca3af;
            background: #f9fafb;
            border-radius: 12px;
            margin: 20px 0;
            border: 2px dashed #d1d5db;
        }

        .empty-state h3 {
            margin-bottom: 15px;
            color: #374151;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .empty-state p {
            max-width: 500px;
            margin: 0 auto 20px;
            line-height: 1.6;
            font-size: 1rem;
            color: #6b7280;
        }

        /* Tablet Responsive */
        @media (max-width: 992px) {
            .dashboard-container {
                max-width: 95%;
                margin: 10px;
            }
            
            .header {
                padding: 18px 20px;
            }
            
            .search-container {
                padding: 20px;
            }
            
            .search-box {
                padding: 20px;
            }
            
            .results-container {
                padding: 20px;
            }
            
            .results-header {
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            
            .grades-table th,
            .grades-table td {
                padding: 12px;
            }
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            body {
                padding: 10px;
                display: block;
                min-height: auto;
            }
            
            .dashboard-container {
                border-radius: 8px;
                margin: 0;
                max-width: 100%;
            }
            
            .header {
                flex-direction: column;
                text-align: center;
                gap: 12px;
                padding: 15px;
            }
            
            .welcome-section h1 {
                font-size: 1.3rem;
            }
            
            .home-btn {
                width: 100%;
                justify-content: center;
            }
            
            .search-container {
                padding: 15px;
            }
            
            .search-box {
                padding: 15px;
            }
            
            .search-box h3 {
                font-size: 1.1rem;
            }
            
            .results-container {
                padding: 15px;
            }
            
            .results-header h2 {
                font-size: 1.3rem;
            }
            
            .student-number-display {
                width: 100%;
                justify-content: center;
            }
            
            .grades-tabs {
                flex-direction: column;
            }
            
            .tab-btn {
                width: 100%;
                justify-content: space-between;
            }
            
            .grades-table {
                display: block;
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            
            .grades-table th,
            .grades-table td {
                padding: 10px 8px;
                font-size: 0.85rem;
            }
            
            .grade-value {
                padding: 4px 8px;
                font-size: 0.85rem;
                min-width: 45px;
            }
            
            .empty-state {
                padding: 30px 15px;
            }
            
            .empty-state h3 {
                font-size: 1.3rem;
            }
            
            .empty-state p {
                font-size: 0.9rem;
            }
            
            .alert {
                margin: 10px 15px;
                font-size: 0.9rem;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {
            .header {
                padding: 12px 15px;
            }
            
            .welcome-section h1 {
                font-size: 1.2rem;
            }
            
            .welcome-section p {
                font-size: 0.8rem;
            }
            
            .search-container {
                padding: 12px;
            }
            
            .search-box {
                padding: 15px 12px;
            }
            
            .search-box h3 {
                font-size: 1rem;
                flex-direction: column;
                gap: 5px;
            }
            
            .form-group label {
                font-size: 0.85rem;
            }
            
            .input-wrapper input {
                padding: 10px 12px 10px 35px;
                font-size: 0.9rem;
            }
            
            .search-btn {
                padding: 12px;
                font-size: 0.9rem;
            }
            
            .results-container {
                padding: 12px;
            }
            
            .results-header h2 {
                font-size: 1.2rem;
            }
            
            .student-number-display {
                font-size: 0.8rem;
                padding: 6px 12px;
            }
            
            .tab-btn {
                padding: 10px 12px;
                font-size: 0.9rem;
                min-width: auto;
            }
            
            .grades-table th,
            .grades-table td {
                padding: 8px 6px;
                font-size: 0.8rem;
            }
            
            .grade-value {
                padding: 3px 6px;
                font-size: 0.8rem;
                min-width: 40px;
            }
            
            .no-records {
                padding: 30px 15px;
                font-size: 0.9rem;
            }
            
            .empty-state {
                padding: 25px 15px;
            }
            
            .empty-state h3 {
                font-size: 1.2rem;
            }
            
            .empty-state p {
                font-size: 0.85rem;
            }
        }

        /* Landscape Mode */
        @media (max-height: 600px) and (orientation: landscape) {
            body {
                padding: 10px;
                display: flex;
                min-height: 100vh;
            }
            
            .dashboard-container {
                max-height: 90vh;
                overflow-y: auto;
            }
        }

        /* Scrollbar Styling */
        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: #f1f1f1;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb {
            background: #10a850;
            border-radius: 4px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: #0c7e3e;
        }

        /* Print Styles */
        @media print {
            body {
                background: white !important;
                padding: 0 !important;
            }
            
            .dashboard-container {
                box-shadow: none !important;
                border-radius: 0 !important;
                max-width: 100% !important;
            }
            
            .header, .search-container, .home-btn, .search-btn, .alert {
                display: none !important;
            }
            
            .grades-table {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }
            
            .grade-value {
                -webkit-print-color-adjust: exact;
                color-adjust: exact;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Header -->
        <div class="header">
            <div class="welcome-section">
                <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!</h1>
                <p>Student Grade Portal - View your academic performance</p>
            </div>
            <a href="index.php" class="home-btn">
                <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 6px;">
                    <path d="M8.707 1.5a1 1 0 0 0-1.414 0L.646 8.146a.5.5 0 0 0 .708.708L2 8.207V13.5A1.5 1.5 0 0 0 3.5 15h9a1.5 1.5 0 0 0 1.5-1.5V8.207l.646.647a.5.5 0 0 0 .708-.708L13 5.793V2.5a.5.5 0 0 0-.5-.5h-1a.5.5 0 0 0-.5.5v1.293L8.707 1.5ZM13 7.207V13.5a.5.5 0 0 1-.5.5h-9a.5.5 0 0 1-.5-.5V7.207l5-5 5 5Z"/>
                </svg>
                Back to Home
            </a>
        </div>

        <!-- Search Section -->
        <div class="search-container">
            <div class="search-box">
                <h3>🔍 Search Your Grades</h3>
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="studentnumber">Enter Your Student Number:</label>
                        <div class="input-wrapper">
                            <input type="text" 
                                   id="studentnumber" 
                                   name="studentnumber" 
                                   required 
                                   placeholder="e.g., 2023-00123 or S123456"
                                   value="<?php echo htmlspecialchars($student_number); ?>">
                        </div>
                    </div>
                    <button type="submit" name="search" class="search-btn">
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 6px;">
                            <path d="M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z"/>
                        </svg>
                        Search Grades
                    </button>
                </form>
            </div>
        </div>

        <!-- Error Messages -->
        <?php if (!empty($error)): ?>
            <div class="alert alert-error"><?php echo $error; ?></div>
        <?php endif; ?>

        <!-- Results Section -->
        <div class="results-container">
            <?php if (!empty($student_number)): ?>
                <div class="results-header">
                    <h2>Grade Records</h2>
                    <div class="student-number-display">
                        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" fill="currentColor" viewBox="0 0 16 16" style="margin-right: 5px;">
                            <path d="M8 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm2-3a2 2 0 1 1-4 0 2 2 0 0 1 4 0Zm4 8c0 1-1 1-1 1H3s-1 0-1-1 1-4 6-4 6 3 6 4Zm-1-.004c-.001-.246-.154-.986-.832-1.664C11.516 10.68 10.289 10 8 10c-2.29 0-3.516.68-4.168 1.332-.678.678-.83 1.418-.832 1.664h10Z"/>
                        </svg>
                        Student: <?php echo htmlspecialchars($student_number); ?>
                    </div>
                </div>

                <?php 
                $total_prelim = count($grades['prelim']);
                $total_midterm = count($grades['midterm']);
                $total_final = count($grades['final']);
                $overall_total = $total_prelim + $total_midterm + $total_final;
                ?>
                
                <?php if ($overall_total > 0): ?>
                    <!-- Tab Navigation -->
                    <div class="grades-tabs">
                        <button class="tab-btn active" onclick="showTab('prelim')">
                            Prelim
                            <span class="tab-count"><?php echo $total_prelim; ?></span>
                        </button>
                        <button class="tab-btn" onclick="showTab('midterm')">
                            Midterm
                            <span class="tab-count"><?php echo $total_midterm; ?></span>
                        </button>
                        <button class="tab-btn" onclick="showTab('final')">
                            Final
                            <span class="tab-count"><?php echo $total_final; ?></span>
                        </button>
                    </div>

                    <!-- Grades Sections -->
                    <!-- Prelim Grades -->
                    <div id="prelim" class="grades-section active">
                        <?php if ($total_prelim > 0): ?>
                            <table class="grades-table">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Grade</th>
                                        <th>QAR Score</th>
                                        <th>Semester</th>
                                        <th>Date Recorded</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($grades['prelim'] as $record): 
                                        $grade_class = '';
                                        if ($record['grade'] >= 90) $grade_class = 'grade-A';
                                        elseif ($record['grade'] >= 80) $grade_class = 'grade-B';
                                        elseif ($record['grade'] >= 70) $grade_class = 'grade-C';
                                        else $grade_class = 'grade-D';
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($record['subject']); ?></td>
                                            <td><span class="grade-value <?php echo $grade_class; ?>"><?php echo $record['grade']; ?></span></td>
                                            <td><?php echo $record['QAR']; ?></td>
                                            <td>Semester <?php echo $record['semester']; ?></td>
                                            <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="no-records">No prelim grades recorded yet.</div>
                        <?php endif; ?>
                    </div>

                    <!-- Midterm Grades -->
                    <div id="midterm" class="grades-section">
                        <?php if ($total_midterm > 0): ?>
                            <table class="grades-table">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Grade</th>
                                        <th>QAR Score</th>
                                        <th>Semester</th>
                                        <th>Date Recorded</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($grades['midterm'] as $record): 
                                        $grade_class = '';
                                        if ($record['grade'] >= 90) $grade_class = 'grade-A';
                                        elseif ($record['grade'] >= 80) $grade_class = 'grade-B';
                                        elseif ($record['grade'] >= 70) $grade_class = 'grade-C';
                                        else $grade_class = 'grade-D';
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($record['subject']); ?></td>
                                            <td><span class="grade-value <?php echo $grade_class; ?>"><?php echo $record['grade']; ?></span></td>
                                            <td><?php echo $record['QAR']; ?></td>
                                            <td>Semester <?php echo $record['semester']; ?></td>
                                            <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="no-records">No midterm grades recorded yet.</div>
                        <?php endif; ?>
                    </div>

                    <!-- Final Grades -->
                    <div id="final" class="grades-section">
                        <?php if ($total_final > 0): ?>
                            <table class="grades-table">
                                <thead>
                                    <tr>
                                        <th>Subject</th>
                                        <th>Grade</th>
                                        <th>QAR Score</th>
                                        <th>Semester</th>
                                        <th>Date Recorded</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach($grades['final'] as $record): 
                                        $grade_class = '';
                                        if ($record['grade'] >= 90) $grade_class = 'grade-A';
                                        elseif ($record['grade'] >= 80) $grade_class = 'grade-B';
                                        elseif ($record['grade'] >= 70) $grade_class = 'grade-C';
                                        else $grade_class = 'grade-D';
                                    ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($record['subject']); ?></td>
                                            <td><span class="grade-value <?php echo $grade_class; ?>"><?php echo $record['grade']; ?></span></td>
                                            <td><?php echo $record['QAR']; ?></td>
                                            <td>Semester <?php echo $record['semester']; ?></td>
                                            <td><?php echo date('M d, Y', strtotime($record['date'])); ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="no-records">No final grades recorded yet.</div>
                        <?php endif; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <div style="font-size: 50px; margin-bottom: 15px; opacity: 0.5;">📭</div>
                        <h3>No Records Found</h3>
                        <p>No grade records found for student number: <strong><?php echo htmlspecialchars($student_number); ?></strong></p>
                        <p>Please check your student number or contact your administrator if you believe this is an error.</p>
                    </div>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <div style="font-size: 50px; margin-bottom: 15px; opacity: 0.5;">📚</div>
                    <h3>Welcome to Your Grade Portal</h3>
                    <p>Enter your student number above to view your grades across all grading periods (Prelim, Midterm, and Final).</p>
                    <p>Your grades will be displayed here once you search.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <script>
        function showTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.grades-section').forEach(section => {
                section.classList.remove('active');
            });
            
            // Show selected tab content
            document.getElementById(tabName).classList.add('active');
            
            // Update active tab button
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });
            
            // Set active button
            const activeBtn = Array.from(document.querySelectorAll('.tab-btn'))
                .find(btn => btn.textContent.includes(tabName.charAt(0).toUpperCase() + tabName.slice(1)));
            if (activeBtn) {
                activeBtn.classList.add('active');
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('studentnumber');
            if (searchInput) {
                searchInput.focus();
            }
            
            document.querySelectorAll('.grade-value').forEach(grade => {
                const gradeValue = parseInt(grade.textContent);
                if (gradeValue >= 90) {
                    grade.classList.add('grade-A');
                } else if (gradeValue >= 80) {
                    grade.classList.add('grade-B');
                } else if (gradeValue >= 70) {
                    grade.classList.add('grade-C');
                } else {
                    grade.classList.add('grade-D');
                }
            });
            

            const isMobile = window.innerWidth <= 768;
            if (isMobile) {
                document.querySelectorAll('.tab-btn').forEach(btn => {
                    btn.addEventListener('touchstart', function() {
                        this.style.transform = 'scale(0.98)';
                    });
                    btn.addEventListener('touchend', function() {
                        this.style.transform = '';
                    });
                });
            }
        });

        window.addEventListener('resize', function() {
            const tables = document.querySelectorAll('.grades-table');
            tables.forEach(table => {
                if (window.innerWidth <= 768) {
                    table.style.display = 'block';
                    table.style.overflowX = 'auto';
                } else {
                    table.style.display = 'table';
                    table.style.overflowX = 'visible';
                }
            });
        });
    </script>
</body>
</html>