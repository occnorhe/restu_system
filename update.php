<?php

require_once "db.php";

// GET MENU ITEM ID
if (!isset($_GET["id"]) || !filter_var($_GET["id"], FILTER_VALIDATE_INT) || $_GET["id"] < 1) {
    die("Invalid menu item ID.");
}

$id = (int) $_GET["id"];

// GET EXISTING RECORD
$stmt = $conn->prepare("SELECT * FROM menu_items WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$item = $result->fetch_assoc();

$stmt->close();

if (!$item) {
    die("Menu item not found.");
}

$message = "";

// UPDATE RECORD
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $item_name = trim($_POST["item_name"]);
    $category = trim($_POST["category"]);
    $description = trim($_POST["description"]);
    $price = $_POST["price"];
    $status = $_POST["status"];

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

        // PREPARED UPDATE
        $stmt = $conn->prepare(
            "UPDATE menu_items
             SET item_name = ?,
                 category = ?,
                 description = ?,
                 price = ?,
                 status = ?
             WHERE id = ?"
        );

        $stmt->bind_param(
            "sssdsi",
            $item_name,
            $category,
            $description,
            $price,
            $status,
            $id
        );

        if ($stmt->execute()) {
            $stmt->close();

            header("Location: index.php");
            exit();

        } else {
            $message = "Failed to update menu item.";
            $stmt->close();
        }
    }
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Menu Item</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="form-card">

        <h1>Update Menu Item</h1>
        <p class="subtitle">Edit restaurant food information.</p>

        <?php if ($message != ""): ?>
            <p class="error">
                <?= htmlspecialchars($message) ?>
            </p>
        <?php endif; ?>

        <form method="POST">

            <label>Food or Drink Name</label>
            <input type="text" name="item_name"
                value="<?= htmlspecialchars($item["item_name"]) ?>"
                required>

            <label>Category</label>
            <input type="text" name="category"
                value="<?= htmlspecialchars($item["category"]) ?>"
                required>

            <label>Description</label>
            <textarea name="description" required><?= htmlspecialchars($item["description"]) ?></textarea>

            <label>Price (₱)</label>
            <input type="number" name="price"
                step="0.01" min="0"
                value="<?= htmlspecialchars($item["price"]) ?>"
                required>

            <label>Status</label>

            <select name="status" required>

                <option value="Available"
                    <?= $item["status"] == "Available" ? "selected" : "" ?>>
                    Available
                </option>

                <option value="Unavailable"
                    <?= $item["status"] == "Unavailable" ? "selected" : "" ?>>
                    Unavailable
                </option>

            </select>

            <button type="submit">Update Menu Item</button>

        </form>

        <a href="index.php" class="back-link">
            Cancel and Go Back
        </a>

    </div>

</div>

</body>
</html>