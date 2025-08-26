<?php
session_start();
if (!isset($_SESSION["logado"]) || $_SESSION["tipo"] != "admin") {
    header("Location: login.php");
    exit;
}

include 'db/conn.php';

if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_aluno = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM alunos WHERE id = ?");
    $stmt->bind_param("i", $id_aluno);
    $stmt->execute();
    $stmt->close();
}

$conn->close();
header("Location: alunos.php");
exit;
?>
