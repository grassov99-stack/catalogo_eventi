<?php
  // eventi.php — legge e mostra gli eventi disponibili dal database
  //
  // Per eseguire: php -S localhost:8000
  // Poi aprire: http://localhost:8000/eventi.php

  include "config/db-config.php";

  $query = "SELECT id, nome, data_evento, luogo, posti_disponibili FROM eventi ORDER BY data_evento ASC";
  $risultato = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="it">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Eventi — Catalogo Eventi</title>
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
      <h2>I nostri eventi</h2>

      <?php if ($risultato && $risultato->num_rows > 0): ?>

        <?php while ($evento = $risultato->fetch_assoc()): ?>
          <div class="event-card">
            <h3><?php echo htmlspecialchars($evento["nome"]); ?></h3>
            <p><strong>Data:</strong> <?php echo date("d/m/Y", strtotime($evento["data_evento"])); ?></p>
            <p><strong>Luogo:</strong> <?php echo htmlspecialchars($evento["luogo"]); ?></p>
            <p><strong>Posti disponibili:</strong> <?php echo $evento["posti_disponibili"]; ?></p>
          </div>
        <?php endwhile; ?>

      <?php else: ?>
        <p>Nessun evento disponibile al momento.</p>
      <?php endif; ?>

      <a href="iscrizione.html" class="btn">Iscriviti a un evento</a>
    </main>

    <footer class="site-footer">
      <p>Catalogo Eventi — Esercitazione finale Modulo A</p>
    </footer>

  </body>
</html>
<?php $conn->close(); ?>
