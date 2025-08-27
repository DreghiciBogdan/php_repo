<?php
$pdo = require __DIR__ . '/db.php';

function getUsers($pdo)
{
    $sql = "SELECT * FROM User";
    $result = $pdo->prepare($sql);
    $result->execute();

    if ($result->rowCount() > 0) {
        while ($row = $result->fetch(PDO::FETCH_ASSOC)) {
            echo "id: " . $row["id"] . " - Name: " . $row["username"] . " - Email: " . $row["email"] . "<br>";
        }
    } else {
        echo "0 users found";
    }
}
function getUser($pdo, $id)
{
    $sql = "SELECT * FROM User WHERE id = :id";
    $result = $pdo->prepare($sql);
    $result->execute(['id' => $id]);

    if ($result->rowCount() > 0) {
        $result = $result->fetch(PDO::FETCH_ASSOC);
        echo "id: " . $result["id"] . " - Name: " . $result["username"] . "<br>";
    } else {
        echo "User ID does not exist";
    }
}

function createUser($pdo, $username, $email){
    $sql = "INSERT INTO User (username, email) VALUES (:username, :email)";
    $result = $pdo->prepare($sql);

    try {
        $result->execute(['username' => $username, 'email' => $email]);
        echo "New user creatd succesfully";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }

}

function deleteUser($pdo, $id){
    $sql = "DELETE FROM User WHERE id = :id";
    $result = $pdo->prepare($sql);

    try {
        $result->execute(['id' => $id]);
        echo "User deleted succesfully";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}

function updateUser($pdo, $id, $username, $email){
    $sql = "UPDATE User SET username = :username, email = :email WHERE id = :id";
    $result = $pdo->prepare($sql);

    try{
        $result->execute(['username' => $username, 'email' => $email, 'id' => $id]);
        echo "User updated succesfully";
    } catch (PDOException $e) {
        echo "Error: " . $e->getMessage();
    }
}
if (isset($_POST['getUsers'])) {
    getUsers($pdo);
}
if (isset($_POST['getUser'])) {
    getUser($pdo, $_POST['userId']);
}
if (isset($_POST['createUser'])) {
    createUser($pdo, $_POST['username'], $_POST['email']);
}
if (isset($_POST['deleteUser'])) {
    deleteUser($pdo, $_POST['userId']);
}
if (isset($_POST['updateUser'])) {
    updateUser($pdo, $_POST['userId'], $_POST['username'], $_POST['email']);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
</head>
    <body>
    <?php $self = htmlspecialchars($_SERVER["PHP_SELF"]); ?>

        <h3>Get users</h3>
            <form method="post" action="<?= $self ?>">
                <button type="submit" name="getUsers">Get Users</button>
            </form>


        <h3>Get user</h3>
            <form method="post" action="<?= $self ?>">
                <p>User ID</p>
                <label for="userId">
                    <input type="text" id="userId" name="userId">
                </label>
                <button type="submit" name="getUser">Get user</button>
            </form>


        <h3> Create user</h3>
            <form method="post" action="<?= $self ?>">
                <p>Username</p>
                <label for="username">
                    <input type="text" id="username" name="username">
                </label>
                <p>Email</p>
                <label for="email">
                    <input type="text" id="email" name="email">
                </label>
                <button type="submit" name="createUser">Create user</button>
            </form>


        <h3> Delete user</h3>
            <form method="post" action="<?= $self ?>">
                <p>User ID</p>
                <label for="userID">
                    <input type="text" id="userId" name="userId">
                </label>
                <button type="submit" name="deleteUser">Delete user</button>
            </form>


        <h3> Update user</h3>
            <form method="post" action="<?= $self ?>">
                <p>User ID</p>
                <label for="userId">
                    <input type="text" id="userId" name="userId">
                </label>
                <p>Username</p>
                <label for="username">
                    <input type="text" id="username" name="username">
                </label>
                <p>Email</p>
                <label for="email">
                    <input type="text" id="email" name="email">
                </label>
                <button type="submit" name="updateUser">Update user</button>
            </form>

    </body>
</html>
