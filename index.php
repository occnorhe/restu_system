<?php

require_once "db.php";

// GET ALL MENU ITEMS
$sql = "SELECT * FROM menu_items ORDER BY id DESC";
$result = $conn->query($sql);

// COUNT RECORDS
$count = $result->num_rows;

?>

<!DOCTYPE html>
<html>
<head>
    <title>Restaurant Menu System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

    <div class="header">

        <div>
            <h1>Restaurant Menu</h1>
            <p>Manage your restaurant food and drinks.</p>
        </div>

        <a href="create.php" class="add-button">
            + Add Menu Item
        </a>

    </div>

    <div class="summary">
        Total Menu Items: <strong><?= $count ?></strong>
    </div>

    <div class="table-card">

        <table>

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Food Name</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Price</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>

                <?php if ($count > 0): ?>

                    <?php while ($row = $result->fetch_assoc()): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars($row["id"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["item_name"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["category"]) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row["description"]) ?>
                            </td>

                            <td>
                                ₱<?= number_format($row["price"], 2) ?>
                            </td>

                            <td>
                                <span class="status">
                                    <?= htmlspecialchars($row["status"]) ?>
                                </span>
                            </td>

                            <td class="actions">

                                <a href="update.php?id=<?= $row['id'] ?>"
                                   class="edit-btn">
                                    Edit
                                </a>

                                <form action="delete.php" method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this item?');">

                                    <input type="hidden" name="id"
                                           value="<?= $row['id'] ?>">

                                    <button type="submit" class="delete-btn">
                                        Delete
                                    </button>

                                </form>

                            </td>

                        </tr>

                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="7" class="empty">
                            No menu items found. Add your first menu item!
                        </td>
                    </tr>

                <?php endif; ?>

            </tbody>

        </table>

    </div>

</div>

</body>
</html>