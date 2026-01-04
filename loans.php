<?php
include 'header.php';
require 'db.php';
require 'utils.php';

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
$sql = "SELECT l.loan_id, b.title, br.first_name, br.last_name, lp.period_name,
               l.loan_date, l.due_date, l.return_date
        FROM loan l
        JOIN book b ON l.book_id = b.book_id
        JOIN borrower br ON l.borrower_id = br.borrower_id
        JOIN loanperiod lp ON l.period_id = lp.period_id
        ORDER BY l.loan_id DESC";
$res = mysqli_query($conn, $sql);
if (!$res) {
    $error = "Failed to load loans. Please try again.";
}
?>
<h2><i class="fas fa-hand-holding"></i> Loans</h2>

<?php displaySessionMessage(); ?>

<div class="flex-between" style="margin-bottom: var(--spacing-lg);">
    <?php if ($isAdmin): ?>
        <a href="add_loan.php" class="btn">
            <i class="fas fa-plus"></i> Add New Loan
        </a>
    <?php endif; ?>
</div>

<table>
    <tr>
        <th>ID</th>
        <th>Book</th>
        <th>Borrower</th>
        <th>Period</th>
        <th>Loan Date</th>
        <th>Due Date</th>
        <th>Return Date</th>
        <?php if ($isAdmin): ?><th>Actions</th><?php endif; ?>
    </tr>
    <?php while ($l = mysqli_fetch_assoc($res)) { ?>
    <tr>
        <td><?= $l['loan_id']; ?></td>
        <td><?= htmlspecialchars($l['title']); ?></td>
        <td><?= htmlspecialchars($l['first_name']." ".$l['last_name']); ?></td>
        <td><?= htmlspecialchars($l['period_name']); ?></td>
        <td><?= $l['loan_date']; ?></td>
        <td><?= $l['due_date']; ?></td>
        <td><?= $l['return_date']; ?></td>
        <?php if ($isAdmin): ?>
        <td>
            <div class="action-links">
                <a href="edit_loan.php?id=<?= $l['loan_id']; ?>">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="delete_loan.php?id=<?= $l['loan_id']; ?>" 
                   class="delete"
                   onclick="return confirm('Are you sure you want to delete this loan?');">
                    <i class="fas fa-trash"></i> Delete
                </a>
            </div>
        </td>
        <?php endif; ?>
    </tr>
    <?php } ?>
</table>
<?php include 'footer.php'; ?>
