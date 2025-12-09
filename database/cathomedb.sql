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
  `nome` varchar(50) NOT NULL,
  `cognome` varchar(50) NOT NULL,
  `data_nascita` DATE DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `ruolo` enum('user','admin') DEFAULT 'user',
  `telefono` varchar(20) DEFAULT NULL,
  `cf` varchar(16) DEFAULT NULL,
  `num_famiglia` TINYINT UNSIGNED DEFAULT NULL,
  PRIMARY KEY (`id`),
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

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
