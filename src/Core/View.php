<?php

namespace App\Core;
class View
{
    public static function render(string $templateName, array $data = []): string
    {

        // 1. Costruzione del percorso assoluto
        $templatePath = __DIR__ . '/../../templates/' . $templateName;

        // 2. Verifica esistenza del file template
        if (!file_exists($templatePath)) {
            die("Errore MVC: Il template '$templateName' non è stato trovato nel percorso: $templatePath");
        }

        extract($data);

        // 4. Start Output Buffering
        // This tells PHP: "Don't send the following HTML to the browser yet. Hold it in memory."
        ob_start();

        // 5. Require the template file
        // Because output buffering is on, the HTML and PHP inside this file get executed
        // and captured into the buffer instead of printing to the screen.
        require $templatePath;

        // 6. Return the captured buffer and clear it from memory
        return ob_get_clean();
    }
}