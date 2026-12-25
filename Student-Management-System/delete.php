<?php
require "db.php";

// Task 5: Confirm and delete a student
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash("error", "Student not found.");
    header("Location: index.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    checkToken();
    $stmt = $pdo->prepare("DELETE FROM students WHERE id = ?");
    $stmt->execute([$id]);
    setFlash("success", "Student deleted successfully.");
    header("Location: index.php");
    exit;
}

pageHeader("Delete Student");
?>
<section class="panel form-panel">
    <h2>Delete Student</h2>
    <p class="alert alert-error">Are you sure you want to delete <strong><?php echo e($student["name"]); ?></strong>?</p>
    <p class="muted">Email: <?php echo e($student["email"]); ?></p>
    <form method="POST">
        <input type="hidden" name="token" value="<?php echo e($_SESSION["token"]); ?>">
        <div class="actions form-actions">
            <button type="submit" class="danger">Confirm Delete</button>
            <a class="btn secondary" href="index.php">Cancel</a>
        </div>
    </form>
</section>
<?php pageFooter(); ?>
