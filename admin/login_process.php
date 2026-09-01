<?php
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// session_start();
// include(__DIR__ . "/../db_connect.php");

// echo "<h1>STEP 1 - PHP Started</h1>";

// $username = $_POST['username'] ?? '';
// $password = $_POST['password'] ?? '';

// echo "<h2>Username: $username</h2>";

// $sql = "SELECT * FROM admin WHERE username='$username' AND password='$password'";

// $result = mysqli_query($conn, $sql);

// if (!$result) {
//     die("SQL Error: " . mysqli_error($conn));
// }

// echo "<h2>Rows Found: " . mysqli_num_rows($result) . "</h2>";

// if (mysqli_num_rows($result) == 1) {

//     echo "<h2>LOGIN SUCCESS</h2>";

//     $_SESSION['admin'] = $username;

//     header("Location: dashboard.php");
//     exit();

// } else {

//     die("Invalid Username or Password");

// }



session_start();

require_once __DIR__ . "/../db_connect.php";

// Only allow POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

// Basic validation
if ($username === '' || $password === '') {
    header("Location: login.php?error=empty");
    exit;
}

// Get admin user by username
$stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ? LIMIT 1");

if (!$stmt) {
    die("Database Query Error");
}

$stmt->bind_param("s", $username);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 1) {

    $admin = $result->fetch_assoc();

    // Verify hashed password
    if (password_verify($password, $admin['password'])) {

        $_SESSION['admin'] = $admin['username'];

        $stmt->close();

        header("Location: dashboard.php");
        exit;

    } else {

        $stmt->close();

        header("Location: login.php?error=invalid");
        exit;
    }

} else {

    $stmt->close();

    header("Location: login.php?error=invalid");
    exit;
}
?>