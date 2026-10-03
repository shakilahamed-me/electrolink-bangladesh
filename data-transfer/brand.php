<?php
// Create connection
$conn = new mysqli('localhost', 'root', '', 'tools_mulitvendor');
$conn1 = new mysqli('localhost', 'root', '', 'tools');

// Check connection
if ($conn->connect_error || $conn1->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM brands";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
       	$id=$row['id'];
       	$name=$row['title'];
       	$logo=$row['image'];
       	$slug=$row['slug'];

       	$insert1="INSERT INTO brands (id,name,logo,slug) VALUES ('$id','$name','$logo','$slug');";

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