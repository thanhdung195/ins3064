<?php
include "connection.php";
?>

<html lang="en">
<head>
    <title>Laptop Shop</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
<div class="container">
    <div class="col-lg-4">
        <h2>Laptop data form</h2>
        <form action="" name="form1" method="post">
            <div class="form-group">
                <label for="cpu">CPU:</label>
                <input type="text" class="form-control" id="cpu" name="cpu" placeholder="Enter CPU">
            </div>
            <div class="form-group">
                <label for="ram">RAM:</label>
                <input type="text" class="form-control" id="ram" name="ram" placeholder="Enter RAM">
            </div>
            <div class="form-group">
                <label for="vga">VGA:</label>
                <input type="text" class="form-control" id="vga" name="vga" placeholder="Enter VGA">
            </div>
            <div class="form-group">
                <label for="main">Mainboard:</label>
                <input type="text" class="form-control" id="main" name="main" placeholder="Enter Mainboard">
            </div>
            <button type="submit" name="insert" class="btn btn-primary">Insert</button>
        </form>
    </div>
</div>

<div class="col-lg-12">
    <h3>Available Laptops</h3>
    <table class="table table-bordered">
        <thead>
        <tr>
            <th>ID</th>
            <th>CPU</th>
            <th>RAM</th>
            <th>VGA</th>
            <th>Mainboard</th>
            <th>Edit</th>
            <th>Delete</th>
        </tr>
        </thead>
        <tbody>
        <?php
        $res=mysqli_query($link,"SELECT * FROM table1");
        while($row=mysqli_fetch_array($res)) {
            echo "<tr>";
            echo "<td>".$row["id"]."</td>";
            echo "<td>".$row["cpu"]."</td>";
            echo "<td>".$row["ram"]."</td>";
            echo "<td>".$row["vga"]."</td>";
            echo "<td>".$row["main"]."</td>";
            echo "<td><a href='edit.php?id=".$row["id"]."'><button type='button' class='btn btn-success'>Edit</button></a></td>";
            echo "<td><a href='delete.php?id=".$row["id"]."'><button type='button' class='btn btn-danger'>Delete</button></a></td>";
            echo "</tr>";
        }
        ?>
        </tbody>
    </table>
</div>
</body>

<?php
// Insert record
if(isset($_POST["insert"])) {
    mysqli_query($link,"INSERT INTO table1 (cpu, ram, vga, main) 
                        VALUES ('$_POST[cpu]', '$_POST[ram]', '$_POST[vga]', '$_POST[main]')");
    ?>
    <script type="text/javascript">
        window.location.href=window.location.href;
    </script>
    <?php
}
?>
</html>