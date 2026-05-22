<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>CyberStore Login</title>

<style>

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body{
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    background: linear-gradient(white,  #6388d3);
}

.container{
    width: 500px;
    padding: 60px;
    border-radius: 20px;

    background-color: white;

    box-shadow: 0 0 30px rgba(0,0,0,0.7);

    backdrop-filter: blur(8px);

    display: flex;
    flex-direction: column;
    align-items: center;
}

.logo{
    width: 220px;
    height: auto;
    margin-bottom: 20px;

    filter: drop-shadow(0 0 15px #0033ff);

    transition: 0.3s;
}

.logo:hover{
    transform: scale(1.05);
}

.titulo-login{
    color: #003366;
    font-size: 32px;
    margin-bottom: 25px;
    letter-spacing: 2px;
}

input{
    width: 100%;
    padding: 14px;
    margin-bottom: 15px;

    border: none;
    border-radius: 10px;
    outline: none;

    font-size: 16px;

    background: #dce7ff;

    transition: 0.3s;
}

input:focus{
    border: 2px solid #1e90ff;
    box-shadow: 0 0 12px #1e90ff;
}

button{
    width: 100%;
    padding: 14px;

    border: none;
    border-radius: 10px;

    color: white;

    font-size: 18px;
    font-weight: bold;

    cursor: pointer;

    transition: 0.3s;

    margin-top: 10px;
}

.btn-login{
    background: #003366;
}

.btn-login:hover{
    background: #0055aa;

    transform: scale(1.03);

    box-shadow: 0 0 15px #1e90ff;
}

.btn-cadastro{
    background: #00a86b;
}

.btn-cadastro:hover{
    background: #00c27a;

    transform: scale(1.03);

    box-shadow: 0 0 15px #00ff99;
}

</style>
</head>
<script>

function entrar(){

    let usuario = document.getElementById("usuario").value;
    let senha = document.getElementById("senha").value;

    if(usuario == "apollo" && senha == "gabriel"){

        window.location.href = "/pagina";

    }else{

        alert("Usuário ou senha incorretos!");

    }

}

function cadastrar(){

    window.location.href = "/cadastro";

}

</script>

<body>

    <div class="container">

        <img src="./image/logo.png" alt="Logo CyberStore" class="logo">

        <h1 class="titulo-login">LOGIN</h1>

        <input type="text" id="usuario" placeholder="Usuário">

        <input type="password" id="senha" placeholder="Senha">

        <button class="btn-login" onclick="entrar()">Entrar</button>

        <button class="btn-cadastro" onclick="cadastrar()">Cadastrar</button>
    </div>

</body>
</html>