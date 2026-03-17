<?php   
    require_once 'usuario.class.php'; 




if($_SERVER ["REQUEST_METHOD"]== "POST"){

    $novoUsuario = new Usuario(); 
    
    $novoUsuario->nome   = $_POST['txtnome'];
    $novoUsuario->usuario = $_POST['txtusuario'];
    $novoUsuario->senha = $_POST['txtsenha'];
    $novoUsuario->cpf  = $_POST['txtcpf'];
    $novoUsuario->email = $_POST['txtemail']; 
    $novoUsuario->telefone = $_POST['txttelefone'];
    $novoUsuario->tipo = $_POST['seltipo'];
    $novoUsuario->status = $_POST['hidstatus'];
    echo "<h2>Resultado do processamento</h2>"; 
    echo $novoUsuario->salvar(); 
    echo "<hr>";
    echo "<h3>Dados recebidos do Objeto</h3>"; 
    echo $novoUsuario->exibirUsuario(); 
    echo "<br> <br> <a href= 'cadastro_usuario.php'> Voltar ao Cadastro</a> ";  
} 
    else { 

         header("Location: cadastro_usuario.php");
    
     }










?>