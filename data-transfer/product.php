<?php
// Create connections
$conn = new mysqli('localhost', 'root', '', 'tools_mulitvendor');
$conn1 = new mysqli('localhost', 'root', '', 'tools');

// Check connections
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
if ($conn1->connect_error) {
    die("Connection failed: " . $conn1->connect_error);
}

$sql = "SELECT * FROM products";
$result = $conn->query($sql);

if ($result) {
    // Check if there are results
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            // Set parameters
            $id = $row['id'];
            $brand_id = $row['brand_id'];
            $category_id = $row['category_id'];
            $sub_category_id = $row['subcategory_id'];
            $slug = $row['slug'];
            $name = $conn1->real_escape_string($row['title']);
            $meta_title = $row['meta_title'];
            $meta_key = $row['meta_keywords'];
            $meta_description = $row['meta_description'];
            $thumbnail = $row['image'];

            // Use prepared statement for insertion
            $productInsert = $conn1->prepare("INSERT INTO products
                (id, brand_id, category_id, sub_category_id, slug, name, meta_title, meta_key, meta_description, thumbnail)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

            // Bind parameters
            $productInsert->bind_param("iiiiissssss", $id, $brand_id, $category_id, $sub_category_id, $slug, $name, $meta_title, $meta_key, $meta_description, $thumbnail);


            // Execute the statement
            if ($productInsert->execute()) {
                echo "Record inserted successfully<br>";
            } else {
                echo "Error: " . $productInsert->error . "<br>";
            }

            // Close the statement
            $productInsert->close();
        }
    } else {
        echo "0 results";
    }
    $result->close(); // Close the result set
} else {
    echo "Error in the query: " . $conn->error;
}

// Close connections
$conn->close();
$conn1->close();
?>
