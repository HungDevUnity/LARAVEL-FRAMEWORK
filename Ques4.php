//========4.1 + 4.2========
<?php
$name = "";
$email = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];

    if (empty($name) || empty($email)) {
        $error = "Please fill in all fields!";
    } else {
        echo "Thank you $name for your submission!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form</title>
</head>
<body>

<form method="POST">
    Name: <input type="text" name="name"><br><br>
    Email: <input type="email" name="email"><br><br>
    <button type="submit">Submit</button>
</form>

<p style="color:red;">
    <?php echo $error; ?>
</p>

</body>
</html>

