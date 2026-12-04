<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/Connection.php';
require_once BASE_PATH . '/classes/Auth.php';
require_once BASE_PATH . '/classes/CartSession.php';

$authUrls = [
        'login' => BASE_URL . '/login.php',
        'register' => BASE_URL . '/register.php',
        'dashboard' => BASE_URL . '/admin/dashboard.php'
    ];

    $connData = [
        'dbName' => 'ecommerce',
        'dbUser' => 'user',
        'dbPassword' => 'password',
    ];

    $auth = new Auth($connData, $authUrls);


function layout($content, $titoloPagina)
{
    global $auth;
    include BASE_PATH . '/includes/header.php';
    include BASE_PATH . '/includes/navbar.php';

    CartSession::setupCart();

    ErrorHelper::renderMessage();


    echo $content;

    include BASE_PATH . '/includes/footer.php';



}





function verificaCampi(array $fields)
{


    $campiCorretti = []; //creo l'array vuoto per contenere i valori che inserisco dopo con il foreach

    foreach ($fields as $campo) {
        if (!isset($_POST[$campo])) {

            echo "<div>Campo $campo non inviato!</div>";
        } else if (empty($_POST[$campo]) && $_POST[$campo] === '') {
            echo "<div>Campo $campo non inviato!</div>";
        } else {

            $campiCorretti[] = $_POST[$campo]; //dopo il controllo di ogni campo il suo contenuto deve essere aggiunto all'array
        }


    }

    return [
        'success' => count($fields) === count($campiCorretti),
        'campi' => $campiCorretti
    ];

}
;

function getProducts()
{
    $conn = new Connection('ecommerce', 'user', 'password');
    $db = $conn->getConnection();
    $campiAspettati = ['nome', 'prezzo', 'categoria', 'disponibile', 'img', 'descrizione'];


    try {


        $sql = "SELECT * FROM prodotti ORDER BY nome ASC";

        $query = $db->query($sql);

        return $query->fetchAll();


    } catch (PDOException $e) {
        echo $e->getMessage();
    }


}


function getProductsById(int $id)
{
    $conn = new Connection('ecommerce', 'user', 'password');
    $db = $conn->getConnection();



    try {


        $sql = "SELECT * FROM prodotti WHERE id = $id";

        $query = $db->query($sql);

        return $query->fetch();


    } catch (PDOException $e) {
        echo $e->getMessage();
    }

}


function deleteProductById($id)
{
    $conn = new Connection('ecommerce', 'user', 'password');
    $db = $conn->getConnection();
    if (!$id) {
        return;
    }
    try {

        $sql = "DELETE FROM prodotti WHERE id=$id";

        $query = $db->query($sql);
        return true;

    } catch (PDOException $e) {
        echo $e->getMessage();
        return false;
    }
}


function getProductList(...$ids)
{
    $conn = new Connection('ecommerce', 'user', 'password');
    $db = $conn->getConnection();

    $idString = implode(', ', $ids);

    try {


        $sql = "SELECT * FROM prodotti WHERE id IN ($idString)";

        $query = $db->query($sql);

        return $query->fetchAll();


    } catch (PDOException $e) {
        echo $e->getMessage();
    }

}

