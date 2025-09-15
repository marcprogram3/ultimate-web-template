<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "<p class='text-red-600'>Correu invàlid.</p>";
        exit;
    }
    
    // Aquí integra amb un servei com Mailchimp (exemple: guarda en fitxer o envia correu)
    file_put_contents('subscribers.txt', $email . "\n", FILE_APPEND | LOCK_EX);
    
    echo "<p class='text-green-600'>Subscripció exitosa!</p>";
}
?>