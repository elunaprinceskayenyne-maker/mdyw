<?php
require "db.php";

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST["delete"])) {
        // DELETE
        $stmt = $conn->prepare("DELETE FROM items WHERE item_id = ?");
        $stmt->execute([$_POST["delete"]]);
    } else {
        $data = [$_POST["item_name"], $_POST["category_id"], $_POST["quantity"], $_POST["price"]];

        if ($_POST["item_id"] == "") {
            // INSERT
            $stmt = $conn->prepare("INSERT INTO items (item_name, category_id, quantity, price) VALUES (?, ?, ?, ?)");
        } else {
            // UPDATE
            $stmt = $conn->prepare("UPDATE items SET item_name = ?, category_id = ?, quantity = ?, price = ? WHERE item_id = ?");
            $data[] = $_POST["item_id"];
        }
        $stmt->execute($data);
    }
    header("Location: index.php");
    exit;
}

// Get the item to edit, if Edit was clicked
$edit = ["item_id" => "", "item_name" => "", "category_id" => "", "quantity" => "", "price" => ""];
if (isset($_GET["edit"])) {
    $stmt = $conn->prepare("SELECT * FROM items WHERE item_id = ?");
    $stmt->execute([$_GET["edit"]]);
    $edit = $stmt->fetch() ?: $edit;
}

// SELECT (with JOIN and search)
$search = $_GET["search"] ?? "";
$stmt = $conn->prepare("SELECT items.*, categories.category_name
    FROM items
    JOIN categories ON items.category_id = categories.category_id
    WHERE item_name LIKE ?
    ORDER BY item_name");
$stmt->execute(["%" . $search . "%"]);
$items = $stmt->fetchAll();

$categories = $conn->query("SELECT * FROM categories ORDER BY category_name")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Madayaw Laundry Shop Inventory</title>
  <link rel="stylesheet" href="style.css?v=2">
</head>
<body>
  <header>
    <h1>Madayaw Laundry Shop Inventory</h1>
    <div>Hello, <?= e($_SESSION["username"]) ?> | <a href="logout.php">Sign Out</a></div>
  </header>

  <main>
    <div class="panel">
      <h2><?= $edit["item_id"] ? "Update Item" : "Add Item" ?></h2>
      <form method="post" action="index.php">
        <input type="hidden" name="item_id" value="<?= e($edit["item_id"]) ?>">
        <input name="item_name" placeholder="Item name" maxlength="100" value="<?= e($edit["item_name"]) ?>" required>
        <select name="category_id" required>
          <option value="">Select category</option>
          <?php foreach ($categories as $c): ?>
            <option value="<?= $c["category_id"] ?>" <?= $c["category_id"] == $edit["category_id"] ? "selected" : "" ?>><?= e($c["category_name"]) ?></option>
          <?php endforeach; ?>
        </select>
        <input name="quantity" type="number" min="0" placeholder="Quantity" value="<?= e($edit["quantity"]) ?>" required>
        <input name="price" type="number" min="0" step="0.01" placeholder="Price" value="<?= e($edit["price"]) ?>" required>
        <button><?= $edit["item_id"] ? "Update" : "Add" ?></button>
        <?php if ($edit["item_id"]): ?><a href="index.php">Cancel</a><?php endif; ?>
      </form>
    </div>

    <div class="panel">
      <h2>Item List</h2>
      <form method="get">
        <input name="search" placeholder="Search item" value="<?= e($search) ?>">
        <button>Search</button>
      </form>
      <table>
        <tr><th>ID</th><th>Item</th><th>Category</th><th>Quantity</th><th>Price</th><th>Actions</th></tr>
        <?php foreach ($items as $item): ?>
        <tr>
          <td><?= $item["item_id"] ?></td>
          <td><?= e($item["item_name"]) ?></td>
          <td><?= e($item["category_name"]) ?></td>
          <td><?= $item["quantity"] ?><?php if ($item["quantity"] <= 5): ?> <span class="red">(low stock)</span><?php endif; ?></td>
          <td>₱<?= number_format($item["price"], 2) ?></td>
          <td>
            <a href="index.php?edit=<?= $item["item_id"] ?>">Edit</a>
            <form method="post" class="inline" onsubmit="return confirm('Delete this item?')">
              <button class="del" name="delete" value="<?= $item["item_id"] ?>">Delete</button>
            </form>
          </td>
        </tr>
        <?php endforeach; ?>
        <?php if (!$items): ?><tr><td colspan="6">No items found.</td></tr><?php endif; ?>
      </table>
    </div>
  </main>
</body>
</html>
