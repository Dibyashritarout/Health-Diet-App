<?php
session_start();
require_once 'config/database.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

$user_id = $_SESSION['user_id'];
$error = '';
$success = '';

// Get user information
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $_POST['name'] ?? '';
    $age = $_POST['age'] ?? null;
    $weight = $_POST['weight'] ?? null;
    $height = $_POST['height'] ?? null;
    $goal = $_POST['goal'] ?? 'maintenance';

    if (empty($name)) {
        $error = 'Name is required';
    } else {
        $stmt = $pdo->prepare("UPDATE users SET name = ?, age = ?, weight = ?, height = ?, goal = ? WHERE id = ?");
        
        if ($stmt->execute([$name, $age, $weight, $height, $goal, $user_id])) {
            $success = 'Profile updated successfully!';
            // Refresh user data
            $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $user = $stmt->fetch();
        } else {
            $error = 'Failed to update profile';
        }
    }
}

// Calculate BMI if height and weight are available
$bmi = null;
if ($user['height'] && $user['weight']) {
    $height_m = $user['height'] / 100;
    $bmi = round($user['weight'] / ($height_m * $height_m), 1);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile - Health Diet App</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="profile-container">
            <h1><i class="fas fa-user-circle"></i> Your Profile</h1>

            <div id="bmi-display" class="bmi-display"></div>

            <?php if ($error): ?>
                <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <div class="profile-grid">
                <div class="profile-form">
                    <h2>Update Information</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($user['name']); ?>" required>
                        </div>

                        <div class="form-group">
                            <label for="email">Email</label>
                            <input type="email" id="email" value="<?php echo htmlspecialchars($user['email']); ?>" disabled>
                            <small>Email cannot be changed</small>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="age">Age</label>
                                <input type="number" id="age" name="age" value="<?php echo htmlspecialchars($user['age'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="weight">Weight (kg)</label>
                                <input type="number" step="0.1" id="weight" name="weight" value="<?php echo htmlspecialchars($user['weight'] ?? ''); ?>">
                            </div>

                            <div class="form-group">
                                <label for="height">Height (cm)</label>
                                <input type="number" step="0.1" id="height" name="height" value="<?php echo htmlspecialchars($user['height'] ?? ''); ?>">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="goal">Fitness Goal</label>
                            <select id="goal" name="goal">
                                <option value="weight_loss" <?php echo $user['goal'] == 'weight_loss' ? 'selected' : ''; ?>>Weight Loss</option>
                                <option value="maintenance" <?php echo $user['goal'] == 'maintenance' ? 'selected' : ''; ?>>Maintenance</option>
                                <option value="muscle_gain" <?php echo $user['goal'] == 'muscle_gain' ? 'selected' : ''; ?>>Muscle Gain</option>
                            </select>
                        </div>

                        <button type="submit" class="btn btn-primary">Update Profile</button>
                    </form>
                </div>

                <div class="profile-stats">
                    <h2>Your Stats</h2>
                    <div class="stat-cards">
                        <?php if ($bmi): ?>
                            <div class="stat-card">
                                <h3>BMI</h3>
                                <p class="stat-value"><?php echo $bmi; ?></p>
                                <small>
                                    <?php
                                    if ($bmi < 18.5) echo 'Underweight';
                                    elseif ($bmi < 25) echo 'Normal weight';
                                    elseif ($bmi < 30) echo 'Overweight';
                                    else echo 'Obese';
                                    ?>
                                </small>
                            </div>
                        <?php endif; ?>

                        <div class="stat-card">
                            <h3>Goal</h3>
                            <p class="stat-value">
                                <?php
                                echo ucwords(str_replace('_', ' ', $user['goal']));
                                ?>
                            </p>
                        </div>

                        <div class="stat-card">
                            <h3>Member Since</h3>
                            <p class="stat-value"><?php echo date('M Y', strtotime($user['created_at'])); ?></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include 'includes/footer.php'; ?>
    
    <script src="assets/js/main.js"></script>
</body>
</html>
