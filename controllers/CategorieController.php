<?php

require_once __DIR__ . '/../config/database.php';

function getAllCategories() {
    $conn = getConnection();
    $sql  = "SELECT * FROM categories ORDER BY nom ASC";
    $result = mysqli_query($conn, $sql);

    $categories = [];
    while ($row = mysqli_fetch_assoc($result)) {
        $categories[] = $row;
    }

    mysqli_close($conn);
    return $categories;
}

function getCategorieById($id) {
    $conn = getConnection();
    $id   = (int) $id;

    $sql    = "SELECT * FROM categories WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $cat    = mysqli_fetch_assoc($result);

    mysqli_close($conn);
    return $cat;
}

function insertCategorie($nom) {
    $conn = getConnection();
    $nom  = mysqli_real_escape_string($conn, $nom);

    $sql = "INSERT INTO categories (nom) VALUES ('$nom')";
    $ok  = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $ok;
}

function updateCategorie($id, $nom) {
    $conn = getConnection();
    $id   = (int) $id;
    $nom  = mysqli_real_escape_string($conn, $nom);

    $sql = "UPDATE categories SET nom = '$nom' WHERE id = $id";
    $ok  = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $ok;
}

function deleteCategorie($id) {
    $conn = getConnection();
    $id   = (int) $id;

    $sql = "DELETE FROM categories WHERE id = $id";
    $ok  = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $ok;
}
