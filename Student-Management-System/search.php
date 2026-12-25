<?php
require "db.php";

// Task 6: Search by name, email or major
$query = $_GET["q"] ?? "";
$query = is_string($query) ? trim($query) : "";
$keyword = "%" . $query . "%";
$stmt = $pdo->prepare("SELECT * FROM students WHERE name LIKE ? OR email LIKE ? OR major LIKE ? ORDER BY id DESC");
$stmt->execute([$keyword, $keyword, $keyword]);
$students = $stmt->fetchAll();

pageHeader("Search");
?>
<section class="panel">
    <h2>Search Students</h2>
    <form method="GET" class="search-form">
        <label for="q">Name, email or major</label>
        <div class="search-row">
            <input type="text" name="q" id="q" placeholder="Search students..." value="<?php echo e($query); ?>">
            <button type="submit">Search</button>
            <a class="btn secondary" href="search.php">Clear</a>
        </div>
    </form>
    <p class="muted result-count"><?php echo count($students); ?> matching students</p>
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
</section>
<?php pageFooter(); ?>
