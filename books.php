<?php
include("./header.php");
require 'db.php';
require 'utils.php';

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

$q = trim($_GET['q'] ?? '');
$qEsc = mysqli_real_escape_string($conn, $q);

$sql  = "SELECT * FROM book b
        JOIN publisher p ON b.publisher_id=p.publisher_id
         WHERE title LIKE '%$qEsc%' 
            OR category LIKE '%$qEsc%' 
            OR book_type LIKE '%$qEsc%'
         ORDER BY book_id DESC";

$r = mysqli_query($conn, $sql);
if (!$r) {
    $error = "Failed to load books. Please try again.";
}
?>
<h2><i class="fas fa-book"></i> Books Management</h2>

<?php displaySessionMessage(); ?>

<div class="flex-between" style="margin-bottom: var(--spacing-lg);">
    <form method="get" class="search-form" style="margin: 0; flex: 1;">
        <input type="text" name="q" placeholder="Search by title, category, or type..." value="<?= htmlspecialchars($q) ?>" style="max-width: 400px;">
        <button type="submit">
            <i class="fas fa-search"></i> Search
        </button>
    </form>
    <?php if ($isAdmin): ?>
        <a href="add_book.php" class="btn">
            <i class="fas fa-plus"></i> Add New Book
        </a>
    <?php endif; ?>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Title</th>
        <th>Publisher</th>
        <th>Category</th>
        <th>Type</th>
        <th>Price</th>
        <th>Available</th>
        <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
    </tr>

    <?php while ($row = mysqli_fetch_assoc($r)) { ?>
        <tr>
            <td><?= $row['book_id']; ?></td>
            <td><?= htmlspecialchars($row['title']); ?></td>
            <td><?= htmlspecialchars($row['name']); ?></td>
            <td><?= htmlspecialchars($row['category']); ?></td>
            <td><?= htmlspecialchars($row['book_type']); ?></td>
            <td><?= $row['original_price']; ?></td>
            <td><?= $row['available'] ? 'Yes' : 'No'; ?></td>

            <?php if ($isAdmin): ?>
                <td>
                    <div class="action-links">
                        <a href="edit_book.php?id=<?= $row['book_id']; ?>">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <a href="delete_book.php?id=<?= $row['book_id']; ?>" 
                           class="delete"
                           onclick="return confirm('Are you sure you want to delete this book?');">
                            <i class="fas fa-trash"></i> Delete
                        </a>
                    </div>
                </td>
            <?php endif; ?>
        </tr>
    <?php } ?>

</table>

<?php include 'footer.php'; ?>
