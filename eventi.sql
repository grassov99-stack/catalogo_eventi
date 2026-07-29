-- eventi.sql
-- Database di esempio per l'esercitazione finale del Modulo A
-- Importare tramite MySQL Workbench: Server > Data Import > Import from Self-Contained File

CREATE DATABASE IF NOT EXISTS catalogo_eventi;
USE catalogo_eventi;

-- ─── TABELLA EVENTI ──────────────────────────────────────
CREATE TABLE IF NOT EXISTS eventi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  data_evento DATE NOT NULL,
  luogo VARCHAR(150) NOT NULL,
  posti_disponibili INT NOT NULL
);

INSERT INTO eventi (nome, data_evento, luogo, posti_disponibili) VALUES
('Serata di poesia contemporanea', '2026-09-12', 'Biblioteca Comunale', 40),
('Mostra fotografica: Volti della città', '2026-09-20', 'Sala Espositiva Centrale', 60),
('Concerto acustico al tramonto', '2026-10-03', 'Giardino delle Rose', 80),
('Laboratorio di scrittura creativa', '2026-10-15', 'Centro Culturale Aurora', 25),
('Proiezione cinema d''essai', '2026-10-28', 'Teatro Comunale', 100);

-- ─── TABELLA ISCRIZIONI ──────────────────────────────────
-- Viene popolata dagli studenti tramite il form di iscrizione.php
CREATE TABLE IF NOT EXISTS iscrizioni (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nome VARCHAR(150) NOT NULL,
  email VARCHAR(150) NOT NULL,
  evento_id INT NOT NULL,
  data_iscrizione DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (evento_id) REFERENCES eventi(id)
);
