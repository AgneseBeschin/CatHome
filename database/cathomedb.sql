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
('Maestro', 'Europeo', 'M', '2021-04-18', 'Tigrato', 'Corto', 'Verdi', 'Media', 'Un nome, una garanzia. Maestro è un''anima sensibile che cattura la bellezza della natura con la sua macchina fotografica e dirige orchestre sinfoniche nei teatri più prestigiosi. Nel tempo libero, adora lunghi bagni rilassanti con la sua paperella di gomma. Per veri intenditori.', 'disponibile', 1, 1, 1, 1),
('Cosmo', 'Europeo', 'M', '2021-12-25', 'Rosso', 'Corto', 'Ambra', 'Media', 'Cosmo non conosce la parola "impossibile". È un mago che estrae conigli dal cilindro, uno sciatore olimpico che domina le piste nere e un astronauta che viaggia sugli asteroidi. Se cercate un gatto che renda ogni giorno un''avventura magica e spaziale, lui è quello giusto.', 'disponibile', 1, 1, 1, 1),
('Captain Zen', 'Meticcio', 'M', '2022-03-10', 'Multicolore', 'Medio', 'Verdi', 'Piccola', 'Captain Zen è l''equilibrio fatto gatto. Maestro di meditazione capace di levitare, abile pilota di aerei di linea e giocatore di poker imbattibile (i cani del quartiere gli devono ancora dei soldi). Un compagno saggio, avventuroso e con un fantastico pelo tricolore.', 'disponibile', 1, 1, 1, 1),
('Sparky', 'Maine Coon', 'M', '2020-11-15', 'Tigrato', 'Lungo', 'Gialli', 'Grande', 'Sparky vive la vita al massimo. Non c''è incendio che non possa domare (anche se a volte è lui a causarlo nel suo laboratorio di chimica). Dopo una giornata passata a salvare vite e mescolare pozioni esplosive, adora sfogarsi cantando a squarciagola al karaoke. Cerca una famiglia paziente e ignifuga.', 'disponibile', 1, 1, 1, 1),
('Dr. Dexter', 'Siberiano', 'M', '2019-05-20', 'Marrone', 'Corto', 'Ambra', 'Media', 'Dr. Dexter è la definizione di "Work hard, play hard". In sala operatoria ha le zampe più ferme del mondo, salvando vite con precisione millimetrica. Ma appena toglie il camice, lo trovate a fare acrobazie sullo skateboard o a esplorare la barriera corallina. Un gatto grigio di classe per proprietari dinamici.', 'disponibile', 1, 1, 1, 1),
('Barnaby', 'Meticcio', 'M', '2021-07-04', 'Multicolore', 'Medio', 'Verdi', 'Media', 'Barnaby è un gatto d''altri tempi con un curriculum impressionante. È stato il primo felino sulla luna, risolve crimini nella Londra vittoriana con la sua lente d''ingrandimento e offre le migliori rasature della città nel suo negozio da barbiere. Un compagno colto, raffinato e avventuroso.', 'disponibile', 1, 1, 1, 1),
('Baxter', 'Europeo', 'M', '2019-09-10', 'Tigrato', 'Corto', 'Verdi', 'Media', 'Baxter è il gatto più utile del quartiere. Se avete un muro da costruire, un abito da cucire su misura o bisogno di qualcuno che diriga il traffico nell''ora di punta, lui è il vostro uomo... ehm, gatto. Serio, professionale e instancabile. Cerca una famiglia che apprezzi il duro lavoro.', 'disponibile', 1, 1, 1, 1),
('Tigro', 'Europeo', 'M', '2023-11-01', 'Rosso', 'Corto', 'Blu', 'Piccola', 'Non lasciatevi ingannare dalle dimensioni: Tigro è una forza della natura! Campione under-12 di boxe, medaglia d''oro di pattinaggio su ghiaccio e maestro nell''arte della pizza acrobatica. È un gattino che non sta mai fermo e cerca padroni con tanta energia per giocare.', 'disponibile', 0, 1, 1, 1),
('King Arthur', 'Meticcio', 'M', '2023-08-15', 'Tigrato', 'Corto', 'Gialli', 'Piccola', 'La storia di Arthur è una favola moderna. Ha iniziato umilmente riparando lavandini e consegnando la posta sotto la pioggia, ma il destino aveva altri piani: ora siede sul trono come legittimo Re della casa. Cerca sudditi leali pronti a servirlo e coccolarlo come merita.', 'disponibile', 0, 1, 1, 1),
('Justice', 'Europeo', 'M', '2023-12-01', 'Tigrato', 'Corto', 'Verdi', 'Piccola', 'Justice è la legge. Nel weekend si rilassa facendo campeggio estremo nei boschi, ma durante la settimana è l''hacker più temuto del web (niente firewall lo ferma) e il giudice più severo del tribunale felino. Cerca una famiglia che rispetti le regole e abbia una connessione internet veloce.', 'disponibile', 1, 1, 1, 1),
('Rusty', 'Bengala', 'M', '2022-06-20', 'Tigrato', 'Corto', 'Verdi', 'Media', 'Rusty è un gatto poliedrico che ama la natura. Coltiva il grano col suo trattore personale, sorveglia i bagnanti dalla torretta come bagnino provetto e, quando arriva ottobre, diventa il terrore del vicinato con i suoi costumi di Halloween. Energetico, solare e sempre pronto a lavorare.', 'disponibile', 1, 1, 1, 1),
('Bandit', 'Siberiano', 'M', '2023-04-15', 'Tigrato', 'Lungo', 'Gialli', 'Piccola', 'Bandit è l''eroe che non sapevate di volere. Un giorno naviga i sette mari cercando tesori come pirata, la notte scivola sui tetti come ninja silenzioso e nel weekend cavalca il suo pony verso il tramonto nel vecchio West. Se la vostra vita è noiosa, Bandit è la cura.', 'disponibile', 0, 1, 1, 1),
('Mochi', 'Siamese', 'F', '2023-10-10', 'Multicolore', 'Corto', 'Blu', 'Piccola', 'Mochi è l''eleganza fatta gatto, ma con una sorpresa. Si muove sulle punte come una prima ballerina e serve cocktail con classe da cameriere esperto. Ma se la vostra auto si rompe, niente paura: indossa la sua tuta blu e ripara il motore in un attimo. Dolce, raffinata e incredibilmente pratica.', 'disponibile', 1, 1, 1, 1),
('Indiana', 'Europeo', 'M', '2024-02-01', 'Rosso', 'Corto', 'Ambra', 'Piccola', 'Indiana non è il solito gattino rosso. Di giorno esplora antiche rovine come archeologo o impone il silenzio rigoroso nella biblioteca locale. Ma quando il sole tramonta, indossa il mantello rosso e vola tra i grattacieli per proteggere la città. Un piccolo eroe con grandi sogni.', 'disponibile', 0, 1, 1, 1);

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
(7, 'img/gatti/cat21.jpg', 'Gatto tigrato in smoking che dirige un orchestra'),

