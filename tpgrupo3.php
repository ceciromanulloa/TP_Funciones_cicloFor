<?php 
$mititulo="Grupo tres";

function bienvenida()
{$primervariable="Hola profe somos el grupo 3";
return $primervariable;} 
$primervariable = bienvenida();

function estudiantes()
{$nombre = array();
$nombre[1] = "Cecilia";
$nombre[2] = "Maestropc";
$nombre[3] = "Yessica";
return $nombre;}
$nombre = estudiantes();

function datospersonales()
{$direccion = array();
$direccion[1][1] = "Calle 110 A";
$direccion[1][2] = "Berazategui";
$direccion[2][1] = "Humberto primo";
$direccion[2][2] = "Avellaneda";
$direccion[3][1] = "Alem";
$direccion[3][2] = "CABA";
return $direccion;}
$direcciones = datospersonales();
?>

  <!DOCTYPE  html>
  <html>
  <head>
  	<meta  charset="utf-8">
  	<meta  name="viewport"  content="width=device-width,  initial-scale=1">
  	<title><?php  echo  $mititulo;  ?></title>
  </head>
  <body>
<?php 
echo "<h1>".bienvenida()."</h1>"; ?>

<br>

<?php echo "<h2>". $nombre[1] .", " . $nombre[2] .", " . $nombre[3] . "</h2>";?>

<br>

<?php 
for ($i=1; $i <=3; $i++) {
echo  $i."<br>"; echo $nombre[$i] ."<br>". $direcciones[$i][1] ."<br>"; echo $direcciones[$i][2] ."<br>"."<br>"; }  
echo  $i; 
?>

 </body>
 </html>

