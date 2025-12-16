<?php
session_start();
include "connection.php";

// Require login
if (!isset($_SESSION['username']) && !isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// determine user_id (prefer session value)
if (!empty($_SESSION['user_id'])) {
    $user_id = (int) $_SESSION['user_id'];
} else {
    $username = $_SESSION['username'];
    $stmtU = mysqli_prepare($con, "SELECT user_id FROM users WHERE username = ?");
    mysqli_stmt_bind_param($stmtU, "s", $username);
    mysqli_stmt_execute($stmtU);
    mysqli_stmt_bind_result($stmtU, $user_id);
    mysqli_stmt_fetch($stmtU);
    mysqli_stmt_close($stmtU);
    if (empty($user_id)) {
        header('Location: login.php');
        exit;
    }
}

// Get all recipes for this user (prepared)
$stmt = mysqli_prepare($con, "SELECT recipe_id, recipe_name, recipe_image, cook_time, instructions FROM recipes WHERE user_id = ? ORDER BY recipe_id DESC");
mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Recipe Book</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #F9F9FB, #E6EBFF);
        margin: 0;
        padding: 0;
    }

    header {
        background: #5563DE;
        color: white;
        padding: 15px 30px;
        text-align: center;
    }

    header h1 {
        margin: 0;
    }

    .top-links {
        margin-top: 10px;
        text-align: center;
    }

    .top-links a {
        text-decoration: none;
        background: #6C73FF;
        color: white;
        padding: 10px 18px;
        border-radius: 8px;
        margin: 0 5px;
        display: inline-block;
        transition: 0.3s;
    }

    .top-links a:hover {
        background: #4347CA;
    }

    h2 {
        text-align: center;
        margin-top: 30px;
        color: #333;
    }

    table {
        width: 90%;
        margin: 20px auto;
        border-collapse: collapse;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        background: white;
        border-radius: 10px;
        overflow: hidden;
    }

    th, td {
        border-bottom: 1px solid #ddd;
        padding: 15px;
        text-align: center;
        color: #333;
    }

    th {
        background: #5563DE;
        color: white;
        font-weight: 600;
    }

    tr:hover {
        background: #f4f6ff;
    }

    img {
        border-radius: 8px;
        object-fit: cover;
    }

    ul {
        list-style: none;
        padding: 0;
        margin: 0;
    }

    ul li {
        text-align: left;
        font-size: 14px;
        color: #555;
    }

    .actions a {
        color: #5563DE;
        text-decoration: none;
        font-weight: 600;
    }

    .actions a:hover {
        text-decoration: underline;
    }

    /* Responsive */
    @media (max-width: 768px) {
        table, thead, tbody, th, td, tr {
            display: block;
        }

        th {
            display: none;
        }

        tr {
            margin-bottom: 15px;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
        }

        td {
            text-align: left;
            padding: 10px 15px;
            border-bottom: none;
        }

        td img {
            width: 100%;
            height: auto;
        }
    }
</style>
</head>
<body>

<header>
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['username'] ?? 'User'); ?>!</h1>
</header>

<div class="top-links">
    <a href="newrecipe.php">➕ Add New Recipe</a>
    <a href="logout.php">🚪 Logout</a>
</div>

<h2>Your Recipes</h2>

<table>
    <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Cooking Time</th>
        <th>Ingredients</th>
        <th>Instructions</th>
        <th>Actions</th>
    </tr>

    <?php
    if ($result && mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $rid = (int)$row['recipe_id'];
            $img = !empty($row['recipe_image']) ? htmlspecialchars($row['recipe_image']) : 'noimage.png';
            $rname = htmlspecialchars($row['recipe_name']);
            echo "<tr>";
            // image + link to viewrecipe.php
            echo "<td><a href='viewrecipe.php?id={$rid}'><img src='{$img}' width='100' height='80' alt='{$rname}'></a></td>";
            // name with link
            echo "<td><a href='viewrecipe.php?id={$rid}'>".$rname."</a></td>";
            echo "<td>" . htmlspecialchars($row['cook_time']) . " min</td>";

            // Ingredients (prepared)
            echo "<td>";
            $stmtIng = mysqli_prepare($con, "SELECT ingredient_name, quantity FROM ingredients WHERE recipe_id = ?");
            mysqli_stmt_bind_param($stmtIng, "i", $rid);
            mysqli_stmt_execute($stmtIng);
            $resIng = mysqli_stmt_get_result($stmtIng);
            if ($resIng && mysqli_num_rows($resIng) > 0) {
                echo "<ul>";
                while ($ing = mysqli_fetch_assoc($resIng)) {
                    echo "<li>" . htmlspecialchars($ing['ingredient_name']) . " - " . htmlspecialchars($ing['quantity']) . "</li>";
                }
                echo "</ul>";
            } else {
                echo "No ingredients";
            }
            mysqli_stmt_close($stmtIng);
            echo "</td>";

            echo "<td style='text-align:left;'>" . nl2br(htmlspecialchars($row['instructions'])) . "</td>";

            echo "<td class='actions'>
                    <a href='editrecipe.php?id={$rid}'>Edit</a> |
                    <a href='deleterecipe.php?id={$rid}' onclick='return confirm(\"Delete this recipe?\");'>Delete</a>
                  </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='6' style='text-align:center;'>You have no recipes yet.</td></tr>";
    }
    mysqli_stmt_close($stmt);
    ?>
</table>

</body>
</html>