-- 8. Cosmo (Gatto Rosso Mago, Sciatore e Astronauta)
(8, 'img/gatti/cat22.jpg', 'Gatto rosso vestito da mago che estrae un coniglio bianco dal cilindro'),
(8, 'img/gatti/cat23.jpg', 'Gatto rosso con papillon che scia sulla neve con grande stile'),
(8, 'img/gatti/cat24.jpg', 'Gatto rosso nello spazio che cavalca un asteroide come fosse una tavola da surf'),

-- 9. Captain Zen (Gatto Tricolore Monaco, Pilota e Giocatore)
(9, 'img/gatti/cat25.jpg', 'Gatto tricolore vestito da monaco che medita levitando in un giardino zen'),
(9, 'img/gatti/cat26.jpg', 'Gatto tricolore pilota di linea con divisa e cappello nella cabina di pilotaggio'),
(9, 'img/gatti/cat27.jpg', 'Gatto tricolore al tavolo da poker che gioca a carte contro dei cani'),

-- 10. Sparky
(10, 'img/gatti/cat28.jpg', 'Gatto a pelo lungo vestito da pompiere che spegne un fuoco'),
(10, 'img/gatti/cat29.jpg', 'Gatto scienziato pazzo in laboratorio con provette che esplodono'),
(10, 'img/gatti/cat30.jpg', 'Gatto che canta al karaoke con occhiali protettivi in un bar'),

