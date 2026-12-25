<?php
// Al-Aqsa University - Web Development 1
// Student Management System
// Student Name: يزن محمد عبد القادر الكرد
// Student ID: 1320230901

session_start();

// Task 1: PDO connection
$host = "localhost";
$dbname = "student_management";
$username = "student_app";
$password = "student123";

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
    $pdo->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    http_response_code(500);
    exit("Database connection failed. Check db.php and import database.sql first.");
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

function setFlash($type, $message) {
    $_SESSION["flash"] = ["type" => $type, "message" => $message];
}

function showFlash() {
    if (isset($_SESSION["flash"])) {
        $flash = $_SESSION["flash"];
        echo '<div class="alert alert-' . e($flash["type"]) . '">' . e($flash["message"]) . '</div>';
        unset($_SESSION["flash"]);
    }
}

// Protect forms from unwanted requests
if (empty($_SESSION["token"])) {
    $_SESSION["token"] = bin2hex(random_bytes(32));
}
function checkToken() {
    if (!isset($_POST["token"]) || !is_string($_POST["token"]) ||
        !hash_equals($_SESSION["token"], $_POST["token"])) {
        http_response_code(400);
        exit("Invalid form request.");
    }
}

function pageHeader($title) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo e($title); ?> - Student Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>
<header>
    <div class="header-inner">
        <div class="university">Al-Aqsa University</div>
        <h1>Student <span>Management System</span></h1>
        <p>PHP &amp; MySQL (PDO)</p>
        <nav>
            <a href="index.php">Students</a>
            <a href="add.php">Add Student</a>
            <a href="search.php">Search</a>
        </nav>
    </div>
</header>
<main class="container">
    <?php showFlash(); ?>
<?php
}

function pageFooter() {
?>
</main>
<footer>Al-Aqsa University - Web Development 1</footer>
</body>
</html>
<?php
}

function showErrors($errors) {
    if (!empty($errors)) {
        echo '<div class="alert alert-error"><ul>';
        foreach ($errors as $error) {
            echo '<li>' . e($error) . '</li>';
        }
        echo '</ul></div>';
    }
}

