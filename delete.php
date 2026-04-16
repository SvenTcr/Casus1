<?php
// auteur: Sven Boender
// functie: verwijder op basis van de id
include 'functions.php';

// Haal record uit de database
if(isset($_GET['id'])){

    // test of insert gelukt is
    if(deleteRecord($_GET['id']) == true){
        echo '<script>alert("Docent: ' . $_GET['id'] . ' is verwijderd")</script>';
        echo "<script> location.replace('index.php'); </script>";
    } else {
        echo '<script>alert("Docent is NIET verwijderd")</script>';
    }
}
?>
