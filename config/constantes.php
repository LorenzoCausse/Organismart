<?php
    use Symfony\Component\Yaml\Yaml;

    $configFile = __DIR__ . "/config.yml";

    if (!file_exists($configFile)) {
        throw new Exception("Le fichier de configuration {$configFile} est introuvable.");
    }

    $config = Yaml::parseFile($configFile);

    $GLOBALS['config'] = $config;
?>