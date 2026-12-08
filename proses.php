<?php

session_start();

// Connect to MySQL database
$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Get form data
$nama_penuh = trim($_POST['nama_penuh'] ?? '');
$no_kp = trim($_POST['no_kp'] ?? '');
$emel = trim($_POST['emel'] ?? '');

// Store submitted data temporarily
$data = [
    'nama_penuh' => $nama_penuh,
    'no_kp' => $no_kp,
    'emel' => $emel
];

// Validation
$errors = [];

// Validate full name
if (empty($nama_penuh)) {
    $errors['nama_penuh'] = "Sila isi nama penuh anda.";
}

// Validate IC number
if (empty($no_kp)) {
    $errors['no_kp'] = "Sila isi nombor kad pengenalan.";
} elseif (!ctype_digit($no_kp)) {
    $errors['no_kp'] = "Nombor kad pengenalan mestilah angka sahaja.";
} elseif (strlen($no_kp) != 12) {
    $errors['no_kp'] = "Nombor kad pengenalan mestilah 12 digit.";
}

// Validate email
if (empty($emel)) {
    $errors['emel'] = "Sila isi alamat e-mel anda.";
} elseif (!filter_var($emel, FILTER_VALIDATE_EMAIL)) {
    $errors['emel'] = "E-mel anda tidak lengkap atau tidak sah.";
}

// If validation fails
if (!empty($errors)) {

    $_SESSION['errors'] = $errors;
    $_SESSION['old_data'] = $data;

    $conn->close();

    header("Location: index.php");
    exit();
}

// 1. SAVE INTO SESSION
$_SESSION['permohonan'] = $data;

// 2. SAVE INTO COOKIES (3 minutes)
$cookie_data = json_encode($data);

setcookie(
    "permohonan",
    $cookie_data,
    time() + 180,
    "/"
);

// 3. SAVE INTO MYSQL
// Check whether a record already exists
$result = $conn->query("SELECT id FROM permohonan LIMIT 1");

if ($result && $result->num_rows > 0) {

    // UPDATE existing record
    $row = $result->fetch_assoc();
    $id = $row['id'];

    $stmt = $conn->prepare(
        "UPDATE permohonan
         SET nama_penuh = ?, no_kp = ?, emel = ?
         WHERE id = ?"
    );

    $stmt->bind_param(
        "sssi",
        $nama_penuh,
        $no_kp,
        $emel,
        $id
    );

    $stmt->execute();
    $stmt->close();

} else {

    // INSERT first record
    $stmt = $conn->prepare(
        "INSERT INTO permohonan
         (nama_penuh, no_kp, emel)
         VALUES (?, ?, ?)"
    );

    $stmt->bind_param(
        "sss",
        $nama_penuh,
        $no_kp,
        $emel
    );

    $stmt->execute();
    $stmt->close();
}

// Close database connection
$conn->close();

// Return to index.php
header("Location: index.php");
exit();

?>