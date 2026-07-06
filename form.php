<?php
include "header.php";
?>

<div class="container">
    <h2>Form Data Mahasiswa</h2>
    <form action="hasil.php" method="POST"></form>

    <label>Nama</label>
    <input type="text" nama="nama" required>

    <label>NIM</label>
    <input type="text" name="nim" required>

    <label>Program Studi</label>
    <select name="prodi">
        <option> Teknik Informatika </option>
        <option> Sistem Informasi </option>
    </select>

    <label>Semester</label>
    <select name="semester">
        <option value="1">1</option>
        <option value="2">2</option>
        <option value="3">3</option>
        <option value="4">4</option>
        <option value="5">5</option>
        <option value="6">6</option>
        <option value="7">7</option>
        <option value="8">8</option>
    </select>

    <label>Email</label>
    <input type="email" name="email" required>

    <br><br>

    <button type="submit">
        Simpan
    </button>

</form>

</div>

<?php
include "footer.php";
?>