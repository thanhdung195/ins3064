<?php
include "connection.php";

// Get recipe ID from URL
$id = $_GET["id"];

// Get recipe details from database
$res = mysqli_query($con, "SELECT * FROM recipes WHERE recipe_id = $id");
$recipe = mysqli_fetch_array($res);

// Get ingredients list
$ing_res = mysqli_query($con, "SELECT * FROM ingredients WHERE recipe_id = $id");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Edit Recipe</title>
<style>
    body {
        font-family: "Poppins", sans-serif;
        background: linear-gradient(135deg, #F9F9FB, #E6EBFF);
        margin: 0;
        padding: 0;
    }

    .container {
        width: 80%;
        max-width: 800px;
        background: white;
        margin: 40px auto;
        padding: 30px;
        border-radius: 12px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
    }

    h2 {
        text-align: center;
        color: #333;
        margin-bottom: 20px;
    }

    label {
        font-weight: 600;
        color: #333;
        display: block;
        margin-bottom: 6px;
    }

    input[type="text"],
    input[type="number"],
    input[type="file"],
    textarea {
        width: 100%;
        padding: 10px;
        margin-bottom: 15px;
        border-radius: 8px;
        border: 1px solid #ccc;
        font-size: 15px;
    }

    textarea {
        resize: vertical;
    }

    img {
        border-radius: 10px;
        margin-bottom: 10px;
    }

    h3 {
        margin-top: 25px;
        color: #444;
    }

    .ingredient-group {
        background: #f8f9ff;
        padding: 10px 15px;
        border-radius: 8px;
        margin-bottom: 10px;
    }

    input[type="submit"],
    a.button {
        background: #5563DE;
        color: white;
        border: none;
        padding: 10px 20px;
        border-radius: 8px;
        cursor: pointer;
        font-weight: 600;
        text-decoration: none;
        transition: 0.3s;
    }

    input[type="submit"]:hover,
    a.button:hover {
        background: #3848c5;
    }

    .button.cancel {
        background: #aaa;
    }

    .button.cancel:hover {
        background: #888;
    }

    .actions {
        text-align: center;
        margin-top: 20px;
    }

</style>
</head>
<body>

<div class="container">
    <h2>Edit Recipe</h2>
    
    <form method="post" enctype="multipart/form-data">
        <label>Recipe Name:</label>
        <input type="text" name="recipe_name" 
               value="<?php echo htmlspecialchars($recipe['recipe_name']); ?>" required>

        <label>Current Image:</label>
        <?php if (!empty($recipe['recipe_image'])): ?>
            <img src="<?php echo htmlspecialchars($recipe['recipe_image']); ?>" width="150" alt="Recipe Image">
        <?php else: ?>
            <p>No image available</p>
        <?php endif; ?>
        
        <label>Change Image:</label>
        <input type="file" name="recipe_image" accept="image/*">

        <label>Cooking Time (minutes):</label>
        <input type="number" name="cook_time" 
               value="<?php echo htmlspecialchars($recipe['cook_time']); ?>" min="1" required>

        <label>Instructions:</label>
        <textarea name="instructions" rows="5" required><?php echo htmlspecialchars($recipe['instructions']); ?></textarea>

        <h3>Ingredients</h3>
        <?php while($ing = mysqli_fetch_array($ing_res)): ?>
            <div class="ingredient-group">
                <label>Ingredient Name:</label>
                <input type="text" name="ingredient_name[]" 
                       value="<?php echo htmlspecialchars($ing['ingredient_name']); ?>" required>
                
                <label>Quantity:</label>
                <input type="text" name="ingredient_quantity[]" 
                       value="<?php echo htmlspecialchars($ing['quantity']); ?>" required>
                
                <input type="hidden" name="ingredient_id[]" 
                       value="<?php echo $ing['ingredient_id']; ?>">
            </div>
        <?php endwhile; ?>

        <div class="actions">
            <input type="submit" name="update" value="💾 Save Changes">
            <a href="home.php" class="button cancel">Cancel</a>
        </div>
    </form>
</div>

</body>
</html>

<?php
// Handle form submission
if(isset($_POST["update"])) {
    // Handle image upload
    if(!empty($_FILES["recipe_image"]["name"])) {
        $image_path = "uploads/" . basename($_FILES["recipe_image"]["name"]);
        move_uploaded_file($_FILES["recipe_image"]["tmp_name"], $image_path);
    } else {
        $image_path = $recipe['recipe_image'];
    }

    // Update recipe
    mysqli_query($con, "UPDATE recipes SET 
        recipe_name = '{$_POST['recipe_name']}',
        recipe_image = '$image_path',
        instructions = '{$_POST['instructions']}',
        cook_time = '{$_POST['cook_time']}'
        WHERE recipe_id = $id");

    // Update ingredients
    foreach($_POST['ingredient_id'] as $i => $ing_id) {
        mysqli_query($con, "UPDATE ingredients SET 
            ingredient_name = '{$_POST['ingredient_name'][$i]}',
            quantity = '{$_POST['ingredient_quantity'][$i]}'
            WHERE ingredient_id = $ing_id");
    }

    echo "<script>alert('Recipe updated successfully!'); window.location.href='home.php';</script>";
    header("Location: home.php");
    exit();
}
?>
