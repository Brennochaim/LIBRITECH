<?php  





class Usuario {
    // Atributos (Características do usuário)
    public $nome;
    public $usuario;
    public $senha;
    public $cpf;
    public $email;
    public $telefone;
    public $status;
    public $tipo;

    // Método para exibir os dados formatados (Ação)
    public function exibirUsuario() {
        return "<strong>Usuário:</strong> {$this->usuario} <br> 
                <strong>Senha:</strong> {$this->senha} <br>
                <strong>CPF:</strong> {$this->cpf}<br>
                <strong>Telefone:</strong> {$this->telefone}";
    }

    public function salvar (){
        return "Sucesso : o usuario '($this->nome)' foi processado e 
            esta pronto para o banco de dados"; 
    }

    public function listar() { 
        return "Logica : buscando a lista de todos os usuarios casdastrados";
         
    } 
   
    public function atualiza($id){
        return "logica : atualizando os dados de usuarios  ID: $id";
    }    
    public function excluir($id){
        return "logica : O usuario ID: $id  foi marcardo para exclusão ";
    }    

}









?>
