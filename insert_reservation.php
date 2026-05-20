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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $destination = $conn->real_escape_string($_POST['destination']);
    $date_departure = $conn->real_escape_string($_POST['departure_date']);
    $nom = $conn->real_escape_string($_POST['full_name']);
    $email = $conn->real_escape_string($_POST['email']);
    $personnes = intval($_POST['number_persons']);

    // Requete SQL: el-wa9t mte3 el-envoi (date_envoi) mch yji automatic mel-base kima t-fehmna
    $sql = "INSERT INTO reservations (destination, date_depart, nom_complet, email, nbr_personnes) 
            VALUES ('$destination', '$date_departure', '$nom', '$email', '$personnes')";

    if ($conn->query($sql) === TRUE) {
        echo "<script>
                alert('Félicitations ! Votre réservation a été enregistrée avec succès.');
                window.location.href='index.html';
              </script>";
    } else {
        echo "Erreur d'insertion : " . $conn->error;
    }
}

$conn->close();
?>