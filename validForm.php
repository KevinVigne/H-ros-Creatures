<?php
    var_dump($_POST);
    
    if((!empty($_POST['name'])) AND (!empty($_POST['email'])) AND (isset($_POST['message'])) AND (preg_match()) ){
        echo "<p> Votre formulaire a bien été envoyé ! prenom: $_POST[name] email : $_POST[email] message:  $_POST[message] </p>";
    }else{
        echo "<p> Merci de remplir le formulaire. </p>";
    }