-- 11. Dr. Dexter
(11, 'img/gatti/cat31.jpg', 'Gatto grigio chirurgo in sala operatoria che opera un paziente'),
(11, 'img/gatti/cat32.jpg', 'Gatto grigio che fa un salto acrobatico con lo skateboard'),
(11, 'img/gatti/cat33.jpg', 'Gatto grigio subacqueo che nuota sottacqua con le bombole'),

-- 12. Barnaby
(12, 'img/gatti/cat34.jpg', 'Gatto astronauta sulla luna con la bandiera americana'),
(12, 'img/gatti/cat35.jpg', 'Gatto detective vestito da Sherlock Holmes che usa la lente'),
(12, 'img/gatti/cat36.jpg', 'Gatto barbiere che fa la barba a un cliente in un negozio vintage'),

-- 13. Baxter
(13, 'img/gatti/cat37.jpg', 'Gatto muratore con caschetto che posa mattoni con la cazzuola'),
(13, 'img/gatti/cat38.jpg', 'Gatto sarto con occhiali che cuce un vestito a macchina'),
(13, 'img/gatti/cat39.jpg', 'Gatto vigile urbano con fischietto e paletta stop nel traffico'),

-- 14. Tigro
(14, 'img/gatti/cat40.jpg', 'Gattino rosso con guantoni da boxe che combatte sul ring'),
(14, 'img/gatti/cat41.jpg', 'Gattino rosso che pattina sul ghiaccio con grazia'),
(14, 'img/gatti/cat42.jpg', 'Gattino rosso pizzaiolo che fa roteare l impasto della pizza'),

-- 15. King Arthur
(15, 'img/gatti/cat43.jpg', 'Gatto idraulico sotto il lavandino con chiave inglese e torcia'),
(15, 'img/gatti/cat44.jpg', 'Gattino postino con borsa e cappello che consegna lettere'),
(15, 'img/gatti/cat45.jpg', 'Gattino re seduto sul trono con corona e mantello reale'),

-- 16. Justice
(16, 'img/gatti/cat46.jpg', 'Gattino grigio che monta una tenda da campeggio nel bosco'),
(16, 'img/gatti/cat47.jpg', 'Gattino hacker con felpa nera che digita su tastiere al buio'),
(16, 'img/gatti/cat48.jpg', 'Gattino giudice con toga e martelletto in un aula di tribunale'),

-- 17. Rusty
(17, 'img/gatti/cat49.jpg', 'Gatto contadino con cappello di paglia che guida un trattore rosso'),
(17, 'img/gatti/cat50.jpg', 'Gatto bagnino sulla torretta che guarda col binocolo al tramonto'),
(17, 'img/gatti/cat51.jpg', 'Gatto vestito da vampiro che spaventa un uomo ad Halloween'),

-- 18. Bandit
(18, 'img/gatti/cat52.jpg', 'Gattino pirata con benda sull occhio che guarda una mappa del tesoro'),
(18, 'img/gatti/cat53.jpg', 'Gattino ninja vestito di nero che salta sui tetti al tramonto'),
(18, 'img/gatti/cat54.jpg', 'Gattino cowboy con cappello che cavalca un pony nel deserto'),

-- 19. Mochi
(19, 'img/gatti/cat55.jpg', 'Gattino siamese ballerina con tutù rosa che danza in studio'),
(19, 'img/gatti/cat56.jpg', 'Gattino siamese cameriere con papillon che porta un vassoio di cocktail'),
(19, 'img/gatti/cat57.jpg', 'Gattino siamese meccanico sporco di grasso che ripara un motore'),

-- 20. Indiana
(20, 'img/gatti/cat58.jpg', 'Gattino rosso archeologo con cappello che scava reperti antichi'),
(20, 'img/gatti/cat59.jpg', 'Gattino rosso bibliotecario in giacca che chiede silenzio in biblioteca'),
(20, 'img/gatti/cat60.jpg', 'Gattino rosso supereroe con mantello e maschera che vola al tramonto');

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
