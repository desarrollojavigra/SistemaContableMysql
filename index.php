<?php
session_start();
if($_POST){
    $_SESSION['motor']='mysql';
    foreach(['host','port','db','user','pass'] as $k)
        $_SESSION[$k]=$_POST[$k];
    header('Location: menu.php'); exit;
}
?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Instalación</title></head>
<body>
<h2>1) Configura MySQL</h2>
<form method="post">
Host:   <input name="host"  value="localhost"><br>
Puerto: <input name="port"  value="3306"><br>
Base:   <input name="db"    value="contable"><br>
Usuario:<input name="user"  value="root"><br>
Clave:  <input name="pass"  type="password"><br>
<button type="submit">Conectar</button>
</form></body></html>
