<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "rsi_travel";

// Connexion
$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Erreur de connexion : " . $conn->connect_error);
}

// L3afsa: i-guedd el-table automatic kenha mch mawjouda
$createTable = "CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50),
    prenom VARCHAR(50),
    telephone VARCHAR(20),
    email VARCHAR(100),
    message TEXT,
    date_envoi TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";
$conn->query($createTable);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $conn->real_escape_string($_POST['nom']);
    $prenom = $conn->real_escape_string($_POST['prenom']);
    $tel = $conn->real_escape_string($_POST['telephone']);
    $email = $conn->real_escape_string($_POST['email']);
    $msg = $conn->real_escape_string($_POST['message']);

    // Requete Insertion
    $sql = "INSERT INTO contacts (nom, prenom, telephone, email, message) 
            VALUES ('$nom', '$prenom', '$tel', '$email', '$msg')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Votre message a été envoyé avec succès ! Nous vous répondrons bientôt.');
                window.location.href='index.html';
              </script>";
    } else {
        echo "Erreur d'insertion : " . $conn->error;
    }
}

$conn->close();
?>