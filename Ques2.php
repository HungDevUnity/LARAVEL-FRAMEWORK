//=======2.1========
<?php
$fruits = array("apple", "banana", "orange", "grape");
foreach ($fruits as $fruit) {
    echo $fruit . "<br>";   
}
?>

//=======2.2========
<?php
$prices = [
    'apple' => 1.00,
    'banana' => 0.50,
    'cherry' => 2.00
];

echo "<ul>";
foreach ($prices as $item => $price) {
    $newPrice = $price * 2;
    echo "<li>$item: $$newPrice</li>";
}
echo "</ul>";
?>