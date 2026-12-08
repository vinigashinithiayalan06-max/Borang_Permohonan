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

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan</title>

    <!-- Bootstrap only -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-4">

    <!-- Three buttons at the top right -->
    <div class="d-flex justify-content-end gap-2 mb-4">

        <form method="POST" action="index.php">
            <button type="submit" name="source" value="session"
                class="btn btn-primary">
                Session
            </button>
        </form>

        <form method="POST" action="index.php">
            <button type="submit" name="source" value="cookies"
                class="btn btn-success">
                Cookies
            </button>
        </form>

        <form method="POST" action="index.php">
            <button type="submit" name="source" value="mysql"
                class="btn btn-dark">
                MySQL
            </button>
        </form>

    </div>

    <!-- Form title -->
    <h2 class="text-center mb-4">BORANG PERMOHONAN</h2>

    <!-- Application form -->
    <form action="proses.php" method="POST">

        <!-- Full name -->
        <div class="mb-3">

            <label class="form-label">
                Nama Penuh <span class="text-danger">*</span>
            </label>

            <input type="text" name="nama_penuh"
                class="form-control"
                value="<?= htmlspecialchars($nama_penuh) ?>">

            <?php if (isset($errors['nama_penuh'])): ?>
                <div class="text-danger">
                    <?= htmlspecialchars($errors['nama_penuh']) ?>
                </div>
            <?php endif; ?>

        </div>

        <!-- IC number -->
        <div class="mb-3">

            <label class="form-label">
                No. Kad Pengenalan <span class="text-danger">*</span>
            </label>

            <input type="text" name="no_kp"
                class="form-control"
                value="<?= htmlspecialchars($no_kp) ?>">

            <?php if (isset($errors['no_kp'])): ?>
                <div class="text-danger">
                    <?= htmlspecialchars($errors['no_kp']) ?>
                </div>
            <?php endif; ?>

        </div>

        <!-- Email -->
        <div class="mb-3">

            <label class="form-label">
                E-mel <span class="text-danger">*</span>
            </label>

            <input type="text" name="emel"
                class="form-control"
                value="<?= htmlspecialchars($emel) ?>">

            <?php if (isset($errors['emel'])): ?>
                <div class="text-danger">
                    <?= htmlspecialchars($errors['emel']) ?>
                </div>
            <?php endif; ?>

        </div>

        <!-- Submit button -->
        <button type="submit" class="btn btn-primary">
            Submit
        </button>

    </form>

</div>

</body>
</html>