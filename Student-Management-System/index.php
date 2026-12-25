<?php
require "db.php";

// Task 2: List students with pagination
$perPage = 10;
$total = (int)$pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalPages = max(1, (int)ceil($total / $perPage));
$page = filter_input(INPUT_GET, "page", FILTER_VALIDATE_INT);
if (!$page || $page < 1) {
    $page = 1;
}
if ($page > $totalPages) {
    $page = $totalPages;
}
$offset = ($page - 1) * $perPage;

$stmt = $pdo->prepare("SELECT * FROM students ORDER BY id DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(":limit", $perPage, PDO::PARAM_INT);
$stmt->bindValue(":offset", $offset, PDO::PARAM_INT);
$stmt->execute();
$students = $stmt->fetchAll();

pageHeader("Students");
?>
<section class="panel">
    <div class="section-heading">
        <div><h2>All Students</h2><p class="muted"><?php echo $total; ?> students</p></div>
        <a class="btn" href="add.php">+ Add Student</a>
    </div>
    <?php if (empty($students)): ?>
        <p class="empty">No students found.</p>
    <?php else: ?>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr><th>ID</th><th>Name</th><th>Email</th><th>Major</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php foreach ($students as $student): ?>
                    <tr>
                        <td><?php echo e($student["id"]); ?></td>
                        <td><?php echo e($student["name"]); ?></td>
                        <td><?php echo e($student["email"]); ?></td>
                        <td><?php echo e($student["major"]); ?></td>
                        <td class="actions">
                            <a class="btn small" href="edit.php?id=<?php echo e($student["id"]); ?>">Edit</a>
                            <a class="btn danger small" href="delete.php?id=<?php echo e($student["id"]); ?>">Delete</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <?php if ($totalPages > 1): ?>
        <div class="pagination">
            <?php if ($page > 1): ?>
                <a href="?page=<?php echo $page - 1; ?>">Previous</a>
            <?php endif; ?>
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a class="<?php echo $i === $page ? 'active' : ''; ?>" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
            <?php endfor; ?>
            <?php if ($page < $totalPages): ?>
                <a href="?page=<?php echo $page + 1; ?>">Next</a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</section>
<?php pageFooter(); ?>
