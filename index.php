<?php
include "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Add challenges and points
if (isset($_POST['complete'])) {
    $challenge = $_POST['challenge'];

    // Check if already completed
    $check = mysqli_query($conn, "SELECT * FROM challenges WHERE user_id='$user_id' AND challenge_name='$challenge'");
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO challenges (user_id, challenge_name, completed) VALUES ('$user_id','$challenge',1)");
        // Add 10 points to user
        mysqli_query($conn, "UPDATE users SET points = points + 10 WHERE id='$user_id'");
    }
}

// Get completed challenges
$completed_result = mysqli_query($conn, "SELECT * FROM challenges WHERE user_id='$user_id'");
$completed_count = mysqli_num_rows($completed_result);

// Get total challenges (hardcoded 3 for simplicity)
$total_challenges = 3;

// Get user points
$user_result = mysqli_query($conn, "SELECT points FROM users WHERE id='$user_id'");
$user_data = mysqli_fetch_assoc($user_result);
$user_points = $user_data['points'];

// Get leaderboard
$leaderboard = mysqli_query($conn, "SELECT username, points FROM users ORDER BY points DESC LIMIT 5");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Gym Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>Welcome <?php echo $_SESSION['username']; ?></h1>

    <!-- Points and Progress -->
    <h2>Your Progress</h2>
    <p>Points: <?php echo $user_points; ?></p>
    <div style="background:#ddd; border-radius:8px; overflow:hidden; height:25px; margin-bottom:20px;">
        <div style="width:<?php echo ($completed_count/$total_challenges)*100; ?>%; background:#2d89ef; height:100%;"></div>
    </div>
    <p><?php echo $completed_count; ?> / <?php echo $total_challenges; ?> challenges completed</p>

    <!-- Weekly Challenges -->
    <h2>Weekly Challenges</h2>
    <div class="challenge">
        <form method="POST">
            <input type="hidden" name="challenge" value="Workout 3 times this week">
            <button name="complete">Complete: Workout 3 times</button>
        </form>
    </div>
    <div class="challenge">
        <form method="POST">
            <input type="hidden" name="challenge" value="20 minutes cardio twice">
            <button name="complete">Complete: Cardio Challenge</button>
        </form>
    </div>
    <div class="challenge">
        <form method="POST">
            <input type="hidden" name="challenge" value="Attend gym 3 days in a row">
            <button name="complete">Complete: Gym 3 days</button>
        </form>
    </div>

    <!-- Completed Challenges -->
    <h2>Your Completed Challenges</h2>
    <ul class="completed-challenges">
    <?php
    while($row = mysqli_fetch_assoc($completed_result)) {
        echo "<li>".$row['challenge_name']."</li>";
    }
    ?>
    </ul>

    <!-- Leaderboard -->
    <h2>Leaderboard</h2>
    <div id="leaderboard">
        <ol>
        <?php
        while($row = mysqli_fetch_assoc($leaderboard)) {
            echo "<li>".$row['username']." - ".$row['points']." pts</li>";
        }
        ?>
        </ol>
    </div>

    <!-- Logout -->
    <a href="logout.php">Logout</a>
</div>
</body>
</html>
