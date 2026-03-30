//========3.1========
<?php
$host = "localhost";
$dbname = "your_database";
$username = "root";
$password = "";

try {
    $conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "Connected successfully";
} catch(PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>




//========3.2========
<?php
$sql = "INSERT INTO students (name, email, grade) VALUES (?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->execute(["John Doe", "john.doe@example.com", 88]);

echo "Inserted successfully";
?>


//========3.3========
<?php
$sql = "UPDATE students SET email = ? WHERE name = ?";
$stmt = $conn->prepare($sql);
$stmt->execute(["new.john.doe@example.com", "John Doe"]);

echo "Updated successfully";
?>

//========3.4========
<?php
$sql = "DELETE FROM students WHERE name = ?";
$stmt = $conn->prepare($sql);
$stmt->execute(["John Doe"]);

echo "Deleted successfully";
?>


