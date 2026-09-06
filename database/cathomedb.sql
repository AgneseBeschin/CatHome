SET
SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET
time_zone = "+00:00";

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cathome`
--
CREATE
DATABASE IF NOT EXISTS `cathome` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `cathome`;

-- --------------------------------------------------------

--
-- Struttura della tabella `utente`
-- Contiene sia utenti 'user' che 'admin'.
--

CREATE TABLE `utente`
(
    `id`           int unsigned NOT NULL AUTO_INCREMENT,
    `username`     varchar(30)  NOT NULL,
    `nome`         varchar(50)  NOT NULL,
    `cognome`      varchar(50)  NOT NULL,
    `data_nascita` DATE        DEFAULT NULL,
    `email`        varchar(100) NOT NULL,
    `password`     varchar(255) NOT NULL,
    `ruolo`        enum('user','admin') NOT NULL DEFAULT 'user',
    `telefono`     varchar(20) DEFAULT NULL,
    `cf`           varchar(16) DEFAULT NULL,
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

CREATE TABLE `annuncio_gatto`
(
    `id`                   int unsigned NOT NULL AUTO_INCREMENT,
    `nome`                 varchar(50) NOT NULL,
    `razza`                enum('europeo', 'siamese', 'persiano', 'maine coon', 'siberiano', 'meticcio', 'altro', 'sconosciuta') NOT NULL DEFAULT 'sconosciuta',
    `sesso`                enum('maschio', 'femmina') NOT NULL,
    `data_nascita`         date        NOT NULL,
    `manto`                enum('multicolore', 'nero', 'rosso', 'bianco', 'marrone', 'tigrato') DEFAULT NULL,
    `pelo`                 enum('corto', 'medio', 'lungo') DEFAULT NULL,
    `occhi`                enum('verdi', 'blu', 'gialli', 'ambra', 'arancio', 'marrone', 'eterocromatici') DEFAULT NULL,
    `taglia`               enum('piccola', 'media', 'grande') DEFAULT NULL,
    `descrizione`          text        NOT NULL,
    `status`               enum('disponibile', 'non disponibile', 'adottato') DEFAULT 'disponibile',
    `sterilizzazione`      BOOLEAN     NOT NULL DEFAULT FALSE,
    `microchip`            BOOLEAN     NOT NULL DEFAULT FALSE,
    `vaccino`              BOOLEAN     NOT NULL DEFAULT FALSE,
    `id_utente_inseritore` int unsigned DEFAULT NULL,
    `data_creazione`       timestamp   NOT NULL DEFAULT current_timestamp(),
    `data_modifica`        timestamp   NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    UNIQUE KEY `nome` (`nome`),
    KEY                    `id_utente_inseritore` (`id_utente_inseritore`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struttura della tabella `foto`
-- Galleria immagini per ogni annuncio.
--

CREATE TABLE `foto`
(
    `id`          int unsigned NOT NULL AUTO_INCREMENT,
    `id_annuncio` int unsigned NOT NULL,
    `path`        varchar(255),
    `alt_text`    varchar(100) DEFAULT NULL,
    PRIMARY KEY (`id`),
    KEY           `id_annuncio` (`id_annuncio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struttura della tabella `richiesta_adozione`
-- Collega Utenti e Gatti, include lo storico di gestione dell'admin.
--

