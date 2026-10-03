<?php
// Create connection
$conn = new mysqli('localhost', 'root', '', 'tools_mulitvendor');
$conn1 = new mysqli('localhost', 'root', '', 'tools_demo');

// Check connection
if ($conn->connect_error || $conn1->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM products";
$result = $conn1->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {

       	$color_id=0;
       	$size_id=0;
       	$photo=$row['thumbnail'];
       	$sku=uniqid();

       	$insert1="INSERT INTO   product_variations (color_id,size_id,photo,sku)
        VALUES ('$color_id','$size_id','$photo','$sku');";

        if ($conn1->query($insert1) === TRUE) {
            echo "Record inserted successfully.<br>";
        } else {
            echo "Error: " . $insert1 . "<br>" . $conn1->error;
        }
    }
} else {
    echo "0 results";
}



$conn->close();
$conn1->close();
?>
