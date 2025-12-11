SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cathome`
--
CREATE DATABASE IF NOT EXISTS `cathome` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `cathome`;

-- --------------------------------------------------------

--
-- Struttura della tabella `utente`
-- Contiene sia utenti 'user' che 'admin'.
--

CREATE TABLE `utente` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(30) NOT NULL,
  `nome` varchar(50) NOT NULL,
  `cognome` varchar(50) NOT NULL,
  `data_nascita` DATE DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ruolo` enum('user','admin') NOT NULL DEFAULT 'user',
  `telefono` varchar(20) DEFAULT NULL,
  `cf` varchar(16) DEFAULT NULL,
  `num_famiglia` TINYINT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `cf` (`cf`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struttura della tabella `annuncio_gatto`
-- Gestione delle schede dei gatti e tracciamento dell'admin inseritore.
--

CREATE TABLE `annuncio_gatto` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `nome` varchar(50) NOT NULL,
  `razza` enum('Europeo', 'Siamese', 'Persiano', 'Maine Coon', 'Siberiano', 'Meticcio', 'Altro', 'Sconosciuta') NOT NULL DEFAULT 'Sconosciuta',
  `sesso` enum('M','F') NOT NULL,
  `data_nascita` date NOT NULL,
  `manto` enum('Multicolore', 'Nero', 'Rosso', 'Bianco', 'Marrone', 'Tigrato') DEFAULT NULL,
  `pelo` enum('Corto', 'Medio', 'Lungo') DEFAULT NULL,
  `occhi` enum('Verdi', 'Blu', 'Gialli', 'Ambra', 'Arancio', 'Marrone', 'Eterocromatici') DEFAULT NULL,
  `taglia` enum('Piccola', 'Media', 'Grande') DEFAULT NULL,
  `descrizione` text NOT NULL,
  `status` enum('disponibile','non disponibile','adottato') DEFAULT 'disponibile',
  `id_utente_inseritore` int unsigned DEFAULT NULL,
  `data_creazione` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_modifica` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_utente_inseritore` (`id_utente_inseritore`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struttura della tabella `foto`
-- Galleria immagini per ogni annuncio.
--

CREATE TABLE `foto` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `id_annuncio` int unsigned NOT NULL,
  `path` varchar(255) DEFAULT 'img/gatti/default.jpg',
  `alt_text` varchar(100) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_annuncio` (`id_annuncio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struttura della tabella `richiesta_adozione`
-- Collega Utenti e Gatti, include lo storico di gestione dell'admin.
--

CREATE TABLE `richiesta_adozione` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `id_utente` int unsigned NOT NULL,
  `id_annuncio` int unsigned NOT NULL,
  `id_admin_gestore` int unsigned DEFAULT NULL,
  `disabilita_patologie` text DEFAULT NULL,
  `allergia` enum('Sì', 'No') DEFAULT NULL,
  `desiderio` text DEFAULT NULL,
  `animali_passati` text DEFAULT NULL,
  `veterinario` enum('Sì', 'No') DEFAULT NULL,
  `messaggio` text DEFAULT NULL,
  `status` enum('pendente','accettata','rifiutata') DEFAULT 'pendente',
  `data_creazione` timestamp NOT NULL DEFAULT current_timestamp(),
  `data_modifica` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id_utente` (`id_utente`),
  KEY `id_annuncio` (`id_annuncio`),
  KEY `id_admin_gestore` (`id_admin_gestore`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Limiti per le tabelle scaricate (Foreign Keys)
--

--
-- Limiti per la tabella `annuncio_gatto`
--
ALTER TABLE `annuncio_gatto`
  ADD CONSTRAINT `annuncio_gatto_ibfk_1` FOREIGN KEY (`id_utente_inseritore`) REFERENCES `utente` (`id`) ON DELETE SET NULL;

--
-- Limiti per la tabella `foto`
--
ALTER TABLE `foto`
  ADD CONSTRAINT `foto_ibfk_1` FOREIGN KEY (`id_annuncio`) REFERENCES `annuncio_gatto` (`id`) ON DELETE CASCADE;

--
-- Limiti per la tabella `richiesta_adozione`
--
ALTER TABLE `richiesta_adozione`
  ADD CONSTRAINT `richiesta_adozione_ibfk_1` FOREIGN KEY (`id_utente`) REFERENCES `utente` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `richiesta_adozione_ibfk_2` FOREIGN KEY (`id_annuncio`) REFERENCES `annuncio_gatto` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `richiesta_adozione_ibfk_3` FOREIGN KEY (`id_admin_gestore`) REFERENCES `utente` (`id`) ON DELETE SET NULL;

-- --------------------------------------------------------

--
-- Popolamento della tabella `utente` (Password hashate con Argon2ID)
-- Password 'admin' per gli admin, 'user' per gli utenti.
--

-- Hash di 'admin': $argon2id$v=19$m=65536,t=4,p=1$hV0sF0s7M9W4I1p5jY5n2g$Q9fNl1D4X2E6S9oP0Z7p9Q
-- Hash di 'user': $argon2id$v=19$m=65536,t=4,p=1$lO2b3e5r1k7v2w8x9z0a4b$H5c7j8k9l0m1n2o3p4q5r6s
INSERT INTO `utente` (`username`, `nome`, `cognome`, `email`, `password`, `ruolo`, `data_nascita`, `telefono`, `cf`, `num_famiglia`) VALUES
-- utenti admin
('admin', 'Ciro', 'Esposito', 'ciro.admin@gattile.it', '$argon2id$v=19$m=65536,t=4,p=1$hV0sF0s7M9W4I1p5jY5n2g$Q9fNl1D4X2E6S9oP0Z7p9Q', 'admin', '1985-05-10', '+39 333 1111111', 'ESPCRI85E10F205X', 2),
('admin2', 'Donald', 'Trump', 'donald.admin@gattile.it', '$argon2id$v=19$m=65536,t=4,p=1$hV0sF0s7M9W4I1p5jY5n2g$Q9fNl1D4X2E6S9oP0Z7p9Q', 'admin', '1946-06-14', '+1 202 5550100', 'TRMPDNL46H14Z404A', 1),

-- utenti semplici
('user', 'Mario', 'Rossi', 'mario.rossi@gmail.it', '$argon2id$v=19$m=65536,t=4,p=1$lO2b3e5r1k7v2w8x9z0a4b$H5c7j8k9l0m1n2o3p4q5r6s', 'user', '1990-01-20', '+39 347 1234567', 'RSSMRA90A20L781K', 4),
('user2', 'Luca', 'Verdi', 'luca.verdi@gmail.it', '$argon2id$v=19$m=65536,t=4,p=1$lO2b3e5r1k7v2w8x9z0a4b$H5c7j8k9l0m1n2o3p4q5r6s', 'user', '1975-11-05', '+39 02 9876543', 'VRDLCA75S05F205X', 2),
('Gioggia', 'Gioggia', 'Melowi', 'gioggia.melowi@gmail.it', '$argon2id$v=19$m=65536,t=4,p=1$lO2b3e5r1k7v2w8x9z0a4b$H5c7j8k9l0m1n2o3p4q5r6s', 'user', '1977-03-15', '+39 339 9876543', 'MLWGGI77C55F205X', 3),
('Bettino', 'Bettino', 'Craxi', 'bettino.craxi@gmail.it', '$argon2id$v=19$m=65536,t=4,p=1$lO2b3e5r1k7v2w8x9z0a4b$H5c7j8k9l0m1n2o3p4q5r6s', 'user', '1934-02-24', '+41 79 1112233', 'CRXBTN34B24Z133A', 1);


--
-- Popolamento della tabella `annuncio_gatto`
--

INSERT INTO `annuncio_gatto` (`nome`, `razza`, `sesso`, `data_nascita`, `manto`, `pelo`, `occhi`, `taglia`, `descrizione`, `status`, `id_utente_inseritore`) VALUES
-- Gatte Femmine (ID 1-4)
('Lasagna', 'Meticcio', 'F', '2020-05-20', 'Rosso', 'Corto', 'Arancio', 'Media', 'Dolcissima gatta rossa in cerca di una casa tranquilla.', 'disponibile', 1),
('Scoreggia', 'Persiano', 'F', '2022-01-15', 'Multicolore', 'Lungo', 'Gialli', 'Piccola', 'Piccola persiana molto riservata, ideale per persone pazienti.', 'disponibile', 1),
('Bing Chilling', 'Siamese', 'F', '2023-08-01', 'Bianco', 'Corto', 'Blu', 'Media', 'Energica e giocherellona, ama saltare e arrampicarsi.', 'disponibile', 1),
('Ciuppa', 'Meticcio', 'F', '2019-11-11', 'Tigrato', 'Medio', 'Verdi', 'Media', 'Gatta indipendente ma affettuosa, cerca adozione singola.', 'non disponibile', 1), -- Status 'non disponibile'

-- Gatti Maschi (ID 5-10)
('Godzilla', 'Maine Coon', 'M', '2018-03-01', 'Marrone', 'Lungo', 'Ambra', 'Grande', 'Grande e maestoso, ma dal cuore tenero. Richiede spazio.', 'disponibile', 1),
('Maurizio Costanzo', 'Europeo', 'M', '2016-07-25', 'Nero', 'Corto', 'Gialli', 'Media', 'Gatto nero di casa, tranquillo, cerca compagnia adulta.', 'disponibile', 1),
('Pippo', 'Meticcio', 'M', '2024-02-05', 'Rosso', 'Corto', 'Eterocromatici', 'Piccola', 'Cucciolo giocherellone, si adatta facilmente. Occhi di colore diverso.', 'disponibile', 1),
('Gerry Scotti', 'Siberiano', 'M', '2017-09-10', 'Tigrato', 'Lungo', 'Verdi', 'Grande', 'Gatto molto grande, adatto a famiglie con bambini. Amichevole.', 'disponibile', 1),
('Schettino', 'Meticcio', 'M', '2021-04-04', 'Multicolore', 'Corto', 'Blu', 'Media', 'Può sembrare timido, ma molto coccolone una volta che prende fiducia.', 'adottato', 1), -- Status Adottato
('C. Benso conte di Cavour', 'Europeo', 'M', '2015-10-02', 'Bianco', 'Medio', 'Gialli', 'Media', 'Anziano signore, cerca solo una poltrona e tante carezze.', 'disponibile', 1);


--
-- Popolamento della tabella `foto` (Esempi)
--

INSERT INTO `foto` (`id_annuncio`, `path`, `alt_text`) VALUES
(1, 'img/gatti/lasagna_1.jpg', 'Gatta sdraiata sul prato al sole.'),
(1, 'img/gatti/lasagna_2.jpg', 'Ritratto olio su tela della gatta.'),
(5, 'img/gatti/godzilla_1.jpg', 'Gatto che si fa il bagno in una pozzanghera.'),
(7, 'img/gatti/pippo_1.jpg', 'Gatto che beve del latte dalla ciotola');


--
-- Popolamento della tabella `richiesta_adozione` (Esempi)
--

INSERT INTO `richiesta_adozione` (`id_utente`, `id_annuncio`, `id_admin_gestore`, `disabilita_patologie`, `allergia`, `desiderio`, `animali_passati`, `veterinario`, `messaggio`, `status`) VALUES
-- Richiesta in sospeso (Utente Mario Rossi ID 3 per Gatto Lasagna ID 1)
(3, 1, NULL, 'Nessuna', 'No', 'Un gatto tranquillo per i miei bambini.', 'Cane anziano, deceduto.', 'Sì', 'Vorrei chiedere se il gatto ha altri fratelli, magari da adottare assieme.', 'pendente'),
-- Richiesta accettata (Utente Luca Verdi ID 4 per Gatto Schettino ID 9)
(4, 9, 1, 'Problemi alla schiena, limitata mobilità.', 'No', 'Vorrei un gatto adulto e mansueto.', 'Nessuno', 'Sì', 'Adoro i gatti anziani.', 'accettata'),
-- Richiesta rifiutata (Utente Gioggia Melowi ID 5 per Gatto Maurizio Costanzo ID 6)
(5, 6, 2, NULL, 'Sì', 'Un gatto senza peli sarebbe perfetto per noi.', 'Pesci rossi', 'No', 'Lavoro da casa e potrei dedicargli molto tempo.', 'rifiutata');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;