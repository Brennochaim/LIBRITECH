<?php
require_once 'usuario.class.php';

// Capturando os dados via superglobal $_POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    //$usuario = $_POST['txtlogin'];
    //$senha = $_POST['txtsenha'];

    $usuario = new Usuario();
    $usuario->usuario = $_POST['txtlogin'];
    $usuario->senha = $_POST['txtsenha'];


    // Por enquanto, uma validação simples (teoria de decisão)
    if ($usuario->usuario == "admin" && $usuario->senha == "1234") {
        echo "<h1>Bem-vindo ao LibriTech, {$usuario->usuario}!</h1>";
        echo $usuario->exibirUsuario();
        echo "<p><a href='cadastro_usuario.php'>Ir para Cadastro de Usuários</a></p>";
    } else {
        echo "<h1 style='color:red;'>Falha na autenticação!</h1>";
        echo "<a href='login.php'>Voltar</a>";
    }
}
?>
