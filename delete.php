<?php

require_once "db.php";

// CHECK POST REQUEST
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: index.php");
    exit();
}

// GET MENU ITEM ID
if (!isset($_POST["id"]) || !filter_var($_POST["id"], FILTER_VALIDATE_INT) || $_POST["id"] < 1) {
    die("Invalid menu item ID.");
}

$id = (int) $_POST["id"];

// DELETE RECORD
$stmt = $conn->prepare(
    "DELETE FROM menu_items WHERE id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {

    $stmt->close();

    header("Location: index.php");
    exit();

} else {

    echo "Error deleting menu item.";

    $stmt->close();
}

?>