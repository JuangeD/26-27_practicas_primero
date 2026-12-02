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
$sentSelect = "id_persona, nombre";
$sentFrom = "personas";
$sentWhere = "";
$sentOrder = "nombre";

// miro si hay filtrado
if(isset($_POST["f"]))
{
    $nombre = $_POST["nombre"]??"";

    if($nombre)
    {
        $sentWhere = "nombre regexp '.*$nombre.*'";
    }
}

// relleno la sentencia
$sentencia="SELECT $sentSelect ".
            "FROM $sentFrom ";

if($sentWhere)
    $sentencia.="WHERE $sentWhere ";

if($sentOrder)
    $sentencia .= "ORDER BY $sentOrder";

$consulta = mysqli_query($bd, $sentencia);

$filas = [];

while($fila = mysqli_fetch_assoc($consulta))
{
    $fila["enlace"]="<a href=\aplicacion/pruebas/prue_bd_abrir.php?id={$fila["id_persona"]}>".
                    "<img src='/imagenes/24x24/ver.png' alt='ver' />".
                    "</a>".
                    "<a href=\aplicacion/pruebas/prue_bd_modificar.php?id={$fila["id_persona"]}>".
                    "<img src='/imagenes/24x24/modificar.png' alt='ver' />".
                    "</a>";

    $filas[] = $fila;
}

//dibuja la plantilla de la vista
inicioCabecera("Mi aplicacion");
cabecera();
finCabecera();
inicioCuerpo("PRUEBA BD", $barra);
cuerpo($filas);  //llamo a la vista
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
function cuerpo(array $filas)
{
?>
    <br><br>
    Criterios de filtrado <br>
    <form method="post">
        nombre: <input type="text" name="nombre"><br>
        <input type="submit" value="Filtrar" name="f" class="boton">
    </form>
    <table>
        <thead>
            <tr>
                <th>nombre</th>
                <th>operaciones</th>
            </tr>
        </thead>
        <tbody>
<?php
        foreach($filas as $fila)
        {
            echo "<tr>";
            echo "<td>{$fila["nombre"]}</td>";
            echo "<td>{$fila["enlace"]}</td>";
            echo "</tr>".PHP_EOL;
        }

?>
        </tbody>
    </table>
<?php
}