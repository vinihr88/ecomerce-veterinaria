<?php
session_start();
include("conexao.php");

$email = isset($_POST['email']) ? trim($_POST['email']) : '';
$senha = isset($_POST['senha']) ? trim($_POST['senha']) : '';

$sql = "SELECT * FROM usuarios WHERE email='$email' AND senha='$senha'";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0){
    $_SESSION['usuario'] = $email;
    header("Location: dashboard.php");
    exit;
} else {
    if (!$result) {
        // Erro na consulta (por exemplo, tabela 'usuarios' inexistente)
        echo "Erro ao verificar login. Verifique se a tabela 'usuarios' existe no banco 'clinica_vet'.<br>";
        echo "Detalhe técnico: " . $conn->error;
    } else {
        echo "Login inválido!";
    }
}
?>