

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> 

    <title>LibriTech - Novo Usuario</title> 
        <style>
            body { font-family: 'Segoe UI', sans-serif; background-color: #f0f2f5;
    display: flex; justify-content: center; padding: 20px; }

    .card { background: white; padding: 25px; border-radius: 8px; box-
    shadow: 0 2px 10px rgba(0,0,0,0.1); width: 100%; max-width: 450px; }

    h2 { color: #1a73e8; text-align: center; }
    label { display: block; margin-top: 10px; font-weight: bold; color:
    #555; }
    input, select { width: 100%; padding: 10px; margin-top: 5px; border:
    1px solid #ddd; border-radius: 4px; box-sizing: border-box; }
    .btn-salvar { background-color: #1a73e8; color: white; border: none;
    padding: 12px; margin-top: 20px; width: 100%; cursor: pointer; font-size: 16px;
    border-radius: 4px; }
    .btn-salvar:hover { background-color: #1557b0; }
    </style>
    </style>
</head>
    <body>
        <div class ="card" >   
            <h2> Cadastro de usuario</h2>
            
            <form action="processa_usuario.php" method="POST">
                

                <label > Nome completo : </label>
                <input type="text" name= "txtnome" require> 
                
                <label > Login de Usuario</label>
                <input type="text" name= "txtusuario"require>
                
                <label >Senha</label>
                <input type="password" name= "txtsenha" require>
                
                <label >CPF:</label>
                <input type="text" name="txtcpf" require >
                
                <label >E-mail</label>
                
                <input type="email" name= "txtemail" require>
                
                <label >Telefone</label>
                <input type="text" name = "txttelefone">
                
                <label >Tipo de perfil</label>
                <select name="seltipo" > 
                    
                <option value="aluno">Aluno</option> 
                <option value="bibliotecario">Bibliotecario</option>
                </select>
                
                <input type="hidden" name= "hidstatus" value ="1">
                <button type= "submit" class= "btn-salvar">cadastrar no sistema</button>    
            </form>
                


        </div>
    </body>

</html>










