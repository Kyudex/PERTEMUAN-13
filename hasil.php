<?php
include "header.php";

$nama = $_POST("nama");
$nim = $_POST("nim");
$prodi = $_POST("prodi");
$semester = $_POST("semester");
$email = $_POST("email");

?>

<div class="container">
    <h2>Data Mahasiswa</h2>

    <table>
        <tr>
            <td>nama</td>
            <td><?= $nama ?></td>
        </tr>
        <tr>
            <td>nim</td>
            <td><?= $nim ?></td>
        </tr>
        <tr>
            <td>program studi</td>
            <td><?= $prodi ?></td>
        </tr>
        <tr>
            <td>semester</td>
            <td><?= $semester ?></td>
        </tr>
        <tr>
            <td>email</td>
            <td><?= $email ?></td>
        </tr>
    </table>

    <div class="pesan">
        <?php
        if ($semester <4){
            echo "kamu berada di semester awal";
        }else{
            echo "kamu berada di semester akhir";
        }
        ?>
    </div>

    <br>

    <a href="form.php">
        <button>kembali</button>
    </a>

</div>

<?php
include "footer.php";
?>