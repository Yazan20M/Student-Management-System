<?php
require "db.php";

// Task 4: Edit a student
$id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);
$stmt = $pdo->prepare("SELECT * FROM students WHERE id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    setFlash("error", "Student not found.");
    header("Location: index.php");
    exit;
}
$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    checkToken();
    $name = $_POST["name"] ?? "";
    $email = $_POST["email"] ?? "";
    $major = $_POST["major"] ?? "";
    $name = is_string($name) ? trim($name) : "";
    $email = is_string($email) ? trim($email) : "";
    $major = is_string($major) ? trim($major) : "";
    $student = ["name" => $name, "email" => $email, "major" => $major];

    if (strlen($name) < 3 || strlen($name) > 100) {
        $errors[] = "Enter a name between 3 and 100 characters.";
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 150) {
        $errors[] = "Enter a valid email address.";
    }
    if ($major === "" || strlen($major) > 100) {
        $errors[] = "Enter a major (maximum 100 characters).";
    }

    if (empty($errors)) {
        try {
            $stmt = $pdo->prepare("UPDATE students SET name = ?, email = ?, major = ? WHERE id = ?");
            $stmt->execute([$name, $email, $major, $id]);
            setFlash("success", "Student updated successfully.");
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $errors[] = $e->getCode() === "23000" ? "This email is already registered." : "Could not update student.";
        }
    }
}

pageHeader("Edit Student");
?>
<section class="panel form-panel">
    <h2>Edit Student</h2>
    <?php showErrors($errors); ?>
    <form method="POST">
        <input type="hidden" name="token" value="<?php echo e($_SESSION["token"]); ?>">
        <label for="name">Full Name</label>
        <input type="text" id="name" name="name" value="<?php echo e($student["name"]); ?>" required maxlength="100">
        <label for="email">Email Address</label>
        <input type="email" id="email" name="email" value="<?php echo e($student["email"]); ?>" required maxlength="150">
        <label for="major">Major</label>
        <input type="text" id="major" name="major" value="<?php echo e($student["major"]); ?>" required maxlength="100">
        <div class="actions form-actions">
            <button type="submit">Save Changes</button>
            <a class="btn secondary" href="index.php">Cancel</a>
        </div>
    </form>
</section>
<?php pageFooter(); ?>
