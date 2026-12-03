<!DOCTYPE html>
<html>
<head>
    <title>Biodata Pelajar</title>
</head>
<body>

    <h2>Borang Biodata Pelajar</h2>

    <form action="proses.php" method="POST">

        <label>Nama:</label><br>
        <input type="text" name="nama" required>
        <br><br>

        <label>No. Matrik:</label><br>
        <input type="text" name="matrik" required>
        <br><br>

        <label>Kelas:</label><br>
        <input type="text" name="kelas" required>
        <br><br>

        <label>Umur:</label><br>
        <input type="number" name="umur" required>
        <br><br>

        <label>Jantina:</label><br>
        <select name="jantina" required>
            <option value="">Pilih Jantina</option>
            <option value="Lelaki">Lelaki</option>
            <option value="Perempuan">Perempuan</option>
        </select>
        <br><br>

        <label>Alamat:</label><br>
        <textarea name="alamat" required></textarea>
        <br><br>

        <button type="submit">Hantar</button>

    </form>

</body>
</html>
