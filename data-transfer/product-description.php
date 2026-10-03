<?php
// Create connection
$conn = new mysqli('localhost', 'root', '', 'tools_mulitvendor');
$conn1 = new mysqli('localhost', 'root', '', 'tools');

// Check connection
if ($conn->connect_error || $conn1->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM products";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
       	$id=$row['id'];
       	$description=$row['description'];
       	$features=$row['features'];
       	$specifications=$row['specifications'];
       	$includes=$row['includes'];
       	$accessories=$row['accessories'];

       	$insert1="INSERT INTO `descriptions`(`id`, `data_id`, `reference_table`, `details_segment`, `type`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES ('[value-1]','[value-2]','[value-3]','[value-4]','[value-5]','[value-6]','[value-7]','[value-8]','[value-9]');";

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