<?php
    /**
     * Connexions à la base de données
     */
    class Database
    {
        public static function getInstance()
        {
            try
            {
                $dbPath = __DIR__ . '/../../mglsi_news.sqlite';
                $bdd = new PDO('sqlite:' . $dbPath);
                $bdd->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            }
            catch (PDOException $e)
            {
                echo "Erreur de connexion à la base de données : ".$e->getMessage();
                $bdd = null;
            }
            
            return $bdd;
        }
    }
?>
