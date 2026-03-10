<?php
// function
function box($a){
    echo $a;

    
} 
function tampil($data){
   if (isset($_GET[$data]) == true){
                echo $_GET[$data];
            }else{
                echo "kata belum ada!";
            }
        }
?>
<html>
    <head>
        <title>function</title>
    </head>
    <body>
        <h1>
            <?php
            tampil('kata');
            ?>  
        </h1>
        <hr>
        <form action="" method="get">
            <label>Masukan kata</label>
            <input type="text" name="kata">
            <input type="submit" value="kirim">
        </form>
    </body>
</html>