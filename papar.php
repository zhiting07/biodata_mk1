<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Paparan Biodata Pelajar</title>
</head>
<body>

    <h2>Biodata Pelajar</h2>

    <?php if (isset($_SESSION["nama"])) { ?>

        <p><b>Nama:</b> <?php echo htmlspecialchars($_SESSION["nama"]); ?></p>

        <p><b>No. Matrik:</b> <?php echo htmlspecialchars($_SESSION["matrik"]); ?></p>

        <p><b>Kelas:</b> <?php echo htmlspecialchars($_SESSION["kelas"]); ?></p>

        <p><b>Umur:</b> <?php echo htmlspecialchars($_SESSION["umur"]); ?></p>

        <p><b>Jantina:</b> <?php echo htmlspecialchars($_SESSION["jantina"]); ?></p>

        <p><b>Alamat:</b> <?php echo htmlspecialchars($_SESSION["alamat"]); ?></p>

    <?php } else { ?>

        <p>Tiada data biodata dijumpai.</p>

    <?php } ?>

    <br>

    <a href="index.php">Kembali ke Borang</a>

</body>
</html>
