<?php
// Create connection
$conn = new mysqli('localhost', 'root', '', 'tools_mulitvendor');
$conn1 = new mysqli('localhost', 'root', '', 'tools');

// Check connection
if ($conn->connect_error || $conn1->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Insert categories
$sql = "SELECT * FROM categories";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $id = $row['id'];
        $name = $row['title'];
        $slug = $row['slug'];
        $image = $row['image'];
        $meta_title = $row['meta_title'];
        $meta_keywords = $row['meta_keywords'];
        $meta_description = $row['meta_description'];
        $type = 'Main';

        $insertCategory = $conn1->prepare("INSERT INTO categories ( old_id,name, slug, image, meta_title, meta_keywords, meta_description, type) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insertCategory->bind_param("isssssss", $id, $name, $slug, $image, $meta_title, $meta_keywords, $meta_description, $type);

        if ($insertCategory->execute()) {
            echo "Category record inserted successfully<br>";
        } else {
            echo "Error: " . $insertCategory->error . "<br>";
        }

        $insertCategory->close();
    }
} else {
    echo "0 results";
}


$sql = "SELECT * FROM subcategories";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
      $id = $row['id'];
        $name = $conn1->real_escape_string($row['title']);
        $slug = $row['slug'];
        $image = $row['image'];
        $meta_title = $conn1->real_escape_string($row['meta_title']);
        $meta_keywords = $conn1->real_escape_string($row['meta_keywords']);
        $meta_description = $conn1->real_escape_string($row['meta_description']);
        $type = 'Sub';

        $insertSubCategory = $conn1->prepare("INSERT INTO categories ( old_id,name, slug, image, meta_title, meta_keywords, meta_description, type) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $insertSubCategory->bind_param("isssssss", $id, $name, $slug, $image, $meta_title, $meta_keywords, $meta_description, $type);

        if ($insertSubCategory->execute()) {
            echo "Category record inserted successfully<br>";
        } else {
            echo "Error: " . $insertSubCategory->error . "<br>";
        }

        $insertSubCategory->close();
    }
} else {
    echo "0 results";
}


$conn->close();
$conn1->close();
?>
