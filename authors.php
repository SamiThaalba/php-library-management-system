<?php
include 'header.php';
require 'db.php';
require 'utils.php';

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

$res = mysqli_query($conn, "SELECT * FROM author ORDER BY author_id DESC");
if (!$res) {
    $error = "Failed to load authors. Please try again.";
}
?>
<h2><i class="fas fa-user-pen"></i> Authors</h2>

<?php displaySessionMessage(); ?>

<div class="flex-between" style="margin-bottom: var(--spacing-lg);">
    <?php if ($isAdmin): ?> 
        <a href="add_author.php" class="btn">
            <i class="fas fa-plus"></i> Add New Author
        </a>
    <?php endif; ?>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Country</th>
        <th>Bio</th>
        <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
    </tr>
    <?php while($a = mysqli_fetch_assoc($res)) { ?>
    <tr>
        <td><?= $a['author_id']; ?></td>
        <td><?= htmlspecialchars($a['first_name'] . " " . $a['last_name']); ?></td>
        <td><?= htmlspecialchars($a['country']); ?></td>
        <td><?= htmlspecialchars($a['bio']); ?></td>
        <?php if ($isAdmin): ?>
        <td>
            <div class="action-links">
                <a href="edit_author.php?id=<?= $a['author_id']; ?>">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="delete_author.php?id=<?= $a['author_id']; ?>" 
                   class="delete"
                   onclick="return confirm('Are you sure you want to delete this author?');">
                    <i class="fas fa-trash"></i> Delete
                </a>
            </div>
        </td>
        <?php endif; ?>
    </tr>
    <?php } ?>
</table>

<?php include 'footer.php'; ?>
