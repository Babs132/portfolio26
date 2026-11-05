<?php
    try{
        $bdd = new PDO('mysql:host=localhost;dbname=logo2switch_stock;charset=utf8','logo2switch_bdd','mdp',array(PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION));
    }
    catch(Exception $e)
    {
        die('Erreur: '.$e->getMessage());
    }
?>
