 <?php  
$mititulo="Grupo tres";

require "tpgrupo3.php"; 
$primervariable = bienvenida(); 
$nombre = estudiantes(); 
$direcciones = datospersonales(); ?>

  <!DOCTYPE  html>
  <html>
  <head>
  	<meta  charset="utf-8">
  	<meta  nombre="viewport"  content="ancho=ancho-dispositivo,  escala-inicial=1">
  	<title>  <?php  echo  $titulo  ?>  </title>
  </head>
  <body>
  <?php 

//bucle for//
for ($i=1; $i <=3; $i++) {
echo  $i."<br>"; echo $nombre[$i] ."<br>". $direcciones[$i][1] ."<br>"; echo $direcciones[$i][2] ."<br>"."<br>"; }  
echo  $i; 


for ($i=1 ; $i < 3  ; $i++ ) { 

	echo $nombre[$i]."<br>";}

for ($x=1; $x < 2 ; $x++) { 

	echo $direcciones[$i][$x]."<br>";
}





   ?>
 

  </body>
  </html> 