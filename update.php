<?php
    // functie: update ziekmelding
    // auteur: Sven Boender

    require_once('functions.php');

    // Test of er op de wijzig-knop is gedrukt 
    if(isset($_POST['btn_wzg'])){

        // test of update gelukt is
        if(updateRecord($_POST) == true){
            echo "<script>alert('Docent is gewijzigd')</script>";
        } else {
            echo '<script>alert("Docent is NIET gewijzigd")</script>';
        }
    }

    // Test of id is meegegeven in de URL
    if(isset($_GET['id'])){  
        // Haal alle info van de betreffende id $_GET['id']
        $id = $_GET['id'];
        $row = getRecord($id);
    
        
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="style.css">
  <title>Wijzig Docent</title>
</head>
<body>
  <h2>Wijzig Docent</h2>
  <form method="post">
    
    <input type="hidden" id="id" name="id" required value="<?php echo $row['id']; ?>"><br>

    <label for="soort">Docent:</label>
    <input type="text" id="docent" name="docent" required value="<?php echo $row['docent']; ?>"><br>

    <label for="stijl">Aanwezig:</label>
    <input type="text" id="aanwezig" name="aanwezig" required value="<?php echo $row['aanwezig']; ?>"><br>

    <label for="alcohol">Datumtijd:</label>
    <input type="number" id="datumtijd" name="datumtijd" required value="<?php echo $row['datumtijd']; ?>"><br>


    <input type="submit" name="btn_wzg" value="Wijzig">
  </form>
  <br><br>
  <a href='index.php'>Home</a>
</body>
</html>

<?php
    } else {
        echo "Geen id opgegeven<br>";
    }
?>