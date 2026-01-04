<?php
include 'header.php';
require 'db.php';
require 'utils.php';

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$res = mysqli_query($conn, "SELECT * FROM publisher ORDER BY publisher_id DESC");
if (!$res) {
    $error = "Failed to load publishers. Please try again.";
}
?>
<h2><i class="fas fa-building"></i> Publishers</h2>

<?php displaySessionMessage(); ?>

<div class="flex-between" style="margin-bottom: var(--spacing-lg);">
    <?php if ($isAdmin): ?>
        <a href="add_publisher.php" class="btn">
            <i class="fas fa-plus"></i> Add New Publisher
        </a>
    <?php endif; ?>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>City</th>
        <th>Country</th>
        <th>Contact Info</th>
        <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
    </tr>
    <?php while($p = mysqli_fetch_assoc($res)) { ?>
    <tr>
        <td><?= $p['publisher_id']; ?></td>
        <td><?= htmlspecialchars($p['name']); ?></td>
        <td><?= htmlspecialchars($p['city']); ?></td>
        <td><?= htmlspecialchars($p['country']); ?></td>
        <td><?= htmlspecialchars($p['contact_info']); ?></td>
        <?php if ($isAdmin): ?>
        <td>
            <div class="action-links">
                <a href="edit_publisher.php?id=<?= $p['publisher_id']; ?>">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="delete_publisher.php?id=<?= $p['publisher_id']; ?>" 
                   class="delete"
                   onclick="return confirm('Are you sure you want to delete this publisher?');">
                    <i class="fas fa-trash"></i> Delete
                </a>
            </div>
        </td>
        <?php endif; ?>
    </tr>
    <?php } ?>
</table>
<?php include 'footer.php'; ?>
