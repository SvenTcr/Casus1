<?php
    // functie: formulier en dbinsert docent
    // auteur: Sven Boender

    echo "<h1>Insert Docent</h1>";

    require_once('functions.php');
	 
    // Test of er op de insert-knop is gedrukt 
    if(isset($_POST) && isset($_POST['btn_ins'])){

        // test of insert gelukt is
        if(insertRecord($_POST) == true){
            echo "<script>alert('Docent is toegevoegd')</script>";
        } else {
            echo '<script>alert("Docent is NIET toegevoegd")</script>';
        }
    }
?>
<html>
    <body>
        <form method="post">

        <label for="soort">Docent:</label>
        <input type="text" id="docent" name="docent" required><br>

        <!-- Dropdown menu -->
 <label for="aanwezig">Aanwezigheid:</label>
 <select id="aanwezig" name="aanwezig" required>
    <option value="">Selecteer aanwezigheid</option>
    <option value="Ja">Ja</option>
    <option value="Nee">Nee</option>
 </select> <br>

        <label for="datumtijd">Datumtijd:</label>
        <input type="datetime-local" id="datumtijd" name="datumtijd" value="<?php echo date('Y-m-d\TH:i'); ?>" required><br>

        <br>

        <input type="submit" name="btn_ins" value="Insert">
        </form>
        
        <br><br>
        <a href='index.php'>Home</a>
    </body>
</html>