
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Borang Permohonan</title>

    <!-- Bootstrap -->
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
