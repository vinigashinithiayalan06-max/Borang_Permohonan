
<?php
session_start();

$nama_penuh = "";
$no_kp = "";
$emel = "";

$errors = [];

// Database connection
$conn = new mysqli("localhost", "root", "", "db_permohonan");

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// Display validation errors
if (isset($_SESSION['errors'])) {
    $errors = $_SESSION['errors'];
    unset($_SESSION['errors']);
}

// Select data source
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['source'])) {

    $source = $_POST['source'];
    $data = [];

    if ($source === "session") {
        $data = $_SESSION['permohonan'] ?? [];
    }

    elseif ($source === "cookies") {
        if (isset($_COOKIE['permohonan'])) {
            $data = json_decode($_COOKIE['permohonan'], true) ?? [];
        }
    }

    elseif ($source === "mysql") {
        $result = $conn->query("SELECT * FROM permohonan ORDER BY id DESC LIMIT 1");

        if ($result && $result->num_rows > 0) {
            $data = $result->fetch_assoc();
        }
    }

    $nama_penuh = $data['nama_penuh'] ?? "";
    $no_kp = $data['no_kp'] ?? "";
    $emel = $data['emel'] ?? "";
}

// Display previously entered values
elseif (isset($_SESSION['old_data'])) {

    $nama_penuh = $_SESSION['old_data']['nama_penuh'] ?? "";
    $no_kp = $_SESSION['old_data']['no_kp'] ?? "";
    $emel = $_SESSION['old_data']['emel'] ?? "";

    unset($_SESSION['old_data']);
}

elseif (isset($_SESSION['permohonan'])) {

    $nama_penuh = $_SESSION['permohonan']['nama_penuh'] ?? "";
    $no_kp = $_SESSION['permohonan']['no_kp'] ?? "";
    $emel = $_SESSION['permohonan']['emel'] ?? "";
}

$conn->close();

// Load the HTML interface
require 'borang.view.php';
