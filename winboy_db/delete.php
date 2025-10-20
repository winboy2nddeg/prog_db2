<?php
include "db_connection/db_con.php"; // include database connection

// Check if ID is provided
if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Delete query
    $sql = "DELETE FROM win_db WHERE id = $id";

    if ($conn->query($sql) === TRUE) {
        // Redirect back to index after delete
        header("Location: index.php?msg=deleted");
        exit;
    } else {
        echo "Error deleting record: " . $conn->error;
    }
} else {
    echo "Invalid request.";
}
?>