<?php
// viewrecipe.php
session_start();
include 'connection.php';

// nếu user_id chưa có nhưng có username -> lấy user_id từ DB
if (empty($_SESSION['user_id']) && !empty($_SESSION['username'])) {
    $stmtU = mysqli_prepare($con, "SELECT user_id FROM users WHERE username = ? LIMIT 1");
    mysqli_stmt_bind_param($stmtU, "s", $_SESSION['username']);
    mysqli_stmt_execute($stmtU);
    mysqli_stmt_bind_result($stmtU, $uid);
    if (mysqli_stmt_fetch($stmtU)) {
        $_SESSION['user_id'] = (int)$uid;
    }
    mysqli_stmt_close($stmtU);
}

// Validate input
if (!isset($_GET['id'])) {
    echo "No recipe selected.";
    exit;
}
$recipe_id = (int) $_GET['id'];

// Require login (adjust if you allow public viewing)
if (empty($_SESSION['user_id'])) {
    echo "Please log in to view this recipe.";
    exit;
}
$user_id = (int) $_SESSION['user_id'];

/* Use prepared statement (mysqli procedural) and $link from connection.php */
$sql = "SELECT recipe_id, user_id, recipe_name, recipe_image, instructions, cook_time, created_at
        FROM recipes
        WHERE recipe_id = ? AND user_id = ?";

$stmt = mysqli_prepare($con, $sql);
if (!$stmt) {
    echo "Database error: " . htmlspecialchars(mysqli_error($con));
    exit;
}
mysqli_stmt_bind_param($stmt, "ii", $recipe_id, $user_id);
mysqli_stmt_execute($stmt);

/* mysqli_stmt_get_result requires mysqlnd; fallback to bind_result if not available */
$result = mysqli_stmt_get_result($stmt);
if ($result) {
    $recipe = mysqli_fetch_assoc($result);
} else {
    mysqli_stmt_bind_result($stmt, $r_id, $r_user, $r_name, $r_image, $r_instructions, $r_cook, $r_created);
    if (mysqli_stmt_fetch($stmt)) {
        $recipe = [
            'recipe_id' => $r_id,
            'user_id' => $r_user,
            'recipe_name' => $r_name,
            'recipe_image' => $r_image,
            'instructions' => $r_instructions,
            'cook_time' => $r_cook,
            'created_at' => $r_created
        ];
    } else {
        $recipe = null;
    }
}
mysqli_stmt_close($stmt);

if (empty($recipe)) {
    echo "Recipe not found or you don't have access to it.";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Recipe - <?php echo htmlspecialchars($recipe['recipe_name']); ?></title>
    <style>
        body { font-family: Arial, sans-serif; background: #f0f4ff; margin: 0; padding: 0; }
        .container { max-width: 700px; margin: 50px auto; background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); overflow: hidden; padding: 20px; }
        .recipe-image { width: 100%; height: 350px; object-fit: cover; border-radius: 10px; background:#eee; display:block; }
        .recipe-details { padding: 20px; }
        .recipe-details h2 { margin-top: 0; color: #333; }
        .recipe-meta { color: #666; font-size: 14px; margin-bottom: 10px; }
        .back-link { display: inline-block; margin-top: 20px; text-decoration: none; color: #007BFF; font-weight: bold; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>
<div class="container">
    <?php
    $img = !empty($recipe['recipe_image']) ? $recipe['recipe_image'] : 'placeholder.jpg';
    ?>
    <img src="<?php echo htmlspecialchars($img); ?>" alt="Recipe Image" class="recipe-image">

    <div class="recipe-details">
        <h2><?php echo htmlspecialchars($recipe['recipe_name']); ?></h2>
        <p class="recipe-meta">
            ⏱️ Cooking Time: <?php echo htmlspecialchars($recipe['cook_time']); ?> minutes<br>
            📅 Created at: <?php echo htmlspecialchars($recipe['created_at']); ?>
        </p>
        <h3>Instructions</h3>
        <p><?php echo nl2br(htmlspecialchars($recipe['instructions'])); ?></p>
        <a href="home.php" class="back-link">← Back to Your Recipes</a>
    </div>
</div>
</body>
</html>
