<?php
require_once './classUser.php';
session_start();
$file = 'base.txt';



if (!isset($_SESSION['user_list'])) {
    $_SESSION['user_list'] = [];
}


if ($_SERVER['REQUEST_METHOD'] === 'POST' ) {
    
 
    $id = htmlspecialchars($_POST['id']);
    $username = htmlspecialchars($_POST['username']);
    $name = htmlspecialchars($_POST['name']);
    $surname = htmlspecialchars($_POST['surname']);
    $nif = htmlspecialchars($_POST['nif']);
    $age = htmlspecialchars($_POST['age']);


    $newUser = new User($id, $username, $name, $surname, $nif, $age);

   
    $_SESSION['user_list'][] = $newUser;
    

}
?>

<!DOCTYPE html>
<html lang="ca">
<head>
    <meta charset="UTF-8">
    <title>Gestió d'Usuaris amb Sessió</title>
</head>
<body>

    <header>
        <h1>Gestió d'Usuaris</h1>
    </header>


    <section class="user-form">
        <h2>👥 Afegir Nou Usuari</h2>
        <form method="POST" action="">
            <label for="id">ID:</label>
            <input type="text" id="id" name="id" required><br>

            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required><br>

            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required><br>

            <label for="surname">Surname:</label>
            <input type="text" id="surname" name="surname" required><br>

            <label for="nif">NIF:</label>
            <input type="text" id="nif" name="nif" required><br>

            <label for="age">Age:</label>
            <input type="text" id="age" name="age" required><br>
            
            <br>
            <input type="submit" value="Afegir Usuari">
        </form>
    </section>

    <section class="user-list">
        <h2>📋 Llista d'Usuaris</h2>
        <?php 
        if (!empty($_SESSION['user_list'])) {
            foreach ($_SESSION['user_list'] as $user) {
                echo "<p>" . $user->toString() . "</p>";
            }
        } else {
            echo "<p>No hi ha usuaris afegits encara.</p>";
        }
        ?>
    </section>
  
</body>
</html>