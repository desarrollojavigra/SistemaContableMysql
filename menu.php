<?php session_start(); $m=['poa'=>'POA','presupuestos'=>'Presupuestos','contabilidad'=>'Contabilidad','cargos_cuenta'=>'Cargos de Cuenta','tesoreria'=>'Tesorería','activos_fijos'=>'Activos Fijos','contrataciones'=>'Contrataciones','cartera'=>'Cartera Aportes/Préstamos','rrhh'=>'Recursos Humanos','ayuda'=>'Ayuda']; ?>
<!doctype html><html lang="es"><head><meta charset="utf-8"><title>Menú</title></head>
<body><h1>Menú Principal</h1><ul><?php foreach($m as $c=>$t) echo "<li><a href='modulos/$c/'>$t</a></li>"; ?></ul></body></html>
