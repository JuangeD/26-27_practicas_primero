<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
$barra = [
    [
        "TEXTO" => "index",
        "ENLACE" => "./index.php"
    ],
    [
        "TEXTO" => "prueba bd",
    ]
];

// Datos básicos
$usuario = getenv("MYSQL_USER");
$contrasenia = getenv("MYSQL_PASSWORD");
$servidor = "localhost";
$basedatos = "practicas_primero"; //getenv("MYSQL_DATABASE");

$bd = mysqli_connect($servidor, $usuario, $contrasenia, $basedatos, 3307);


if($bd->connect_errno)
{
    paginaError("No se ha podido conectar");
    exit;
}

$bd->set_charset("utf8");

$consulta = mysqli_query($bd, "select * from personas");

$fila = mysqli_fetch_assoc($consulta);

//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("PASO PARAMETROs", $barra);
cuerpo();  //llamo a la vista
finCuerpo();
// **********************************************************

//vista
function cabecera() 
{
    ?>
    <!-- esto va en el head -->
    <?php
}

//vista
function cuerpo()
{
?>
    <br><br>

<?php


}