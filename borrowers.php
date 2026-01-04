<?php
include 'header.php';
require 'db.php';
require 'utils.php';

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

$sql = "SELECT b.borrower_id, b.first_name, b.last_name, bt.type_name, b.contact_info
        FROM borrower b
        JOIN borrowertype bt ON b.type_id = bt.type_id
        ORDER BY b.borrower_id DESC";
$res = mysqli_query($conn, $sql);
if (!$res) {
    $error = "Failed to load borrowers. Please try again.";
}
?>
<h2><i class="fas fa-users"></i> Borrowers</h2>

<?php displaySessionMessage(); ?>

<div class="flex-between" style="margin-bottom: var(--spacing-lg);">
    <?php if ($isAdmin): ?>
        <a href="add_borrower.php" class="btn">
            <i class="fas fa-plus"></i> Add New Borrower
        </a>
    <?php endif; ?>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Type</th>
        <th>Contact Info</th>
        <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
    </tr>
    <?php while($b = mysqli_fetch_assoc($res)) { ?>
    <tr>
        <td><?= $b['borrower_id']; ?></td>
        <td><?= htmlspecialchars($b['first_name']." ".$b['last_name']); ?></td>
        <td><?= htmlspecialchars($b['type_name']); ?></td>
        <td><?= htmlspecialchars($b['contact_info']); ?></td>
        <?php if ($isAdmin): ?>
        <td>
            <div class="action-links">
                <a href="edit_borrower.php?id=<?= $b['borrower_id']; ?>">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="delete_borrower.php?id=<?= $b['borrower_id']; ?>" 
                   class="delete"
                   onclick="return confirm('Are you sure you want to delete this borrower?');">
                    <i class="fas fa-trash"></i> Delete
                </a>
            </div>
        </td>
        <?php endif; ?>
    </tr>
    <?php } ?>
</table>
<?php include 'footer.php'; ?>
