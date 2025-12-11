<?php
class View {
    public static function render(string $templateName, array $data = []): string {
        
        // 1. Costruzione del percorso assoluto
        $templatePath = __DIR__ . '/../html/' . $templateName;

        // 2. Verifica esistenza del file template
        if (!file_exists($templatePath)) {
            die("Errore MVC: Il template '$templateName' non è stato trovato nel percorso: $templatePath");
        }

        // 3. Caricamento del contenuto HTML grezzo
        $content = file_get_contents($templatePath);

        // 4. Motore di Sostituzione (The Engine)
        foreach ($data as $key => $value) {
            if (is_string($value) || is_numeric($value)) {
                $placeholder = "[$key]";
                $content = str_replace($placeholder, $value, $content);
            }
        }
        return $content;
    }
}
?>