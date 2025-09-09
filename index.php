<?php
    require_once 'partials/head.php';
    require_once 'data.php';
?>
<div class="container border border-warning">
<?php
    
    if (isset($heros)){
        foreach($heros as $value){
            
                echo "<p class = 'col'>$value[name]</p>";
                echo "<img src='public/img/$value[picture]' alt = 'Image de $value[name]' >";
                echo "<a href='hero.php?id=$value[id]' class='btn btn-warning-subtle'>En savoir plus</a>";
            }
            
    }else{
            echo "<p>Aucun personnage disponible, ils sont tous en mission.</p>";
    }
        
?>

</div>
<?php
    require_once 'partials/footer.php';
?>
