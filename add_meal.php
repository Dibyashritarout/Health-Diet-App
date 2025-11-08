<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $meal_name = $_POST['meal_name'] ?? '';
    $calories = $_POST['calories'] ?? 0;
    $protein = $_POST['protein'] ?? 0;
    $carbs = $_POST['carbs'] ?? 0;
    $fats = $_POST['fats'] ?? 0;
    $meal_date = $_POST['meal_date'] ?? date('Y-m-d');
    $meal_time = $_POST['meal_time'] ?? date('H:i:s');

    if (empty($meal_name)) {
        $error = 'Please enter a meal name';
    } else {
        $stmt = $pdo->prepare("INSERT INTO meals (user_id, meal_name, calories, protein, carbs, fats, meal_date, meal_time) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$_SESSION['user_id'], $meal_name, $calories, $protein, $carbs, $fats, $meal_date, $meal_time])) {
            header('Location: index.php');
            exit();
        } else {
            $error = 'Failed to add meal. Please try again.';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Meal - Health Diet App</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="form-container">
            <h1><i class="fas fa-utensils"></i> Add New Meal</h1>

            <div id="quick-add-meals"></div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" class="meal-form">
                <div class="form-group">
                    <label for="meal_name">Meal Name *</label>
                    <input type="text" id="meal_name" name="meal_name" required placeholder="e.g., Grilled Chicken Salad">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="meal_date">Date</label>
                        <input type="date" id="meal_date" name="meal_date" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="meal_time">Time</label>
                        <input type="time" id="meal_time" name="meal_time" value="<?php echo date('H:i'); ?>" required>
                    </div>
                </div>

                <div class="form-group">
                    <label for="calories">Calories</label>
                    <input type="number" id="calories" name="calories" step="0.1" min="0" placeholder="e.g., 450">
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="protein">Protein (g)</label>
                        <input type="number" id="protein" name="protein" step="0.1" min="0" placeholder="e.g., 35">
                    </div>

                    <div class="form-group">
                        <label for="carbs">Carbs (g)</label>
                        <input type="number" id="carbs" name="carbs" step="0.1" min="0" placeholder="e.g., 25">
                    </div>

                    <div class="form-group">
                        <label for="fats">Fats (g)</label>
                        <input type="number" id="fats" name="fats" step="0.1" min="0" placeholder="e.g., 15">
                    </div>
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Add Meal</button>
                    <a href="index.php" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    
    <script src="assets/js/main.js"></script>
</body>
</html>
