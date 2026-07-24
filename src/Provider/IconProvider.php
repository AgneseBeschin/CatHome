<?php

namespace App\Provider;

class IconProvider
{
    private const ICONS_DIR = __DIR__ . '/../../public/icons/';

    private static array $cache = [];

    public static function get(string $name): string
    {
        if (!isset(self::$cache[$name])) {
            $path = self::ICONS_DIR . $name . '.svg';

            if (!file_exists($path)) {
                die("Errore IconProvider: l'icona '$name' non è stata trovata nel percorso: $path");
            }

            self::$cache[$name] = file_get_contents($path);
        }

        return self::$cache[$name];
    }
}
