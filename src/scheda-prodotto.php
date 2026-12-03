<?php

include './layout.php';

ob_start();
?>

<h1 class="text-center"> Dettaglio Prodotto </h1>





<?php

$content = ob_get_clean();
layout($content, 'Dettaglio Prodotto');


