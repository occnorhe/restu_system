<?php

require_once "db.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_name = trim($_POST["item_name"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);
    $price = $_POST["price"];
    $status = $_POST["status"];

    // VALIDATE INPUTS
    if (
        $item_name == "" ||
        $category == "" ||
        $description == "" ||
        $price == "" ||
        $status == ""
    ) {
        $message = "Please fill in all fields.";

    } elseif (!is_numeric($price) || $price < 0) {
        $message = "Please enter a valid price.";

    } else {

        // INSERT DATA USING PREPARED STATEMENT
        $stmt = $conn->prepare(
            "INSERT INTO menu_items
            (item_name, category, description, price, status)
            VALUES (?, ?, ?, ?, ?)"
        );

        $stmt->bind_param(
            "sssds",
            $item_name,
            $category,
            $description,
            $price,
            $status
        );

        if ($stmt->execute()) {
            header("Location: index.php");
            exit();
        } else {
            $message = "Failed to add menu item.";
        }

        $stmt->close();
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Menu Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="form-card">

        <h1>Add Menu Item</h1>
        <p class="subtitle">Enter restaurant food information.</p>

        <?php if ($message != ""): ?>
            <p class="error">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>Food or Drink Name</label>
            <input type="text" name="item_name" required>

            <label>Category</label>
            <input type="text" name="category" required>

            <label>Description</label>
            <textarea name="description" required></textarea>

            <label>Price (₱)</label>
            <input type="number" name="price"
                   step="0.01" min="0" required>

            <label>Status</label>
            <select name="status" required>
                <option value="">Select Status</option>
                <option value="Available">Available</option>
                <option value="Unavailable">Unavailable</option>
            </select>

            <button type="submit">Add Menu Item</button>

        </form>

        <a href="index.php" class="back-link">
            Back to Menu List
        </a>

    </div>

</div>

</body>
</html>