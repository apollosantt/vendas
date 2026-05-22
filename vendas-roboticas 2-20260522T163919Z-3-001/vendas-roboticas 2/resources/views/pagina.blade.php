<!DOCTYPE html>
<html lang="pt-BR">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cyber Robotica </title>

<style>

*{
    margin: 0;
    padding: 0;
    box-sizing: border-box;
    font-family: Arial, Helvetica, sans-serif;
}

body{
    background: #0a0f1f;
    color: white;
}

/* MENU */

header{
    width: 100%;
    padding: 20px 8%;

    display: flex;
    justify-content: space-between;
    align-items: center;

    background: rgba(0,0,0,0.7);

    position: fixed;
    top: 0;

    backdrop-filter: blur(10px);

    z-index: 1000;
}

.logo{
    font-size: 30px;
    font-weight: bold;
    color: #00bfff;

    text-shadow: 0 0 15px #00bfff;
}

nav a{
    color: white;
    text-decoration: none;
    margin-left: 25px;
    transition: 0.3s;
}

nav a:hover{
    color: #00bfff;
}

/* HERO */

.hero{
    position: relative;

    height: 100vh;

    display: flex;
    justify-content: center;
    align-items: center;

    overflow: hidden;
}

.video-bg{
    position: absolute;

    top: 0;
    left: 0;

    width: 100%;
    height: 100%;

    object-fit: cover;

    z-index: -2;
}

.overlay{
    position: absolute;

    width: 100%;
    height: 100%;

    background: rgba(0,0,0,0.65);

    z-index: -1;
}

.hero-content{
    text-align: center;
    padding: 20px;
}

.hero h1{
    font-size: 70px;
    margin-bottom: 20px;

    text-shadow: 0 0 20px #00bfff;
}

.hero p{
    font-size: 22px;
    margin-bottom: 30px;
    max-width: 700px;
}

.btn{
    padding: 15px 35px;

    background: #00bfff;
    color: white;

    border: none;
    border-radius: 10px;

    font-size: 18px;
    cursor: pointer;

    transition: 0.3s;
}

.btn:hover{
    transform: scale(1.05);

    box-shadow: 0 0 20px #00bfff;
}

/* PRODUTOS */

.produtos{
    padding: 120px 8%;
}

.titulo{
    text-align: center;
    font-size: 45px;
    margin-bottom: 50px;

    color: #00bfff;
}

.cards{
    display: flex;
    gap: 30px;
    flex-wrap: wrap;
    justify-content: center;
}

.card{
    width: 300px;

    background: #11182e;

    border-radius: 20px;

    overflow: hidden;

    transition: 0.3s;

    box-shadow: 0 0 20px rgba(0,191,255,0.2);
}

.card:hover{
    transform: translateY(-10px);

    box-shadow: 0 0 25px #00bfff;
}

.card img{
    width: 100%;
    height: 220px;
    object-fit: cover;
}

.card-content{
    padding: 20px;
}

.card h3{
    margin-bottom: 10px;
    color: #00bfff;
}

.preco{
    font-size: 24px;
    margin: 15px 0;
    font-weight: bold;
}

.card button{
    width: 100%;
    padding: 12px;

    border: none;
    border-radius: 10px;

    background: #00bfff;
    color: white;

    font-size: 16px;
    cursor: pointer;

    transition: 0.3s;
}

.card button:hover{
    background: #009acd;

    box-shadow: 0 0 15px #00bfff;
}

/* SOBRE */

.sobre{
    padding: 100px 8%;
    text-align: center;

    background: #11182e;
}

.sobre p{
    max-width: 900px;
    margin: auto;

    line-height: 1.8;

    font-size: 18px;
}

/* FOOTER */

footer{
    text-align: center;
    padding: 25px;

    background: black;
    color: #888;
}

/* RESPONSIVO */

@media(max-width: 768px){

    .hero h1{
        font-size: 40px;
    }

    .hero p{
        font-size: 18px;
    }

    nav{
        display: none;
    }

}

/* MENU LINKS */

nav{
    display: flex;
    align-items: center;
    gap: 20px;
}

nav a{
    color: white;
    text-decoration: none;

    font-size: 15px;
    font-weight: 500;

    padding: 10px 18px;

    border: 2px solid #00bfff;
    border-radius: 8px;

    background: rgba(0,191,255,0.08);

    box-shadow: 0 0 10px rgba(0,191,255,0.5);

    transition: 0.3s;
}

/* EFEITO AO PASSAR */

nav a:hover{
    background: #00bfff;

    color: black;

    transform: translateY(-3px);

    box-shadow:
    0 0 15px #00bfff,
    0 0 30px #00bfff;
}

</style>
</head>

<body>

<!-- MENU -->

<header>

    <div class="logo">CYBERSTORE</div>

    <nav>
     <a href="#">inicio</a>
     <a href="#robos">Robôs</a>
      <a href="/roboticas">Login</a>
      <a href="/modo-IA">Modo-IA</a>
    </nav>

</header>

<!-- HERO -->

<section class="hero">

    <!-- VIDEO DE FUNDO -->
    <video autoplay muted loop playsinline class="video-bg">
        <source src="image/Video.mp4" type="video/mp4">
    </video>

    <!-- ESCURECER VIDEO -->
    <div class="overlay"></div>

    <!-- TEXTO -->
    <div class="hero-content">

        <h1>BEM VINDOS</h1>

        <h1>O FUTURO COMEÇA AGORA</h1>


    </div>

</section>

<!-- PRODUTOS -->

<section class="produtos" id="robos">

    <h2 class="titulo">ROBÔS EM DESTAQUE</h2>

    <div class="cards">

<div class="cards">

    <!-- ROBÔ HUMANOIDE -->

    <div class="card">

        <img src="https://images.unsplash.com/photo-1485827404703-89b55fcc595e?q=80&w=1000">

        <div class="card-content">

            <h3>Robô Humanoide</h3>

            <p>
                Inteligência artificial avançada para automação moderna.
            </p>

            <button onclick="window.location.href='/robo-humanoide'">
                Comprar
            </button>

        </div>

    </div>

    <!-- PRÓTESES BIÔNICAS -->

    <div class="card">

        <img src="https://bionicenter.com.br/wp-content/uploads/2020/09/como-funciona-proteses-bionicas-2-1.jpg">

        <div class="card-content">

            <h3>Próteses Biônicas</h3>

            <p>
                Precisão industrial para montagem e automação.
            </p>

            <button onclick="window.location.href='/proteses'">
                Comprar
            </button>

        </div>

    </div>

</div>

        <div class="card">

          <img src="./image/tecnologia.png" alt="Logo CyberStore" class="logo">

            <div class="card-content">

                <h3>“Tecnologias Imersivas e Inteligentes”</h3>

                <p>
                    Tecnologia Futurista Integrada para experiências imersivas.
                </p>

                <button>Comprar</button>

            </div>

        </div>

    </div>

</section>

<!-- SOBRE -->

<section class="sobre">

    <h2 class="titulo">SOBRE A EMPRESA</h2>

    <p>
        A Cyber Robotics é especializada em robótica avançada,
        inteligência artificial e automação.
        Trabalhamos com venda de robôs, peças eletrônicas e
        tecnologias futuristas para empresas e desenvolvedores.
    </p>

</section>

<!-- FOOTER -->

<footer>

    © 2026 Cyber Robotics - Todos os direitos reservados.

</footer>

</body>
</html>