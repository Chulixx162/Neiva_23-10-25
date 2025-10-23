<?php
$contrasena="Clave1234";
// Solo para generar el hash UNA VEZ
echo password_hash($contrasena, PASSWORD_DEFAULT);
?>



contrasena de <?=$contrasena?>