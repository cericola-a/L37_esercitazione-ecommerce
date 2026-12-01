<?php

include '../layout.php';

ob_start();
?>

<h1> Modifica il prodotto </h1>


<form method="POST">
    <input class="form-control" type="text" name="nome" placeholder="Scrivi il nome del prodotto...">
    <input class="form-control" type="number" name="prezzo" placeholder="Prezzo">
    <select class="form-control" name="categoria">
        <option value="software">Software</option>
        <option value="hardware">Hardware</option>
    </select>
    <select class="form-control" name="disponibile">
        <option value="1">Si</option>
        <option value="0">No</option>
    </select>

    <input class="form-control" type="text" name="img" placeholder="Link immagine">

    <textarea class="form-control" name="descrizione" placeholder="Scrivi la descrizione del prodotto"></textarea>

    <button class="btn btn-primary">Salva</button>
</form>


<?php
function creaProdotto()
{
    $conn = new Connection('ecommerce', 'user', 'password');
    $db = $conn->getConnection();
    $campiAspettati = ['id','nome', 'prezzo', 'categoria', 'disponibile', 'img', 'descrizione'];

    $esito = verificaCampi($campiAspettati); //creo la variabile valori che conterrà l'array dei valori data dalla funzione

    //destrutturazione dell'array valori così mi preparo già le variabili con i contenuti di $_POST da utilizzare nella query di inserimento del prodotto nel db
    if (!$esito['success']) {
        return;
    }

    [$nome, $prezzo, $categoria, $disponibile, $img, $descrizione] = $esito['campi'];

    
    $prezzo = (float) $prezzo;

    try {

        //query inserimento TODO
        $query = "INSERT INTO prodotti (nome, descrizione, categoria, prezzo, disponibile, nome_img) VALUE (:nome, :descrizione, :categoria, :prezzo, :disponibile, :img)";

        $sql = $db->prepare($query);

        $sql->bindParam(':nome', $nome);
        $sql->bindParam(':descrizione', $descrizione);
        $sql->bindParam(':categoria', $categoria);
        $sql->bindParam(':prezzo', $prezzo);
        $sql->bindParam(':disponibile', $disponibile);
        $sql->bindParam(':img', $img);


        $sql->execute();
    } catch (PDOException $e) {
        echo $e->getMessage();
    }


}

creaProdotto();


$content = ob_get_clean();
layout($content, 'Crea Prodotto');

