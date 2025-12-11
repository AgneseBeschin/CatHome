<?php
// Includiamo la configurazione per leggere le costanti
require_once __DIR__ . '/config.php';

// Class Database gestisce la connessione al database utilizzando il pattern Singleton.
class Database {
    
    private static $instance = null;
    private $connection;

    private function __construct() {
        // Tentativo di connessione usando le costanti di Config
        $this->connection = @new mysqli(
            Config::DB_HOST, 
            Config::DB_USER, 
            Config::DB_PASS, 
            Config::DB_NAME
        );

        // Controllo errori critico
        if ($this->connection->connect_error) {
            // Se DEBUG_MODE è attivo, mostriamo l'errore dettagliato
            if (Config::DEBUG_MODE) {
                die("Errore di connessione al Database: " . $this->connection->connect_error);
            } else {
                die("<h3>Servizio temporaneamente non disponibile.</h3>");
            }
        }

        // Impostazione Charset UTF8MB4 per supportare tutti i caratteri
        if (!$this->connection->set_charset("utf8mb4")) {
            error_log("Errore caricamento set caratteri utf8mb4: " . $this->connection->error);
        }
    }

    //Restituisce l'istanza singleton di database
    public static function getInstance() {
        if (self::$instance === null) {
            self::$instance = new Database();
        }
        return self::$instance;
    }

    //Restituisce la connessione 
    public function getConnection() {
        return $this->connection;
    }
    
    // Preveniamo la clonazione dell'istanza
    private function __clone() {}
}
?>