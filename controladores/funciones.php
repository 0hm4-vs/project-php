<?php
//trabajando con sesiones
session_start();
// helpers
function mostrar($valor){
    echo '<pre>';
    var_dump($valor);
    echo '</pre>';
    exit();
}
//Llamados necesarios para poder enviar los correos
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

require 'librerias/PHPMailer-master/src/Exception.php';
require 'librerias/PHPMailer-master/src/PHPMailer.php';
require 'librerias/PHPMailer-master/src/SMTP.php';

// función de conexión a la base de datos
function conexion($host,$baseDatos, $usuario,$password) {
    try {
        $bd = new PDO("mysql:host=$host;dbname=$baseDatos", $usuario, $password); 
        return $bd;
    } catch (PDOException $e) {
        echo "¡Ha ocurrido un Error!: " . $e->getMessage() . "<br/>";
        exit;
    }
}
//funcion para poder listar a los clientes
function listar_users($bd,$tabla){
    //armar la consulta
    $sql = "select * from $tabla";
    //preparar la consulta
    $query = $bd ->prepare($sql);
    //ejecutar la consulta
    $query -> execute();
    //traer los datos de la consulta
    $user = $query->fetchAll(PDO::FETCH_ASSOC);
    //var_dump($clientes);
    //exit;
    return $user;
}

function armarLaImagen($imagen) {
    $nombreOriginal = $imagen['name'];
    $ext = pathinfo($nombreOriginal, PATHINFO_EXTENSION);
    $archivoOrigen = $imagen['tmp_name'];
    $nombreArchivo = uniqid('plato-') . '.' . $ext;
    $ruta = dirname(__DIR__) . '/imagenes/';
    $archivoDestino = $ruta . $nombreArchivo;
    move_uploaded_file($archivoOrigen, $archivoDestino);
    return $nombreArchivo;
}

// función para registrar un plato en la tabla dishes
function guardar_plato($bd, $tabla, $datos, $imagen){
    $nombre = $datos['nombre'];
    $descripcion = $datos['descripcion'];
    $precio = $datos['precio'];
    $descuento = $datos['descuento'];
    // Validación adicional para precio dentro de la función de guardado
    if ($precio < 30 || $precio > 190) {
        return "El precio debe estar entre 30 y 190 soles.";
    }
    $nombreImagen = armarLaImagen(['imagen' => $imagen]);
    $sql = "INSERT INTO $tabla (nombre, descripcion, precio, descuento, imagen)
            VALUES (:nombre, :descripcion, :precio, :descuento, :imagen)";
    $query = $bd->prepare($sql);
    $query->bindValue(":nombre", $nombre);
    $query->bindValue(":descripcion", $descripcion);
    $query->bindValue(":precio", $precio);
    $query->bindValue(":descuento", $descuento);
    $query->bindValue(":imagen", $nombreImagen);
    $query->execute();

    return true;
}
function validarPlato($datos, $imagen) {
    $errores = [];
    $nombre = trim($datos['nombre'] ?? '');
    $descripcion = trim($datos['descripcion'] ?? '');
    $precio = trim($datos['precio'] ?? '');
    $descuento = trim($datos['descuento'] ?? '');
    // Validar nombre
    if ($nombre === '') {
        $errores['nombre'] = 'El campo nombre no puede estar vacío';
    }
    // Validar descripción
    if ($descripcion === '') {
        $errores['descripcion'] = 'El campo descripción no puede estar vacío';
    }
    // Validar precio
    if ($precio === '') {
        $errores['precio'] = 'El campo precio es obligatorio';
    } elseif (!is_numeric($precio)) {
        $errores['precio'] = 'El precio debe ser un número';
    } elseif ($precio < 30 || $precio > 190) {
        $errores['precio'] = 'El precio debe estar entre 30 y 190 soles';
    }
    // Validar descuento
    if($descuento === ''){
        $errores['descuento'] = 'Debes seleccionar un descuento';
    } 
    // Validar imagen
    if ($imagen['error'] === 4) {
        $errores['imagen'] = 'Debes subir una imagen del plato';
    } elseif (!in_array($imagen['type'], ['image/jpeg', 'image/png', 'image/jpg'])) {
        $errores['imagen'] = 'La imagen debe ser JPG o PNG';
    }
    return $errores;
}

