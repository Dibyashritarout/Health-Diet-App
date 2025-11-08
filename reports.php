<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// Get weekly data for the last 7 days
$weekly_data = [];
for ($i = 6; $i >= 0; $i--) {
    $date = date('Y-m-d', strtotime("-$i days"));
    $stmt = $pdo->prepare("SELECT 
        SUM(calories) as total_calories,
        SUM(protein) as total_protein,
        SUM(carbs) as total_carbs,
        SUM(fats) as total_fats
        FROM meals 
        WHERE user_id = ? AND meal_date = ?");
    $stmt->execute([$user_id, $date]);
    $data = $stmt->fetch();
    
    $weekly_data[] = [
        'day' => date('D', strtotime($date)),
        'date' => $date,
        'calories' => $data['total_calories'] ?? 0,
        'protein' => $data['total_protein'] ?? 0,
        'carbs' => $data['total_carbs'] ?? 0,
        'fats' => $data['total_fats'] ?? 0
    ];
}

// Get monthly summary
$current_month = date('Y-m');
$stmt = $pdo->prepare("SELECT 
    COUNT(DISTINCT meal_date) as days_logged,
    SUM(calories) as total_calories,
    AVG(calories) as avg_calories,
    SUM(protein) as total_protein,
    SUM(carbs) as total_carbs,
    SUM(fats) as total_fats
    FROM meals 
    WHERE user_id = ? AND DATE_FORMAT(meal_date, '%Y-%m') = ?");
$stmt->execute([$user_id, $current_month]);
$monthly_stats = $stmt->fetch();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Health Diet App</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="reports-container">
            <h1><i class="fas fa-chart-line"></i> Nutrition Reports</h1>
            
            <!-- Monthly Summary -->
            <div class="report-section">
                <h2>This Month's Summary</h2>
                <div class="stats-grid">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Days Logged</h3>
                            <p class="stat-value"><?php echo $monthly_stats['days_logged'] ?? 0; ?></p>
                            <small>This month</small>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-fire"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Avg Calories/Day</h3>
                            <p class="stat-value"><?php echo round($monthly_stats['avg_calories'] ?? 0); ?></p>
                            <small>Average intake</small>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-drumstick-bite"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Total Protein</h3>
                            <p class="stat-value"><?php echo round($monthly_stats['total_protein'] ?? 0); ?>g</p>
                            <small>This month</small>
                        </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-chart-pie"></i>
                        </div>
                        <div class="stat-content">
                            <h3>Total Carbs</h3>
                            <p class="stat-value"><?php echo round($monthly_stats['total_carbs'] ?? 0); ?>g</p>
                            <small>This month</small>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Weekly Chart -->
            <div class="report-section">
                <h2>Last 7 Days - Calorie Intake</h2>
                <div class="chart-container">
                    <canvas id="weeklyChart" width="800" height="400" 
                            data-weekly='<?php echo json_encode($weekly_data); ?>'>
                    </canvas>
                </div>
            </div>

            <!-- Weekly Table -->
            <div class="report-section">
                <h2>Weekly Breakdown</h2>
                <div class="table-responsive">
                    <table class="report-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Day</th>
                                <th>Calories</th>
                                <th>Protein (g)</th>
                                <th>Carbs (g)</th>
                                <th>Fats (g)</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($weekly_data as $day): ?>
                                <tr>
                                    <td><?php echo date('M d, Y', strtotime($day['date'])); ?></td>
                                    <td><strong><?php echo $day['day']; ?></strong></td>
                                    <td><?php echo round($day['calories']); ?></td>
                                    <td><?php echo round($day['protein']); ?></td>
                                    <td><?php echo round($day['carbs']); ?></td>
                                    <td><?php echo round($day['fats']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Export Options -->
            <div class="report-actions">
                <button onclick="window.print()" class="btn btn-primary">
                    <i class="fas fa-print"></i> Print Report
                </button>
                <button onclick="exportWeeklyData()" class="btn btn-secondary">
                    <i class="fas fa-download"></i> Export to CSV
                </button>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    
    <script>
        const weeklyData = <?php echo json_encode($weekly_data); ?>;
        
        function exportWeeklyData() {
            let csv = 'Date,Day,Calories,Protein (g),Carbs (g),Fats (g)\n';
            weeklyData.forEach(day => {
                csv += `${day.date},${day.day},${day.calories},${day.protein},${day.carbs},${day.fats}\n`;
            });
            
            const blob = new Blob([csv], { type: 'text/csv' });
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.href = url;
            a.download = `weekly_report_${new Date().toISOString().split('T')[0]}.csv`;
            a.click();
        }
    </script>
    <script src="assets/js/main.js"></script>
    <script src="assets/js/charts.js"></script>
</body>
</html>
