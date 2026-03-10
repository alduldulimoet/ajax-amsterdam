<?php
// include = ambil file php,dari mulai varianle
//sampai output

include 'db.php';

//mysqli_query = berguna untuk memanggil data sesuai perintah
$data = mysqli_query(
    $db_connect,
    "SELECT * FROM jadwal"
);
?>
<html>
    <head>
        <title>guru tersayang</title>
    </head>
    <body>
        <table border=1>
            <?php
            foreach($data as $x){
                ?>
                <tr>
                    <td><?= $x["no"] ?></td>
                    <td><?= $x["mata_pelajaran"] ?></td>
                    <td><?= $x["nama_guru"] ?></td>
                    <td><?= $x["hari"] ?></td>
                </tr>
                <?php
            };
            ?>
        </table>
    </body>
</html>