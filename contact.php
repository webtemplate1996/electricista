<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Recoger y sanitizar datos
    $name = htmlspecialchars(strip_tags(trim($_POST['name'])));
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $phone = htmlspecialchars(strip_tags(trim($_POST['phone'])));
    $service = htmlspecialchars(strip_tags(trim($_POST['service'])));
    $message = htmlspecialchars(strip_tags(trim($_POST['message'])));

    // Validar campos obligatorios
    if (empty($name) || empty($email) || empty($phone) || empty($message)) {
        header("Location: index.html?error=empty");
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        header("Location: index.html?error=email");
        exit;
    }

    // Configurar destinatario y asunto
    $to = "info@electricistaprofesional.com"; // Cambia por tu correo
    $subject = "Nuevo mensaje desde la web - Electricista";

    // Construir cuerpo del mensaje
    $body = "Has recibido un nuevo mensaje desde el formulario de contacto:\n\n";
    $body .= "Nombre: $name\n";
    $body .= "Email: $email\n";
    $body .= "Teléfono: $phone\n";
    $body .= "Servicio: $service\n";
    $body .= "Mensaje:\n$message\n";

    // Cabeceras
    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Enviar correo
    if (mail($to, $subject, $body, $headers)) {
        header("Location: index.html?success=1");
    } else {
        header("Location: index.html?error=mail");
    }
} else {
    // Si se accede directamente al script, redirigir
    header("Location: index.html");
}
?>