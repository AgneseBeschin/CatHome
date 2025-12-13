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
  `sterilizzazione` BOOLEAN NOT NULL DEFAULT FALSE,
  `microchip` BOOLEAN NOT NULL DEFAULT FALSE,
  `vaccino` BOOLEAN NOT NULL DEFAULT FALSE,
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

INSERT INTO `annuncio_gatto` (`nome`, `razza`, `sesso`, `data_nascita`, `manto`, `pelo`, `occhi`, `taglia`, `descrizione`, `status`, `sterilizzazione`, `microchip`, `vaccino`, `id_utente_inseritore`) VALUES
('Sunny', 'Europeo', 'M', '2020-06-15', 'Rosso', 'Corto', 'Ambra', 'Media', 'Sunny non è un gatto qualunque: è un vero artista della vita! Amante della spiaggia e della musica, passa le sue giornate a cavalcare le onde sulla sua tavola da surf o a comporre melodie al pianoforte. Quando vuole rilassarsi, costruisce castelli di sabbia perfetti. Cerca una famiglia attiva che ami il mare.', 'disponibile', 1, 1, 1, 1),
('Chef Pepper', 'Meticcio', 'M', '2019-02-10', 'Multicolore', 'Lungo', 'Gialli', 'Grande', 'Ecco a voi Pepper, l''anima della festa! Di giorno è un raffinato chef specializzato in pizza artigianale e ama guidare la sua decappottabile lungo la costa. Di notte si trasforma nel DJ più richiesto della città. È un gatto di taglia grande con una personalità ancora più grande.', 'disponibile', 1, 1, 1, 1),
('Leonardo', 'Europeo', 'M', '2024-01-20', 'Tigrato', 'Corto', 'Verdi', 'Piccola', 'Il piccolo Leonardo è un vero prodigio. Nonostante la tenera età, è già un campione di scacchi, un pittore espressionista di talento e pratica yoga ogni mattina. Cerca una casa stimolante dove poter coltivare il suo genio.', 'disponibile', 0, 1, 1, 1),
('Winston', 'Persiano', 'M', '2018-11-05', 'Bianco', 'Lungo', 'Ambra', 'Media', 'Winston è un gatto di classe e cultura. Ama iniziare la giornata leggendo il "Daily Meow" con i suoi occhiali da lettura, per poi dedicarsi alla cura dei fiori in giardino. La sera sfoggia il suo talento nascosto: è un sushi chef professionista! Cerca un ambiente tranquillo e sofisticato.', 'disponibile', 1, 1, 1, 1),
('Skye', 'Maine Coon', 'F', '2023-05-12', 'Multicolore', 'Medio', 'Verdi', 'Piccola', 'Skye è pura adrenalina! Non lasciatevi ingannare dal musetto dolce: questa gattina si lancia col paracadute, schiaccia a canestro come una pro dell''NBA e pesca la sua stessa cena in barca. È instancabile e cerca una famiglia sportiva pronta a portarla in ogni avventura.', 'disponibile', 1, 1, 1, 1),
('Barney', 'Europeo', 'M', '2023-08-30', 'Multicolore', 'Corto', 'Gialli', 'Piccola', 'Barney è il coinquilino che tutti sognano. Indossa sempre il suo grembiule ed è un gran lavoratore: gestisce grigliate perfette, lavora al computer gestendo fogli Excel complessi e fa persino la spesa al supermercato scegliendo i prodotti migliori. Responsabile, serio, ma tenerissimo.', 'disponibile', 0, 1, 1, 1),
('Maestro', 'Europeo', 'M', '2021-04-18', 'Tigrato', 'Corto', 'Verdi', 'Media', 'Un nome, una garanzia. Maestro è un''anima sensibile che cattura la bellezza della natura con la sua macchina fotografica e dirige orchestre sinfoniche nei teatri più prestigiosi. Nel tempo libero, adora lunghi bagni rilassanti con la sua paperella di gomma. Per veri intenditori.', 'disponibile', 1, 1, 1, 1);


--
-- Popolamento della tabella `foto` (Esempi)
--

INSERT INTO `foto` (`id_annuncio`, `path`, `alt_text`) VALUES
-- 1. Sunny (Gatto Rosso Surfista)
(1, 'img/gatti/cat1.jpg', 'Gatto rosso tigrato che fa surf su un onda'),
(1, 'img/gatti/cat2.jpg', 'Gatto rosso seduto che suona il pianoforte'),
(1, 'img/gatti/cat3.jpg', 'Gatto rosso che costruisce un castello di sabbia in spiaggia'),

-- 2. Chef Pepper (Gatto Smoking)
(2, 'img/gatti/cat4.jpg', 'Gatto bianco e nero vestito da chef che impasta la pizza'),
(2, 'img/gatti/cat5.jpg', 'Gatto con cappello da cuoco alla guida di una decappottabile'),
(2, 'img/gatti/cat6.jpg', 'Gatto DJ con cuffie che suona alla console in discoteca'),

-- 3. Leonardo (Gattino Rosso Genio)
(3, 'img/gatti/cat7.jpg', 'Gattino rosso che gioca a scacchi contro un topolino'),
(3, 'img/gatti/cat8.jpg', 'Gattino rosso artista che dipinge su una tela colorata'),
(3, 'img/gatti/cat9.jpg', 'Gattino rosso che fa stretching yoga sul tappetino'),

-- 4. Winston (Persiano Intellettuale)
(4, 'img/gatti/cat10.jpg', 'Gatto persiano con occhiali che legge il giornale'),
(4, 'img/gatti/cat11.jpg', 'Gatto persiano che annaffia i fiori in giardino'),
(4, 'img/gatti/cat12.jpg', 'Gatto persiano vestito da chef di sushi che prepara i roll'),

-- 5. Skye (Gattina Maine Coon Sportiva)
(5, 'img/gatti/cat13.jpg', 'Gattina tricolore che si lancia con il paracadute'),
(5, 'img/gatti/cat14.jpg', 'Gattina che schiaccia a canestro giocando a basket'),
(5, 'img/gatti/cat15.jpg', 'Gattina in barca che pesca al tramonto'),

-- 6. Barney (Gattino Tuttofare)
(6, 'img/gatti/cat16.jpg', 'Gattino grigio con grembiule che cucina al barbecue'),
(6, 'img/gatti/cat17.jpg', 'Gattino impiegato che lavora al computer in ufficio'),
(6, 'img/gatti/cat18.jpg', 'Gattino che spinge un carrello della spesa pieno di cibo'),

-- 7. Maestro (Gatto Fotografo e Musicista)
(7, 'img/gatti/cat19.jpg', 'Gatto tigrato fotografo con una grande macchina fotografica'),
(7, 'img/gatti/cat20.jpg', 'Gatto tigrato che fa il bagno nella vasca con la cuffia'),
(7, 'img/gatti/cat21.jpg', 'Gatto tigrato in smoking che dirige un orchestra');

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
