<?php
    use Symfony\Component\Yaml\Yaml;

    $configFile = __DIR__ . "/config.yml";

    if (!file_exists($configFile)) {
        throw new Exception("Le fichier de configuration {$configFile} est introuvable.");
    }

    $config = Yaml::parseFile($configFile);

    define('DB_HOST', $config['db']['host']);
    define('DB_NAME', $config['db']['name']);
    define('DB_USER', $config['db']['user']);
    define('DB_PASS', $config['db']['password']);
    define('DB_PREFIXE', $config['db']['prefixe_table']);

    define('WEBSITE_TITLE', $config['website']['title']);
    define('WEBSITE_VERSION', $config['website']['version']);
    define('WEBSITE_DESCRIPTION', $config['website']['description']);
    define('WEBSITE_LANGUAGE', $config['website']['language']);

    define('LOGO', 'images\organismart _LOGO.png');
    define('LOGO2', 'images\organismart _LOGO2.png');

    define('GOOGLE_ANALYTICS_ID', $config['google']['analytics_id']);

    define('SMTP_HOST', $config['smtp']['host']);
    define('SMTP_PORT', $config['smtp']['port']);
    define('SMTP_USER', $config['smtp']['username']);
    define('SMTP_PASS', $config['smtp']['password']);
    define('SMTP_FROM_NAME', $config['smtp']['from_name']);

?>