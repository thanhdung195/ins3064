Code sửa lại như sau:

<?php
include "connection.php";
$id = $_GET["id"];

$cpu = "";
$ram = "";
$vga = "";
$main = "";

// Lấy dữ liệu từ DB để hiển thị lên form
$res = mysqli_query($link,"SELECT * FROM table1 WHERE id=$id");
while ($row = mysqli_fetch_array($res)) {
    $cpu = $row["cpu"];
    $ram = $row["ram"];
    $vga = $row["vga"];
    $main = $row["main"];
}
?>

<html lang="en">
<head>
    <title>Edit Laptop</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=0">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>
<div class="container">
    <div class="col-lg-4">
        <h2>Edit Laptop Data</h2>
        <form action="" name="form1" method="post">
            <div class="form-group">
                <label for="cpu">CPU:</label>
                <input type="text" class="form-control" id="cpu" name="cpu" value="<?php echo $cpu; ?>">
            </div>
            <div class="form-group">
                <label for="ram">RAM:</label>
                <input type="text" class="form-control" id="ram" name="ram" value="<?php echo $ram; ?>">
            </div>
            <div class="form-group">
                <label for="vga">VGA:</label>
                <input type="text" class="form-control" id="vga" name="vga" value="<?php echo $vga; ?>">
            </div>
            <div class="form-group">
                <label for="main">Mainboard:</label>
                <input type="text" class="form-control" id="main" name="main" value="<?php echo $main; ?>">
            </div>
            <button type="submit" name="update" class="btn btn-primary">Update</button>
        </form>
    </div>
</div>
</body>

<?php
if (isset($_POST["update"])) {
    mysqli_query($link, "UPDATE table1 
                         SET cpu='$_POST[cpu]', ram='$_POST[ram]', vga='$_POST[vga]', main='$_POST[main]' 
                         WHERE id=$id");

    ?>
    <script type="text/javascript">
        window.location="index.php";
    </script>
    <?php
}
?>
</html>