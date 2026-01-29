<?php
if(empty($cookie[" &&user"]) && isset($cookie["user"])){
    header("Location:connexion.php");
}
?>