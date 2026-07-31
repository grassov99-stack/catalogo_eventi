<?php
  // config/db-config.php — configurazione della connessione al database
  //
  // Questo file viene incluso da eventi.php, iscrivi.php e iscritti.php.
  // Isolato in una cartella dedicata per separare la configurazione
  // dal resto del codice del progetto.

  $db_host = "localhost";
  $db_user = "root";
  $db_password = "Valeriavaleria";              // ← INSERISCI QUI LA TUA PASSWORD DI ROOT
  $db_name = "catalogo_eventi";

  $conn = new mysqli($db_host, $db_user, $db_password, $db_name);

  if ($conn->connect_error) {
    die("Connessione al database fallita: " . $conn->connect_error);
  }
?>
