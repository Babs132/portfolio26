<?php
    try{
        $bdd = new PDO('mysql:host=localhost;dbname=saba5071_userBd;charset=utf8','saba5071_userBd','mdp',array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
    }
    catch(Exception $e)
    {
        die('Erreur: '.$e->getMessage());
    }
?>