function validarUser($datos){
    $errores = [];
    $nombre = trim($datos['nombre']);
    $apellido = trim($datos['apellido']);
    $email = trim($datos['email']);
    $password = trim($datos['password']);
    $confirm_password = trim($datos['confirm_password']);
    //validar nombre
    if($nombre === ''){
        $errores['nombre'] = 'El campo nombre es obligatorio';
    } else if(strlen($nombre) > 30){
        $errores['nombre'] = 'El nombre no debe exceder los 30 caracteres';
    }
    //validar apellido
    if ($apellido === ''){
        $errores['apellido'] = 'El campo apellido es obligatorio';
    } elseif (strlen($apellido) > 30) {
        $errores['apellido'] = 'El apellido no debe exceder los 30 caracteres';
    }
    //validar email
    if ($email === '') {
        $errores['email'] = 'El correo es obligatorio.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores['email'] = 'El correo no es válido.';
    }
    // validar contraseña
    if($password === ''){
        $errores['password'] = 'es obligatorio completar el campo contraseña';
    } elseif(strlen($password) < 8){
        $errores['password'] = 'la contraseña debe tener al menos 8 caracteres';
    }
    //validar confirmar_password
    if($confirm_password === ''){
        $errores['confirm_password'] = 'debes confirmar la contraseña';
    } elseif ($password !== $confirm_password ){
        $errores['confirm_password'] = 'las contraseñas no coinciden';
    }
    return $errores;
}

function guardar_user($bd, $tabla, $datos){
    $nombre = $datos['nombre'];
    $apellido = $datos['apellido'];
    $email = $datos['email'];
    $password = password_hash($datos['password'], PASSWORD_DEFAULT);
    $perfil = 1;
    $sql = "insert into $tabla (nombre,apellido,email,password,perfil) values (:nombre,:apellido,:email,:password,:perfil)";
    $query = $bd->prepare($sql);
    $query->bindValue(":nombre", $nombre);
    $query->bindValue(":apellido", $apellido);
    $query->bindValue(":email", $email);
    $query->bindValue(":password", $password);
    $query->bindValue(":perfil", $perfil);
    $query->execute();
}


function validarIniciarSesion($datos){
    $email = trim($datos['email']);
    $password = trim($datos['password']);
    // mostrar($datos);
    $errores = [];
    // mostrar(filter_var($email, FILTER_VALIDATE_EMAIL));
    if($email === ''){
        $errores['email'] = 'Datos inválidos - El email está vacio';
    }else if(filter_var($email, FILTER_VALIDATE_EMAIL)=== false){
        $errores['email'] = 'Datos inválidos - Email inválido';
    } 
    if($password === ''){
        $errores['password'] = 'Datos inválidos - Password vacio';
    }else if(strlen($password) < 8){
        $errores['password'] = 'Datos inválidos - Password menor de 8 digitos';
    }
    return $errores;
}
function buscarPorEmail($bd,$tabla,$email){
  // Armar la consulta
  $sql = "select * from $tabla where email = :email";
  // Preparar la consulta
  $query = $bd->prepare($sql);
  $query->bindValue(':email', $email);
  // Ejecutar la consulta
  $query->execute();
  // Traer los datos de la consulta
  $cliente = $query->fetch(PDO::FETCH_ASSOC);
  // mostrar($cliente);
  return $cliente;   
}
function setUser($datos){
    // mostrar($datos);
    $_SESSION['nombre'] = $datos['nombre'];
    $_SESSION['apellido'] = $datos['apellido'];
    $_SESSION['email'] = $datos['email'];
    $_SESSION['perfil'] = $datos['perfil'];
}
//funcion para poder enviar correo
function enviarCorreo($user,$mensaje){
// mostrar($cliente);
$email = $user['email'];
$nombreCompleto = $user['nombre'].' '.$user['apellido'];    
//Load Composer's autoloader (created by composer, not included with PHPMailer)
// require 'vendor/autoload.php';

//Create an instance; passing `true` enables exceptions
$mail = new PHPMailer(true);

try {
    //Server settings
    // $mail->SMTPDebug = SMTP::DEBUG_SERVER;
    // Desabilitando el debug
    $mail->SMTPDebug = 0;                      //Enable verbose debug output
    $mail->isSMTP();                                            //Send using SMTP
    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
    $mail->Username   = 'omar.vargas26sv@gmail.com';                     //SMTP username
    $mail->Password   = 'racseolsyqlsgcng';                               //SMTP password
    // $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    // $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`
    $mail->Port       = 587;
    //Recipients
    $mail->setFrom('omar.vargas26sv@gmail.com', 'Omar Vargas');
    $mail->addAddress($email, $nombreCompleto);     //Add a recipient
    // $mail->addAddress('ellen@example.com');               //Name is optional
    // $mail->addReplyTo('info@example.com', 'Information');
    // $mail->addCC('cc@example.com');
    // $mail->addBCC('bcc@example.com');

    //Attachments
    // $mail->addAttachment('/var/tmp/file.tar.gz');         //Add attachments
    // $mail->addAttachment('/tmp/image.jpg', 'new.jpg');    //Optional name

    //Content
    $mail->isHTML(true);                                  //Set email format to HTML
    $mail->Subject = 'Saludos Cordiales';
    $mail->Body    = 
    "
            <h1>Hola, $nombreCompleto</h1>
            <p>$mensaje</p>
            <br>
            <h4>Gracias por confiar en Sabor Criollo 🍽️</h4>
        ";
    // $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

    $mail->send();
    echo 'Correo enviado de forma satisfactoria';
} catch (Exception $e) {
    echo "Ha ocurrido un error: {$mail->ErrorInfo}";
}
}

