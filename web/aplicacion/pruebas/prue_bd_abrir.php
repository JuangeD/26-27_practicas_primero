<?php
include_once(dirname(__FILE__) . "/../../cabecera.php");
//controlador
mysqli_report(MYSQLI_REPORT_OFF);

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
$servidor = getenv("MYSQL_SERVIDOR");
$basedatos = getenv("MYSQL_DATABASE");

$bd = mysqli_connect($servidor, $usuario, $contrasenia, $basedatos);


if($bd->connect_errno)
{
    paginaError("No se ha podido conectar");
    exit;
}

$bd->set_charset("utf8");

// Generar la consulta para una tabla
$sentSelect = "*";
$sentFrom = "personas";
$sentWhere = "";
$sentOrder = "nombre";

$id=intval($_REQUEST["id"])??-1;

if($id==-1)
{
    paginaError("No se ha indicado la persona");
    exit();
}

// verifico que existe el usuario
$sentencia = "select * from personas where id_persona=$id";
$consulta = mysqli_query($bd, $sentencia);

if(!$consulta)
{
    paginaError("Se ha producido un error en base de datos");
    exit();
}

// obtener la fila
$fila = $consulta->fetch_assoc();

// generar la consulta para una tabla
if(!$fila)
{
    paginaError("No se encuentra la persona");
    exit();
}


// valores iniciales para la consulta


//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("PRUEBA BD ABRIR", $barra);
cuerpo($fila);  //llamo a la vista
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
function cuerpo(array $fila)
{
?>
    <br><br>
    PERSONA <br>
    NOMBRE: <?= htmlspecialchars($fila["nombre"]) ?>
<?php
}