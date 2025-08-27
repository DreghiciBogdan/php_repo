<?php
require_once __DIR__ . '/../routes/UserRoutes.php';
$baseUrl = '/Php-internship/views/users';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Users</title>
</head>
    <body>
        <h3>Get users</h3>
            <form method="post" action="/Php-internship/views/users">
                <button type="submit" name="getUsers">Get Users</button>
            </form>


        <h3>Get user</h3>
            <form method="post" action="<?= $baseUrl ?>">
                <p>User ID</p>
                <label for="userId">
                    <input type="text" id="userId" name="userId">
                </label>
                <button type="submit" name="getUser">Get user</button>
            </form>


        <h3> Create user</h3>
            <form method="post" action="<?= $baseUrl ?>">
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
            <form method="post" action="<?= $baseUrl ?>">
                <p>User ID</p>
                <label for="userID">
                    <input type="text" id="userId" name="userId">
                </label>
                <button type="submit" name="deleteUser">Delete user</button>
            </form>


        <h3> Update user</h3>
            <form method="post" action="<?= $baseUrl ?>">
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
