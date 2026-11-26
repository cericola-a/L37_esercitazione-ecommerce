<?php
include __DIR__ . '/config.php';
include BASE_PATH . '/includes/Connection.php';

function layout($content, $titoloPagina){

include BASE_PATH . '/includes/header.php';
include BASE_PATH . '/includes/navbar.php';




echo $content;

include BASE_PATH . '/includes/footer.php';



};


function verificaCampi(array $fields){
    
foreach($fields as $campo){
    $campiMancanti = false;
    if(!isset($_POST[$campo])){
        $campiMancanti = true;
        echo "<div>Campo $campo non inviato!</div>";
    }

    if(empty($_POST[$campo]) && !$campiMancanti){

        echo "<div>Campo $campo non inviato!</div>";
    }
}
}