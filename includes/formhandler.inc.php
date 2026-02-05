<?php

//security, if the user manually tries to access this page without sending a post request the file will send them back to the index page
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $username = $_POST["username"];
    $pwd = $_POST["pwd"];
    $email = $_POST["email"];

    try {
        require_once "dbh.inc.php";

        //raw query
        $query = "INSERT INTO users (username, pwd, email) VALUES (:username, :pwd, :email)";
        //prepared statement
        $stmt = $pdo->prepare($query);
        $stmt-> bindParam(":username",$username);
        $stmt-> bindParam(":pwd", $pwd);
        $stmt-> bindParam(":email", $email);
        //adding the data to the prepared statement and executing the query
        $stmt-> execute();

        //stop the db connection and query to free resources
        $pdo = null;
        $stmt = null;

        header("Location: ../index.php");

        die();
    } catch (PDOException $e) {
        die("Query failed: " . $e->getMessage());
    }
} else {
    header("Location: ../index.php");
}