<?php
// includes/db_connect.php

require_once 'config/database.php';

function submitForm($data) {
    $database = new Database();
    $db = $database->getConnection();
    
    $query = "INSERT INTO form_submissions (form_data) VALUES (:form_data)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(":form_data", json_encode($data));
    
    return $stmt->execute();
}
?>