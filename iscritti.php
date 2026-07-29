<?php
  // iscritti.php — mostra l'elenco delle iscrizioni ricevute
  // Utile per verificare che il form di iscrizione.html funzioni correttamente.

  include "config/db-config.php";

  $query = "SELECT iscrizioni.nome, iscrizioni.email, iscrizioni.data_iscrizione, eventi.nome AS evento_nome
            FROM iscrizioni
            JOIN eventi ON iscrizioni.evento_id = eventi.id
            ORDER BY iscrizioni.data_iscrizione DESC";
  $risultato = $conn->query($query);
?>
<!DOCTYPE html>
<html lang="it">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Iscritti — Catalogo Eventi</title>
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
      <h2>Elenco iscritti</h2>

      <?php if ($risultato && $risultato->num_rows > 0): ?>

        <p><span class="badge"><?php echo $risultato->num_rows; ?> iscrizioni registrate</span></p>

        <table>
          <thead>
            <tr>
              <th>Nome</th>
              <th>Email</th>
              <th>Evento</th>
              <th>Data iscrizione</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($riga = $risultato->fetch_assoc()): ?>
              <tr>
                <td><?php echo htmlspecialchars($riga["nome"]); ?></td>
                <td><?php echo htmlspecialchars($riga["email"]); ?></td>
                <td><?php echo htmlspecialchars($riga["evento_nome"]); ?></td>
                <td><?php echo date("d/m/Y H:i", strtotime($riga["data_iscrizione"])); ?></td>
              </tr>
            <?php endwhile; ?>
          </tbody>
        </table>

      <?php else: ?>
        <p>Nessuna iscrizione ancora registrata. Compila il modulo di iscrizione per vedere il tuo nome comparire qui.</p>
      <?php endif; ?>

    </main>

    <footer class="site-footer">
      <p>Catalogo Eventi — Esercitazione finale Modulo A</p>
    </footer>

  </body>
</html>
<?php $conn->close(); ?>
