<?php
session_start();
?>
<form method="post">
Nombre:<input type="text" name="usuario" placeholder="ingresa el usuario"><br><br>
Tarea:<input type="text" name="tarea" placeholder="ingrese la tarea"><br><br>
<center><button type="submit">Agregar tarea</button></center>
</form>
<br>
<?php
if($_SERVER["REQUEST_METHOD"]==="POST"){
$_SESSION["user"]=$_POST["usuario"]??"invitado";
$_SESSION["tarea"][]= $_POST["tarea"]??null;
}
$usuario=$_SESSION["user"]??"invitado";
$tareas=$_SESSION["tarea"] ?? [];
$Cantidad=count($tareas);
echo"Bienvenido:\n".<br>. $usuario.<br>."\nTienes:\n".<br>.$Cantidad.<br>."\nTareas:\n".<br>;
if(!empty($tareas)){
foreach($tareas as $tarea){
echo"-".htmlspecialchars($tarea)."\n";
}
}else{
echo"no tienes tareas asignadas";
}
?>
