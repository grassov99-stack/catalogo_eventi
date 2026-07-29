<?php
  // iscrivi.php — riceve i dati dal form di iscrizione.html e li inserisce
  // nella tabella iscrizioni.
  //
  // Questo file viene richiamato automaticamente quando il form viene inviato
  // (impostare action="iscrivi.php" e method="POST" sul tag <form>).
  //
  // I campi del form devono avere questi attributi "name" esatti:
  //   name="nome"      → nome dell'iscritto
  //   name="email"     → email dell'iscritto
  //   name="evento_id" → id dell'evento scelto (da un tag <select>)

  include "db-config/db-config.php";

  // Legge i dati inviati dal form
  $nome = $_POST["nome"] ?? "";
  $email = $_POST["email"] ?? "";
  $evento_id = $_POST["evento_id"] ?? "";

  $errore = "";

  if (empty($nome) || empty($email) || empty($evento_id)) {
    $errore = "Tutti i campi sono obbligatori.";
  } else {
    // Inserimento sicuro con prepared statement
    $stmt = $conn->prepare("INSERT INTO iscrizioni (nome, email, evento_id) VALUES (?, ?, ?)");
    $stmt->bind_param("ssi", $nome, $email, $evento_id);

    if (!$stmt->execute()) {
      $errore = "Errore durante il salvataggio: " . $stmt->error;
    }
    $stmt->close();
  }

  $conn->close();
?>
<!DOCTYPE html>
<html lang="it">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Iscrizione — Catalogo Eventi</title>
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body>

    <header class="site-header">
      <h1>Catalogo Eventi</h1>
      <nav>
        <ul>
          <li><a href="index.html">Home</a></li>
          <li><a href="chi-siamo.html">Chi siamo</a></li>
          <li><a href="eventi.php">Eventi</a></li>
          <li><a href="iscrizione.html">Iscriviti</a></li>
        </ul>
      </nav>
    </header>

    <main class="site-main">

      <?php if ($errore): ?>
        <h2>Si è verificato un problema</h2>
        <p><?php echo htmlspecialchars($errore); ?></p>
        <a href="iscrizione.html" class="btn">Torna al modulo</a>
      <?php else: ?>
        <h2>Iscrizione ricevuta</h2>
        <p>Grazie <strong><?php echo htmlspecialchars($nome); ?></strong>, la tua iscrizione è stata registrata correttamente.</p>
        <a href="iscritti.php" class="btn">Vedi elenco iscritti</a>
      <?php endif; ?>

    </main>

    <footer class="site-footer">
      <p>Catalogo Eventi — Esercitazione finale Modulo A</p>
    </footer>

  </body>
</html>
