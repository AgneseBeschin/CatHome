<?php

namespace App\Core;
class View
{
    public static function render(string $templateName, array $data = []): string
    {

        $templatePath = __DIR__ . '/../../templates/' . $templateName;

        if (!file_exists($templatePath)) {
            die("Errore MVC: Il template '$templateName' non è stato trovato nel percorso: $templatePath");
        }

        extract($data);

        // l'output del template finisce nel buffer invece che nella risposta
        ob_start();
        require $templatePath;

        return ob_get_clean();
    }
}