<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = filter_var(trim($_POST['name']), FILTER_SANITIZE_STRING);
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    $message = filter_var(trim($_POST['message']), FILTER_SANITIZE_STRING);
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p class='text-red-600'>Correu invàlid.</p>";
        exit;
    }
    
    // Anti-spam bàsic: comprova si és humà (pots afegir CAPTCHA)
    if (empty($name) || empty($message)) {
        echo "<p class='text-red-600'>Camps requerits.</p>";
        exit;
    }
    
    $to = "your-email@example.com"; // Canvia-ho
    $subject = "Contacte de $name";
    $body = "Nom: $name\nEmail: $email\nMissatge: $message";
    $headers = "From: $email\r\nReply-To: $email\r\nX-Mailer: PHP/" . phpversion();

    if (mail($to, $subject, $body, $headers)) {
        echo "<p class='text-green-600'>Missatge enviat! Gràcies.</p>";
    } else {
        echo "<p class='text-red-600'>Error. Torna a provar.</p>";
    }
}
?>