<?php
    try {
        // chaine de connexion à la base de données
        $dsn = 'mysql:host=localhost;dbname=stagelog_db;charset=utf8';

        // option de connexion encodage UTF8 pour MySQL
        $options = [
            PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ];

        // création d'une instance de connexion à la base de données et ouverture de la connexion
        $pdo = new PDO($dsn, 'stagelog_app', 'StageLog2026!', $options);
    }
    catch (PDOException $e) {
        $msg = 'ERREUR PDO dans ' . $e->getFile() . ' : ' . $e->getLine() . ' : ' . $e->getMessage();
        die($msg);
    }