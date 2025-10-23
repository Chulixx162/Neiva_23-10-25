<?php 
function registrar($conn, $data) {
    $tipo_identificacion = $data['tipo_identificacion'];
    $numero_identificacion = $data['numero_identificacion'];
    $nombre = $data['nombre'];
    $email = $data['correo'];
    $telefono = $data['celular'];
    $intereses = $data['intereses'];
    $password = password_hash($data['password'], PASSWORD_BCRYPT);
    $rol = $data['rol']=='' ? 'usuaria' : $data['rol'];


    $sql = "INSERT INTO usuarias (tipo_identificacion, numero_identificacion, nombre_completo, correo, celular, intereses, password_hash, rol) 
            VALUES ('$tipo_identificacion', '$numero_identificacion', '$nombre', '$email', '$telefono', '$intereses', '$password', '$rol' )";

    if (mysqli_query($conn, $sql)) {
        header("Location: ../vista/registrar.php?exito=1");
        exit();
    } else {
        header("Location: ../vista/registrar.php?error=1");
        exit();
    }
}
function login($conn, $data){
    $email = $data['correo'];
    $password = $data['password'];

    $sql = "SELECT * FROM usuarias WHERE correo='$email'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        if (password_verify($password, $row['password_hash'])) {
            session_start();
            $_SESSION['usuaria_id'] = $row['id'];
            $_SESSION['usuaria_nombre'] = $row['nombre_completo'];
            $_SESSION['usuaria_rol'] = $row['rol'];
            header("Location: ../vista/general/perfil.php");
            exit();
        } else {
            header("Location: ../vista/login.php?error=1");
            exit();
        }
    } else {
        header("Location: ../vista/login.php?no=1");
        exit();
    }
}
function salir(){
    session_start();
    session_unset();
    session_destroy();
    header("Location: ../vista/login.php");
    exit();
}
?>