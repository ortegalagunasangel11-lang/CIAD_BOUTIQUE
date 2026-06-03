<?php
session_start();
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>CIAD Boutique</title>
</head>

<body>

<h1>CIAD Boutique</h1>

<h3>Iguala de la Independencia, Guerrero</h3>

<?php

if(isset($_SESSION['usuario'])){
    echo "<h2>Bienvenido ".$_SESSION['usuario']."</h2>";
}else{
    echo "<a href='login.php'>Iniciar Sesión</a>";
}

?>

</body>
</html>