<?php
 $conn = new PDO('mysql:host=localhost;dbname=;charset=UTF-8', 'root', '');

    try {
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    } catch (PDOException $e) {
        echo "Échec de la connexion : " . $e->getMessage();
    }
?>