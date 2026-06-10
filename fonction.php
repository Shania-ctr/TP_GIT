<?php
function dbconnect()
{
    static $connect = null;

    if ($connect === null) {
        $connect = mysqli_connect('localhost', 'root', '', 'employees');

        if (!$connect) {
            die('Erreur de connexion à la base de données : ' . mysqli_connect_error());
        }

        mysqli_set_charset($connect, 'utf8mb4');
    }

    return $connect;
}

function get_liste_departements()
{
    $sql =" SELECT * FROM departments";
    $users_req = mysqli_query(dbconnect(), $sql);
    $result = array();
    while ($user = mysqli_fetch_assoc($users_req)) {
        $result[] = $user;
    }
    mysqli_free_result($users_req);
    return $result;
}

?>