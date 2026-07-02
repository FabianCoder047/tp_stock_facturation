<?php

require_once __DIR__ . '/../config/database.php';

function getAllClients($search = '') {
    $conn = getConnection();

    if ($search !== '') {
        $search = mysqli_real_escape_string($conn, $search);
        $sql = "SELECT * FROM clients
                WHERE nom LIKE '%$search%'
                OR  telephone LIKE '%$search%'
                OR  email LIKE '%$search%'
                ORDER BY nom ASC";
    } else {
        $sql = "SELECT * FROM clients ORDER BY nom ASC";
    }

    $result  = mysqli_query($conn, $sql);
    $clients = [];

    while ($row = mysqli_fetch_assoc($result)) {
        $clients[] = $row;
    }

    mysqli_close($conn);
    return $clients;
}

function getClientById($id) {
    $conn = getConnection();
    $id   = (int) $id;

    $sql    = "SELECT * FROM clients WHERE id = $id";
    $result = mysqli_query($conn, $sql);
    $client = mysqli_fetch_assoc($result);

    mysqli_close($conn);
    return $client;
}

function insertClient($data) {
    $conn = getConnection();

    $nom       = mysqli_real_escape_string($conn, $data['nom']);
    $telephone = mysqli_real_escape_string($conn, $data['telephone']);
    $email     = mysqli_real_escape_string($conn, $data['email']);
    $adresse   = mysqli_real_escape_string($conn, $data['adresse']);
    $nif       = mysqli_real_escape_string($conn, $data['nif']);

    $sql = "INSERT INTO clients (nom, telephone, email, adresse, nif)
            VALUES ('$nom', '$telephone', '$email', '$adresse', '$nif')";

    $ok = mysqli_query($conn, $sql);
    mysqli_close($conn);
    return $ok;
}

function updateClient($id, $data) {
    $conn = getConnection();
    $id   = (int) $id;

    $nom       = mysqli_real_escape_string($conn, $data['nom']);
    $telephone = mysqli_real_escape_string($conn, $data['telephone']);
    $email     = mysqli_real_escape_string($conn, $data['email']);
    $adresse   = mysqli_real_escape_string($conn, $data['adresse']);
    $nif       = mysqli_real_escape_string($conn, $data['nif']);

    $sql = "UPDATE clients
            SET nom = '$nom', telephone = '$telephone', email = '$email',
                adresse = '$adresse', nif = '$nif'
            WHERE id = $id";

    $ok = mysqli_query($conn, $sql);
    mysqli_close($conn);
    return $ok;
}

function deleteClient($id) {
    $conn = getConnection();
    $id   = (int) $id;

    $sql = "DELETE FROM clients WHERE id = $id";
    $ok  = mysqli_query($conn, $sql);

    mysqli_close($conn);
    return $ok;
}

function countClients() {
    $conn   = getConnection();
    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM clients");
    $row    = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return $row['total'];
}

// Nombre de documents (proforma + facture) liés à un client — utile avant suppression

function countDocumentsClient($clientId) {
    $conn = getConnection();
    $clientId = (int) $clientId;

    $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM documents WHERE client_id = $clientId");
    $row    = mysqli_fetch_assoc($result);
    mysqli_close($conn);
    return $row['total'];
}
