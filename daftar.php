<?php

include 'koneksi.php';

if(isset($_POST['simpan'])){
    mysqli_query ($koneksi, "insert into tb_users set
    username = '$_POST [USERNAME]',
    email = '$_POST [EMAIL]',
    password = '$_POST [password]'"
    );
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <center>
    <h3>silahkan login</h3>
    <form method='post'>
<label>NAMA:</label>
<input type="text" name="username" id="" required><br><br>
<label>EMAIL:</label>
<input type="email" name="email" id="" required><br><br>
<label>PASSWORD:</label>
<input type="password" name="password" id="" required><br><br>
<input type="button" value="kirim" name="simpan" required><br><br>
    </form>
  </center>  
</body>
</html>