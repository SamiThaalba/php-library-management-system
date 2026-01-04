<?php
include 'header.php';
require 'db.php';
require 'utils.php';

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

$sql = "SELECT s.sale_id, b.title, br.first_name, br.last_name,
               s.sale_date, s.sale_price
        FROM sale s
        JOIN book b ON s.book_id = b.book_id
        JOIN borrower br ON s.borrower_id = br.borrower_id
        ORDER BY s.sale_id DESC";
$res = mysqli_query($conn, $sql);
if (!$res) {
    $error = "Failed to load sales. Please try again.";
}
?>
<h2><i class="fas fa-shopping-cart"></i> Sales</h2>

<?php displaySessionMessage(); ?>

<div class="flex-between" style="margin-bottom: var(--spacing-lg);">
    <?php if ($isAdmin): ?>
        <a href="add_sale.php" class="btn">
            <i class="fas fa-plus"></i> Add New Sale
        </a>
    <?php endif; ?>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Book</th>
        <th>Borrower</th>
        <th>Date</th>
        <th>Price</th>
        <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
    </tr>

    <?php while($s = mysqli_fetch_assoc($res)) { ?>
    <tr>
        <td><?= $s['sale_id']; ?></td>
        <td><?= htmlspecialchars($s['title']); ?></td>
        <td><?= htmlspecialchars($s['first_name']." ".$s['last_name']); ?></td>
        <td><?= $s['sale_date']; ?></td>
        <td><?= $s['sale_price']; ?></td>

        <?php if ($isAdmin): ?>
        <td>
            <div class="action-links">
                <a href="edit_sale.php?id=<?= $s['sale_id']; ?>">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="delete_sale.php?id=<?= $s['sale_id']; ?>" 
                   class="delete"
                   onclick="return confirm('Are you sure you want to delete this sale?');">
                    <i class="fas fa-trash"></i> Delete
                </a>
            </div>
        </td>
        <?php endif; ?>
    </tr>
    <?php } ?>
</table>

<?php include 'footer.php'; ?>