CREATE TABLE `richiesta_adozione`
(
    `id`                   int unsigned NOT NULL AUTO_INCREMENT,
    `id_utente`            int unsigned NOT NULL,
    `id_annuncio`          int unsigned NOT NULL,
    `id_admin_gestore`     int unsigned DEFAULT NULL,
    `disabilita_patologie` text               DEFAULT NULL,
    `allergia`             BOOLEAN            DEFAULT NULL,
    `desiderio`            text               DEFAULT NULL,
    `animali_passati`      text               DEFAULT NULL,
    `veterinario`          BOOLEAN            DEFAULT NULL,
    `messaggio`            text               DEFAULT NULL,
    `status`               enum('pendente','accettata','rifiutata') DEFAULT 'pendente',
    `data_creazione`       timestamp NOT NULL DEFAULT current_timestamp(),
    `data_modifica`        timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
    PRIMARY KEY (`id`),
    KEY                    `id_utente` (`id_utente`),
    KEY                    `id_annuncio` (`id_annuncio`),
    KEY                    `id_admin_gestore` (`id_admin_gestore`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Struttura della tabella `lead`
-- Messaggi di contatto inviati dal modulo Contattaci.
--

CREATE TABLE `lead`
(
    `id`             int unsigned NOT NULL AUTO_INCREMENT,
    `nome`           varchar(50)  NOT NULL,
    `cognome`        varchar(50)  NOT NULL,
    `email`          varchar(100) NOT NULL,
    `telefono`       varchar(20)  NOT NULL,
    `messaggio`      text         NOT NULL,
    `data_creazione` timestamp    NOT NULL DEFAULT current_timestamp(),
    PRIMARY KEY (`id`)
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
  -- RESTRICT e non CASCADE: cancellare un annuncio non deve distruggere le richieste che gli
  -- utenti hanno scritto, tanto meno quelle già accettate. L'admin deve gestirle prima.
  ADD CONSTRAINT `richiesta_adozione_ibfk_2` FOREIGN KEY (`id_annuncio`) REFERENCES `annuncio_gatto` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `richiesta_adozione_ibfk_3` FOREIGN KEY (`id_admin_gestore`) REFERENCES `utente` (`id`) ON DELETE
SET NULL;

-- --------------------------------------------------------

--
-- Popolamento della tabella `utente` (Password hashate con Argon2ID)
-- Password 'admin' per gli admin, 'user' per gli utenti.
--

-- Hash di 'admin': $argon2id$v=19$m=65536,t=4,p=1$eUI2Q3lFd1EzVG1YdGdlWQ$P9sSoGPp/Ln1QOg8Cdosbch9cT8jg/dhW9I8orB2X1Y
-- Hash di 'user': $argon2id$v=19$m=65536,t=4,p=1$LklCdlNkWTZGZEhSN1dYMA$iCIULBHdMxXeWeBIMdq/AZr6/1M+5GQavEEhf3xdC/M
INSERT INTO `utente` (`username`, `nome`, `cognome`, `email`, `password`, `ruolo`, `data_nascita`, `telefono`, `cf`,
                      `num_famiglia`)
VALUES
-- utenti admin
('admin', 'Ciro', 'Esposito', 'ciro.admin@gattile.it',
 '$argon2id$v=19$m=65536,t=4,p=1$eUI2Q3lFd1EzVG1YdGdlWQ$P9sSoGPp/Ln1QOg8Cdosbch9cT8jg/dhW9I8orB2X1Y', 'admin', '1985-05-10',
 '+39 333 1111111', 'ESPCRI85E10F205X', 2),
('admin2', 'Donald', 'Trump', 'donald.admin@gattile.it',
 '$argon2id$v=19$m=65536,t=4,p=1$eUI2Q3lFd1EzVG1YdGdlWQ$P9sSoGPp/Ln1QOg8Cdosbch9cT8jg/dhW9I8orB2X1Y', 'admin', '1946-06-14',
 '+1 202 5550100', 'TRMPDNL46H14Z404A', 1),

-- utenti semplici
('user', 'Mario', 'Rossi', 'mario.rossi@gmail.it',
 '$argon2id$v=19$m=65536,t=4,p=1$LklCdlNkWTZGZEhSN1dYMA$iCIULBHdMxXeWeBIMdq/AZr6/1M+5GQavEEhf3xdC/M', 'user', '1990-01-20',
 '+39 347 1234567', 'RSSMRA90A20L781K', 4),
('user2', 'Luca', 'Verdi', 'luca.verdi@gmail.it',
 '$argon2id$v=19$m=65536,t=4,p=1$LklCdlNkWTZGZEhSN1dYMA$iCIULBHdMxXeWeBIMdq/AZr6/1M+5GQavEEhf3xdC/M', 'user', '1975-11-05',
 '+39 02 9876543', 'VRDLCA75S05F205X', 2),
('Gioggia', 'Gioggia', 'Melowi', 'gioggia.melowi@gmail.it',
 '$argon2id$v=19$m=65536,t=4,p=1$LklCdlNkWTZGZEhSN1dYMA$iCIULBHdMxXeWeBIMdq/AZr6/1M+5GQavEEhf3xdC/M', 'user', '1977-03-15',
 '+39 339 9876543', 'MLWGGI77C55F205X', 3),
('Bettino', 'Bettino', 'Craxi', 'bettino.craxi@gmail.it',
 '$argon2id$v=19$m=65536,t=4,p=1$LklCdlNkWTZGZEhSN1dYMA$iCIULBHdMxXeWeBIMdq/AZr6/1M+5GQavEEhf3xdC/M', 'user', '1934-02-24',
 '+41 79 1112233', 'CRXBTN34B24Z133A', 1);


--
-- Popolamento della tabella `annuncio_gatto`
--

INSERT INTO `annuncio_gatto` (`nome`, `razza`, `sesso`, `data_nascita`, `manto`, `pelo`, `occhi`, `taglia`,
                              `descrizione`, `status`, `sterilizzazione`, `microchip`, `vaccino`,
                              `id_utente_inseritore`)
VALUES ('Sunny', 'europeo', 'maschio', '2020-06-15', 'rosso', 'corto', 'ambra', 'media',
        'Sunny non è un gatto qualunque: è un vero artista della vita! Amante della spiaggia e della musica, passa le sue giornate a cavalcare le onde sulla sua tavola da surf o a comporre melodie al pianoforte. Quando vuole rilassarsi, costruisce castelli di sabbia perfetti. Cerca una famiglia attiva che ami il mare.',
        'disponibile', 1, 1, 1, 1),
       ('Chef Pepper', 'meticcio', 'maschio', '2019-02-10', 'multicolore', 'lungo', 'gialli', 'grande',
        'Ecco a voi Pepper, l''anima della festa! Di giorno è un raffinato chef specializzato in pizza artigianale e ama guidare la sua decappottabile lungo la costa. Di notte si trasforma nel DJ più richiesto della città. È un gatto di taglia grande con una personalità ancora più grande.',
        'disponibile', 1, 1, 1, 1),
       ('Leonardo', 'europeo', 'maschio', '2024-01-20', 'tigrato', 'corto', 'verdi', 'piccola',
        'Il piccolo Leonardo è un vero prodigio. Nonostante la tenera età, è già un campione di scacchi, un pittore espressionista di talento e pratica yoga ogni mattina. Cerca una casa stimolante dove poter coltivare il suo genio.',
        'disponibile', 0, 1, 1, 1),
       ('Winston', 'persiano', 'maschio', '2018-11-05', 'bianco', 'lungo', 'ambra', 'media',
        'Winston è un gatto di classe e cultura. Ama iniziare la giornata leggendo il "Daily Meow" con i suoi occhiali da lettura, per poi dedicarsi alla cura dei fiori in giardino. La sera sfoggia il suo talento nascosto: è un sushi chef professionista! Cerca un ambiente tranquillo e sofisticato.',
        'adottato', 1, 1, 1, 1),
       ('Skye', 'maine coon', 'femmina', '2025-05-12', 'multicolore', 'medio', 'verdi', 'piccola',
        'Skye è pura adrenalina! Non lasciatevi ingannare dal musetto dolce: questa gattina si lancia col paracadute, schiaccia a canestro come una pro dell''NBA e pesca la sua stessa cena in barca. È instancabile e cerca una famiglia sportiva pronta a portarla in ogni avventura.',
        'disponibile', 1, 1, 1, 1),
       ('Barney', 'europeo', 'maschio', '2023-08-30', 'multicolore', 'corto', 'gialli', 'piccola',
        'Barney è il coinquilino che tutti sognano. Indossa sempre il suo grembiule ed è un gran lavoratore: gestisce grigliate perfette, lavora al computer gestendo fogli Excel complessi e fa persino la spesa al supermercato scegliendo i prodotti migliori. Responsabile, serio, ma tenerissimo.',
        'disponibile', 0, 1, 1, 1),
       ('Maestro', 'europeo', 'maschio', '2021-04-18', 'tigrato', 'corto', 'verdi', 'media',
        'Un nome, una garanzia. Maestro è un''anima sensibile che cattura la bellezza della natura con la sua macchina fotografica e dirige orchestre sinfoniche nei teatri più prestigiosi. Nel tempo libero, adora lunghi bagni rilassanti con la sua paperella di gomma. Per veri intenditori.',
        'disponibile', 1, 1, 1, 1),
       ('Cosmo', 'europeo', 'maschio', '2021-12-25', 'rosso', 'corto', 'ambra', 'media',
        'Cosmo non conosce la parola "impossibile". È un mago che estrae conigli dal cilindro, uno sciatore olimpico che domina le piste nere e un astronauta che viaggia sugli asteroidi. Se cercate un gatto che renda ogni giorno un''avventura magica e spaziale, lui è quello giusto.',
        'disponibile', 1, 1, 1, 1),
       ('Captain Zen', 'meticcio', 'maschio', '2022-03-10', 'multicolore', 'medio', 'verdi', 'piccola',
        'Captain Zen è l''equilibrio fatto gatto. Maestro di meditazione capace di levitare, abile pilota di aerei di linea e giocatore di poker imbattibile (i cani del quartiere gli devono ancora dei soldi). Un compagno saggio, avventuroso e con un fantastico pelo tricolore.',
        'disponibile', 1, 1, 1, 1),
       ('Sparky', 'maine coon', 'maschio', '2020-11-15', 'tigrato', 'lungo', 'gialli', 'grande',
        'Sparky vive la vita al massimo. Non c''è incendio che non possa domare (anche se a volte è lui a causarlo nel suo laboratorio di chimica). Dopo una giornata passata a salvare vite e mescolare pozioni esplosive, adora sfogarsi cantando a squarciagola al karaoke. Cerca una famiglia paziente e ignifuga.',
        'disponibile', 1, 1, 1, 1),
       ('Dr. Dexter', 'siberiano', 'maschio', '2019-05-20', 'marrone', 'corto', 'ambra', 'media',
        'Dr. Dexter è la definizione di "Work hard, play hard". In sala operatoria ha le zampe più ferme del mondo, salvando vite con precisione millimetrica. Ma appena toglie il camice, lo trovate a fare acrobazie sullo skateboard o a esplorare la barriera corallina. Un gatto grigio di classe per proprietari dinamici.',
        'disponibile', 1, 1, 1, 1),
       ('Barnaby', 'meticcio', 'maschio', '2021-07-04', 'multicolore', 'medio', 'verdi', 'media',
        'Barnaby è un gatto d''altri tempi con un curriculum impressionante. È stato il primo felino sulla luna, risolve crimini nella Londra vittoriana con la sua lente d''ingrandimento e offre le migliori rasature della città nel suo negozio da barbiere. Un compagno colto, raffinato e avventuroso.',
        'disponibile', 1, 1, 1, 1),
       ('Baxter', 'europeo', 'maschio', '2019-09-10', 'tigrato', 'corto', 'verdi', 'media',
        'Baxter è il gatto più utile del quartiere. Se avete un muro da costruire, un abito da cucire su misura o bisogno di qualcuno che diriga il traffico nell''ora di punta, lui è il vostro uomo... ehm, gatto. Serio, professionale e instancabile. Cerca una famiglia che apprezzi il duro lavoro.',
        'adottato', 1, 1, 1, 1),
       ('Tigro', 'europeo', 'maschio', '2023-11-01', 'rosso', 'corto', 'blu', 'piccola',
        'Non lasciatevi ingannare dalle dimensioni: Tigro è una forza della natura! Campione under-12 di boxe, medaglia d''oro di pattinaggio su ghiaccio e maestro nell''arte della pizza acrobatica. È un gattino che non sta mai fermo e cerca padroni con tanta energia per giocare.',
        'disponibile', 0, 1, 1, 1),
       ('King Arthur', 'meticcio', 'maschio', '2023-08-15', 'tigrato', 'corto', 'gialli', 'piccola',
        'La storia di Arthur è una favola moderna. Ha iniziato umilmente riparando lavandini e consegnando la posta sotto la pioggia, ma il destino aveva altri piani: ora siede sul trono come legittimo Re della casa. Cerca sudditi leali pronti a servirlo e coccolarlo come merita.',
        'disponibile', 0, 1, 1, 1),
       ('Justice', 'europeo', 'maschio', '2023-12-01', 'tigrato', 'corto', 'verdi', 'piccola',
        'Justice è la legge. Nel weekend si rilassa facendo campeggio estremo nei boschi, ma durante la settimana è l''hacker più temuto del web (niente firewall lo ferma) e il giudice più severo del tribunale felino. Cerca una famiglia che rispetti le regole e abbia una connessione internet veloce.',
        'disponibile', 1, 1, 1, 1),
       ('Rusty', 'altro', 'maschio', '2022-06-20', 'tigrato', 'corto', 'verdi', 'media',
        'Rusty è un gatto poliedrico che ama la natura. Coltiva il grano col suo trattore personale, sorveglia i bagnanti dalla torretta come bagnino provetto e, quando arriva ottobre, diventa il terrore del vicinato con i suoi costumi di Halloween. Energetico, solare e sempre pronto a lavorare.',
        'disponibile', 1, 1, 1, 1),
       ('Bandit', 'siberiano', 'maschio', '2023-04-15', 'tigrato', 'lungo', 'gialli', 'piccola',
        'Bandit è l''eroe che non sapevate di volere. Un giorno naviga i sette mari cercando tesori come pirata, la notte scivola sui tetti come ninja silenzioso e nel weekend cavalca il suo pony verso il tramonto nel vecchio West. Se la vostra vita è noiosa, Bandit è la cura.',
        'adottato', 0, 1, 1, 1),
       ('Mochi', 'siamese', 'femmina', '2023-10-10', 'multicolore', 'corto', 'blu', 'piccola',
        'Mochi è l''eleganza fatta gatto, ma con una sorpresa. Si muove sulle punte come una prima ballerina e serve cocktail con classe da cameriere esperto. Ma se la vostra auto si rompe, niente paura: indossa la sua tuta blu e ripara il motore in un attimo. Dolce, raffinata e incredibilmente pratica.',
        'disponibile', 1, 1, 1, 1),
       ('Indiana', 'europeo', 'maschio', '2025-02-01', 'rosso', 'corto', 'ambra', 'piccola',
        'Indiana non è il solito gattino rosso. Di giorno esplora antiche rovine come archeologo o impone il silenzio rigoroso nella biblioteca locale. Ma quando il sole tramonta, indossa il mantello rosso e vola tra i grattacieli per proteggere la città. Un piccolo eroe con grandi sogni.',
        'disponibile', 0, 1, 1, 1);

--
-- Popolamento della tabella `foto` (Esempi)
--

INSERT INTO `foto` (`id_annuncio`, `path`, `alt_text`)
VALUES
-- 1. Sunny (Gatto Rosso Surfista)
(1, '/media/uploads/cat1.jpg', 'Gatto rosso tigrato che fa surf su un onda'),
(1, '/media/uploads/cat2.jpg', 'Gatto rosso seduto che suona il pianoforte'),
(1, '/media/uploads/cat3.jpg', 'Gatto rosso che costruisce un castello di sabbia in spiaggia'),

-- 2. Chef Pepper (Gatto Smoking)
(2, '/media/uploads/cat4.jpg', 'Gatto bianco e nero vestito da chef che impasta la pizza'),
(2, '/media/uploads/cat5.jpg', 'Gatto con cappello da cuoco alla guida di una decappottabile'),
(2, '/media/uploads/cat6.jpg', 'Gatto DJ con cuffie che suona alla console in discoteca'),

-- 3. Leonardo (Gattino Rosso Genio)
(3, '/media/uploads/cat7.jpg', 'Gattino rosso che gioca a scacchi contro un topolino'),
(3, '/media/uploads/cat8.jpg', 'Gattino rosso artista che dipinge su una tela colorata'),
(3, '/media/uploads/cat9.jpg', 'Gattino rosso che fa stretching yoga sul tappetino'),

-- 4. Winston (Persiano Intellettuale)
(4, '/media/uploads/cat10.jpg', 'Gatto persiano con occhiali che legge il giornale'),
(4, '/media/uploads/cat11.jpg', 'Gatto persiano che annaffia i fiori in giardino'),
(4, '/media/uploads/cat12.jpg', 'Gatto persiano vestito da chef di sushi che prepara i roll'),

-- 5. Skye (Gattina Maine Coon Sportiva)
(5, '/media/uploads/cat13.jpg', 'Gattina tricolore che si lancia con il paracadute'),
(5, '/media/uploads/cat14.jpg', 'Gattina che schiaccia a canestro giocando a basket'),
(5, '/media/uploads/cat15.jpg', 'Gattina in barca che pesca al tramonto'),

-- 6. Barney (Gattino Tuttofare)
(6, '/media/uploads/cat16.jpg', 'Gattino grigio con grembiule che cucina al barbecue'),
(6, '/media/uploads/cat17.jpg', 'Gattino impiegato che lavora al computer in ufficio'),
(6, '/media/uploads/cat18.jpg', 'Gattino che spinge un carrello della spesa pieno di cibo'),

-- 7. Maestro (Gatto Fotografo e Musicista)
(7, '/media/uploads/cat19.jpg', 'Gatto tigrato fotografo con una grande macchina fotografica'),
(7, '/media/uploads/cat20.jpg', 'Gatto tigrato che fa il bagno nella vasca con la cuffia'),
(7, '/media/uploads/cat21.jpg', 'Gatto tigrato in smoking che dirige un orchestra'),

-- 8. Cosmo (Gatto Rosso Mago, Sciatore e Astronauta)
(8, '/media/uploads/cat22.jpg', 'Gatto rosso vestito da mago che estrae un coniglio bianco dal cilindro'),
(8, '/media/uploads/cat23.jpg', 'Gatto rosso con papillon che scia sulla neve con grande stile'),
(8, '/media/uploads/cat24.jpg', 'Gatto rosso nello spazio che cavalca un asteroide come fosse una tavola da surf'),

-- 9. Captain Zen (Gatto Tricolore Monaco, Pilota e Giocatore)
(9, '/media/uploads/cat25.jpg', 'Gatto tricolore vestito da monaco che medita levitando in un giardino zen'),
(9, '/media/uploads/cat26.jpg', 'Gatto tricolore pilota di linea con divisa e cappello nella cabina di pilotaggio'),
(9, '/media/uploads/cat27.jpg', 'Gatto tricolore al tavolo da poker che gioca a carte contro dei cani'),

-- 10. Sparky
(10, '/media/uploads/cat28.jpg', 'Gatto a pelo lungo vestito da pompiere che spegne un fuoco'),
(10, '/media/uploads/cat29.jpg', 'Gatto scienziato pazzo in laboratorio con provette che esplodono'),
(10, '/media/uploads/cat30.jpg', 'Gatto che canta al karaoke con occhiali protettivi in un bar'),

-- 11. Dr. Dexter
(11, '/media/uploads/cat31.jpg', 'Gatto grigio chirurgo in sala operatoria che opera un paziente'),
(11, '/media/uploads/cat32.jpg', 'Gatto grigio che fa un salto acrobatico con lo skateboard'),
(11, '/media/uploads/cat33.jpg', 'Gatto grigio subacqueo che nuota sottacqua con le bombole'),

-- 12. Barnaby
(12, '/media/uploads/cat34.jpg', 'Gatto astronauta sulla luna con la bandiera americana'),
(12, '/media/uploads/cat35.jpg', 'Gatto detective vestito da Sherlock Holmes che usa la lente'),
(12, '/media/uploads/cat36.jpg', 'Gatto barbiere che fa la barba a un cliente in un negozio vintage'),

-- 13. Baxter
(13, '/media/uploads/cat37.jpg', 'Gatto muratore con caschetto che posa mattoni con la cazzuola'),
(13, '/media/uploads/cat38.jpg', 'Gatto sarto con occhiali che cuce un vestito a macchina'),
(13, '/media/uploads/cat39.jpg', 'Gatto vigile urbano con fischietto e paletta stop nel traffico'),

-- 14. Tigro
(14, '/media/uploads/cat40.jpg', 'Gattino rosso con guantoni da boxe che combatte sul ring'),
(14, '/media/uploads/cat41.jpg', 'Gattino rosso che pattina sul ghiaccio con grazia'),
(14, '/media/uploads/cat42.jpg', 'Gattino rosso pizzaiolo che fa roteare l impasto della pizza'),

-- 15. King Arthur
(15, '/media/uploads/cat43.jpg', 'Gatto idraulico sotto il lavandino con chiave inglese e torcia'),
(15, '/media/uploads/cat44.jpg', 'Gattino postino con borsa e cappello che consegna lettere'),
(15, '/media/uploads/cat45.jpg', 'Gattino re seduto sul trono con corona e mantello reale'),

-- 16. Justice
(16, '/media/uploads/cat46.jpg', 'Gattino grigio che monta una tenda da campeggio nel bosco'),
(16, '/media/uploads/cat47.jpg', 'Gattino hacker con felpa nera che digita su tastiere al buio'),
(16, '/media/uploads/cat48.jpg', 'Gattino giudice con toga e martelletto in un aula di tribunale'),

-- 17. Rusty
(17, '/media/uploads/cat49.jpg', 'Gatto contadino con cappello di paglia che guida un trattore rosso'),
(17, '/media/uploads/cat50.jpg', 'Gatto bagnino sulla torretta che guarda col binocolo al tramonto'),
(17, '/media/uploads/cat51.jpg', 'Gatto vestito da vampiro che spaventa un uomo ad Halloween'),

-- 18. Bandit
(18, '/media/uploads/cat52.jpg', 'Gattino pirata con benda sull occhio che guarda una mappa del tesoro'),
(18, '/media/uploads/cat53.jpg', 'Gattino ninja vestito di nero che salta sui tetti al tramonto'),
(18, '/media/uploads/cat54.jpg', 'Gattino cowboy con cappello che cavalca un pony nel deserto'),

-- 19. Mochi
(19, '/media/uploads/cat55.jpg', 'Gattino siamese ballerina con tutù rosa che danza in studio'),
(19, '/media/uploads/cat56.jpg', 'Gattino siamese cameriere con papillon che porta un vassoio di cocktail'),
(19, '/media/uploads/cat57.jpg', 'Gattino siamese meccanico sporco di grasso che ripara un motore'),

-- 20. Indiana
(20, '/media/uploads/cat58.jpg', 'Gattino rosso archeologo con cappello che scava reperti antichi'),
(20, '/media/uploads/cat59.jpg', 'Gattino rosso bibliotecario in giacca che chiede silenzio in biblioteca'),
(20, '/media/uploads/cat60.jpg', 'Gattino rosso supereroe con mantello e maschera che vola al tramonto');
--
-- Popolamento della tabella `richiesta_adozione` (Esempi)
--

INSERT INTO `richiesta_adozione` (`id_utente`, `id_annuncio`, `id_admin_gestore`, `disabilita_patologie`, `allergia`,
                                  `desiderio`, `animali_passati`, `veterinario`, `messaggio`, `status`)
VALUES
-- Richiesta in sospeso (Utente Mario Rossi ID 3 per Gatto Lasagna ID 1)
(3, 1, NULL, 'Nessuna', 0, 'Un gatto tranquillo per i miei bambini.', 'Cane anziano, deceduto.', 1,
 'Vorrei chiedere se il gatto ha altri fratelli, magari da adottare assieme.', 'pendente'),
-- Richiesta accettata (Utente Luca Verdi ID 4 per Gatto Schettino ID 9)
(4, 9, 1, 'Problemi alla schiena, limitata mobilità.', 0, 'Vorrei un gatto adulto e mansueto.', 'Nessuno', 1,
 'Adoro i gatti anziani.', 'accettata'),
-- Richiesta rifiutata (Utente Gioggia Melowi ID 5 per Gatto Maurizio Costanzo ID 6)
(5, 6, 2, NULL, 1, 'Un gatto senza peli sarebbe perfetto per noi.', 'Pesci rossi', 0,
 'Lavoro da casa e potrei dedicargli molto tempo.', 'rifiutata');

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
