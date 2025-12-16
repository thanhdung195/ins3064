<?php
session_start();
include("connection.php");

// Kiểm tra đăng nhập
if (!isset($_SESSION['username'])) {
    header('Location: login.php');
    exit();
}

// Lấy user_id từ username
$username = $_SESSION['username'];
$query = "SELECT user_id FROM users WHERE username = '$username'";
$result = mysqli_query($con, $query);
$user = mysqli_fetch_assoc($result);
$user_id = $user['user_id'];

// Xử lý khi người dùng nhấn nút Save Recipe
if (isset($_POST['submit'])) {
    // Lấy thông tin từ form
    $recipe_name = $_POST['recipe_name'];
    $instructions = $_POST['instructions'];
    $cook_time = $_POST['cook_time'];
    
    // Xử lý upload ảnh
    $recipe_image = '';
    if (isset($_FILES['recipe_image']) && $_FILES['recipe_image']['error'] == 0) {
        $target_dir = "uploads/";
        if (!is_dir($target_dir)) mkdir($target_dir);
        $recipe_image = $target_dir . $_FILES["recipe_image"]["name"];
        move_uploaded_file($_FILES["recipe_image"]["tmp_name"], $recipe_image);
    }

    // Lưu công thức vào database
    $sql = "INSERT INTO recipes (user_id, recipe_name, recipe_image, instructions, cook_time) 
            VALUES ('$user_id', '$recipe_name', '$recipe_image', '$instructions', '$cook_time')";
    mysqli_query($con, $sql);
    $recipe_id = mysqli_insert_id($con);

    // Lưu các nguyên liệu
    if (!empty($_POST['ingredient'])) {
        foreach($_POST['ingredient'] as $i => $ingredient) {
            $quantity = $_POST['quantity'][$i];
            if ($ingredient && $quantity) {
                $sql = "INSERT INTO ingredients (recipe_id, ingredient_name, quantity) 
                        VALUES ('$recipe_id', '$ingredient', '$quantity')";
                mysqli_query($con, $sql);
            }
        }
    }

    echo "<script>alert('Đã thêm công thức thành công!'); window.location.href='home.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Add New Recipe</title>
<style>
    body {
        font-family: "Segoe UI", Arial, sans-serif;
        background: linear-gradient(135deg, #f3f7fa, #e3f2fd);
        margin: 0;
        padding: 0;
    }

    .container {
        max-width: 700px;
        background: #fff;
        margin: 60px auto;
        padding: 40px 50px;
        border-radius: 15px;
        box-shadow: 0 8px 25px rgba(0,0,0,0.08);
        animation: fadeIn 0.45s ease;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(12px); }
        to { opacity: 1; transform: translateY(0); }
    }

    h2 {
        text-align: center;
        color: #1565c0;
        margin-bottom: 18px;
    }

    label {
        font-weight: 600;
        color: #333;
        display: block;
        margin-top: 14px;
        margin-bottom: 6px;
    }

    input[type="text"],
    input[type="number"],
    textarea,
    input[type="file"] {
        width: 100%;
        padding: 10px 12px;
        border: 1px solid #d7dce6;
        border-radius: 8px;
        font-size: 15px;
        transition: border-color .18s, box-shadow .18s;
        background: #fbfdff;
        box-sizing: border-box;
    }

    input:focus,
    textarea:focus {
        border-color: #7ab1ff;
        outline: none;
        box-shadow: 0 6px 18px rgba(29,112,255,0.06);
    }

    textarea { resize: vertical; min-height: 100px; }

    h3 {
        color: #1565c0;
        margin-top: 18px;
        border-bottom: 2px solid #e6f0ff;
        padding-bottom: 8px;
    }

    /* Ingredient area */
    #ingredient-list {
        margin-top: 12px;
        background: #fbfdff;
        padding: 12px;
        border-radius: 10px;
        border: 1px solid #e6eaf2;
    }

    .ingredient-item {
        display: flex;
        gap: 10px;
        margin-bottom: 10px;
        align-items: center;
    }

    /* main input stretches, quantity has fixed width */
    .ingredient-item input[type="text"] {
        padding: 9px 10px;
        border-radius: 8px;
        border: 1px solid #d7dce6;
        font-size: 14px;
        background: #fff;
    }

    .ingredient-item input[name="ingredient[]"] {
        flex: 1 1 auto;
        min-width: 120px;
    }

    .ingredient-item input[name="quantity[]"] {
        flex: 0 0 140px;
        max-width: 35%;
        text-align: left;
    }

    .ingredient-item .remove-btn {
        background: #ef5350;
        color: #fff;
        border: none;
        padding: 8px 10px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        box-shadow: 0 4px 10px rgba(239,83,80,0.12);
    }

    .ingredient-item .remove-btn:hover {
        background: #e53935;
    }

    /* hide remove on the first required item (optional) */
    #ingredient-list .ingredient-item:first-child .remove-btn {
        display: none;
    }

    button.add-ingredient {
        background-color: #43a047;
        color: white;
        border: none;
        padding: 10px 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.18s ease, transform 0.08s;
        margin-top: 10px;
    }

    button.add-ingredient:hover { background-color: #2e7d32; transform: translateY(-1px); }

    input[type="submit"] {
        width: 100%;
        background-color: #1565c0;
        color: white;
        border: none;
        padding: 12px;
        font-size: 16px;
        border-radius: 8px;
        cursor: pointer;
        transition: background-color 0.18s;
        margin-top: 18px;
    }

    input[type="submit"]:hover { background-color: #0d47a1; }

    .logout { text-align: right; margin: 15px 30px; }

    @media (max-width: 640px) {
        .container { padding: 20px; margin: 30px 12px; }
        .ingredient-item { flex-direction: column; align-items: stretch; }
        .ingredient-item input[name="quantity[]"] { flex: 0 0 auto; max-width: 100%; width: 100%; }
        .ingredient-item .remove-btn { align-self: flex-end; margin-top: 6px; }
        #ingredient-list { padding: 10px; }
    }
</style>
</head>
<body>
<h2>Add New Recipe</h2>
<form method="POST" enctype="multipart/form-data">
    <label>Recipe Name:</label>
    <input type="text" name="recipe_name" required>

    <label>Recipe Image:</label>
    <input type="file" name="recipe_image" accept="image/*">

    <label>Cooking Time (minutes):</label>
    <input type="number" name="cook_time" min="1" required>

    <label>Instructions:</label>
    <textarea name="instructions" rows="5" required></textarea>

    <h3>Ingredients</h3>
    <div id="ingredient-list">
        <div class="ingredient-item">
            <input type="text" name="ingredient[]" placeholder="Ingredient name" required>
            <input type="text" name="quantity[]" placeholder="Quantity" required>
        </div>
    </div>
    <button type="button" class="add-ingredient" onclick="addIngredient()">+ Add Ingredient</button>

    <br><br>
    <input type="submit" name="submit" value="Save Recipe">
</form>

<script>
function addIngredient() {
    const container = document.getElementById('ingredient-list');
    const div = document.createElement('div');
    div.classList.add('ingredient-item');
    div.innerHTML = `
        <input type="text" name="ingredient[]" placeholder="Ingredient name" required>
        <input type="text" name="quantity[]" placeholder="Quantity" required>
        <button type="button" class="remove-btn" onclick="removeIngredient(this)">Remove</button>
    `;
    container.appendChild(div);
}

function removeIngredient(button) {
    const ingredientItem = button.parentElement;
    ingredientItem.remove();
}
</script>
</body>
</html>