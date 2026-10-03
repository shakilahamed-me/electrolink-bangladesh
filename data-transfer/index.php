<?php
// Create connection
$conn = new mysqli('localhost', 'root','', 'tools_mulitvendor');
$conn1 = new mysqli('localhost', 'root','', 'tools');

// Check connection
if ($conn->connect_error || $conn1->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    die("Connection failed: " . $conn1->connect_error);
}


$sql = "SELECT * FROM products";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo "ID: " . $row["id"] . "<br>";
        echo "Name: " . $row["title"] . "<br>";
        echo "Price: " . $row["price"] . "<br>";
        // Add more fields as needed
        echo "<br>";
    }
} else {
    echo "0 results";
}


    // $sql = "INSERT INTO products
    // (brand_id,category_id,sub_category_id,slug,name,meta_title,meta_key,meta_description,thumbnail)
    // VALUES ($brand_id,$category_id,$sub_category_id,$slug,$name,$meta_title,$meta_key,$meta_description,$thumbnail);
    // ";
    // if ($conn->query($sql) === TRUE) {
    //     echo "Record inserted successfully";
    // } else {
    //     echo "Error: " . $sql . "<br>" . $conn->error;
    // }


$conn->close();
?>
