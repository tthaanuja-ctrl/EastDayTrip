<?php

require_once "../db.php";

if (isset($_GET["id"])) {

    $id = (int) $_GET["id"];

    $sql = "DELETE FROM places WHERE id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {

        header("Location: admin.php?deleted=1");
        exit;

    } else {

        echo "Error deleting place.";

    }

    $stmt->close();

} else {

    echo "No place selected.";

}

?>