<?php
session_start();
require_once 'config/database.php';

// Redirect to login if not authenticated
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Get user information
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// Get today's meals
$today = date('Y-m-d');
$stmt = $pdo->prepare("SELECT * FROM meals WHERE user_id = ? AND meal_date = ? ORDER BY meal_time DESC");
$stmt->execute([$user_id, $today]);
$meals = $stmt->fetchAll();

// Calculate today's totals
$total_calories = 0;
$total_protein = 0;
$total_carbs = 0;
$total_fats = 0;

foreach ($meals as $meal) {
    $total_calories += $meal['calories'];
    $total_protein += $meal['protein'];
    $total_carbs += $meal['carbs'];
    $total_fats += $meal['fats'];
}

// Calculate recommended daily intake (simple formula)
$recommended_calories = 2000; // Base value, can be customized
if ($user['goal'] == 'weight_loss') {
    $recommended_calories = 1800;
} elseif ($user['goal'] == 'muscle_gain') {
    $recommended_calories = 2500;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Health Diet App - Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="dashboard">
            <div class="welcome-section">
                <h1>Welcome, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <p>Track your daily nutrition and achieve your health goals</p>
            </div>

            <div class="stats-grid">
                <div class="stat-card calories-card">
                    <div class="stat-icon">
                        <i class="fas fa-fire"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Calories</h3>
                        <p class="stat-value"><?php echo $total_calories; ?> / <?php echo $recommended_calories; ?></p>
                        <div class="progress-bar">
                            <div class="progress-fill" style="width: <?php echo min(($total_calories / $recommended_calories) * 100, 100); ?>%"></div>
                        </div>
                    </div>
                </div>

                <div class="stat-card protein-card">
                    <div class="stat-icon">
                        <i class="fas fa-drumstick-bite"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Protein</h3>
                        <p class="stat-value"><?php echo $total_protein; ?>g</p>
                        <small>Target: <?php echo round($recommended_calories * 0.3 / 4); ?>g</small>
                    </div>
                </div>

                <div class="stat-card carbs-card">
                    <div class="stat-icon">
                        <i class="fas fa-bread-slice"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Carbs</h3>
                        <p class="stat-value"><?php echo $total_carbs; ?>g</p>
                        <small>Target: <?php echo round($recommended_calories * 0.4 / 4); ?>g</small>
                    </div>
                </div>

                <div class="stat-card fats-card">
                    <div class="stat-icon">
                        <i class="fas fa-cheese"></i>
                    </div>
                    <div class="stat-content">
                        <h3>Fats</h3>
                        <p class="stat-value"><?php echo $total_fats; ?>g</p>
                        <small>Target: <?php echo round($recommended_calories * 0.3 / 9); ?>g</small>
                    </div>
                </div>
            </div>

            <!-- Nutrition Chart -->
            <div class="chart-section">
                <h2>Today's Nutrition Distribution</h2>
                <div class="chart-container">
                    <canvas id="nutritionChart" width="400" height="300" 
                            data-protein="<?php echo $total_protein; ?>"
                            data-carbs="<?php echo $total_carbs; ?>"
                            data-fats="<?php echo $total_fats; ?>">
                    </canvas>
                </div>
            </div>

            <div class="meals-section">
                <div class="section-header">
                    <h2>Today's Meals</h2>
                    <div class="section-actions">
                        <input type="text" id="meal-search" placeholder="Search meals..." class="search-input">
                        <button onclick="exportMealsCSV()" class="btn btn-secondary" title="Export to CSV">
                            <i class="fas fa-download"></i> Export
                        </button>
                        <a href="add_meal.php" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Add Meal
                        </a>
                    </div>
                </div>

                <?php if (count($meals) > 0): ?>
                    <div class="meals-list">
                        <?php foreach ($meals as $meal): ?>
                            <div class="meal-card" data-meal-id="<?php echo $meal['id']; ?>">
                                <div class="meal-info">
                                    <h3><i class="fas fa-utensils"></i> <?php echo htmlspecialchars($meal['meal_name']); ?></h3>
                                    <p class="meal-time"><i class="far fa-clock"></i> <?php echo date('h:i A', strtotime($meal['meal_time'])); ?></p>
                                </div>
                                <div class="meal-nutrition">
                                    <span class="nutrition-item" data-tooltip="Calories">
                                        <i class="fas fa-fire"></i> <?php echo $meal['calories']; ?> cal
                                    </span>
                                    <span class="nutrition-item" data-tooltip="Protein">
                                        <i class="fas fa-drumstick-bite"></i> <?php echo $meal['protein']; ?>g
                                    </span>
                                    <span class="nutrition-item" data-tooltip="Carbohydrates">
                                        <i class="fas fa-bread-slice"></i> <?php echo $meal['carbs']; ?>g
                                    </span>
                                    <span class="nutrition-item" data-tooltip="Fats">
                                        <i class="fas fa-cheese"></i> <?php echo $meal['fats']; ?>g
                                    </span>
                                </div>
                                <div class="meal-actions">
                                    <a href="edit_meal.php?id=<?php echo $meal['id']; ?>" class="btn-edit" title="Edit meal">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="delete_meal.php?id=<?php echo $meal['id']; ?>" class="btn-delete" 
                                       data-confirm="Are you sure you want to delete this meal?" title="Delete meal">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <div class="empty-state">
                        <p>No meals logged today. Start tracking your nutrition!</p>
                        <a href="add_meal.php" class="btn btn-primary">Add Your First Meal</a>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    
    <script src="assets/js/main.js"></script>
    <script src="assets/js/charts.js"></script>
</body>
</html>
