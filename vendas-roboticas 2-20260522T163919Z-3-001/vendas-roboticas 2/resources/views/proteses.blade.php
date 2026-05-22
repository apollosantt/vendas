<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cyber Proteses</title>

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#0a0f1f;
    color:white;
}

/* MENU */

header{
    width:100%;
    padding:20px 8%;

    display:flex;
    justify-content:space-between;
    align-items:center;

    position:fixed;
    top:0;

    background:rgba(0,0,0,0.7);
    backdrop-filter:blur(10px);

    z-index:1000;
}

.logo{
    font-size:30px;
    font-weight:bold;

    color:#00bfff;

    text-shadow:0 0 15px #00bfff;
}

nav a{
    color:white;
    text-decoration:none;
    margin-left:25px;

    transition:0.3s;
}

nav a:hover{
    color:#00bfff;
}

/* HERO */

.hero{
    height:100vh;

    display:flex;
    justify-content:center;
    align-items:center;

    text-align:center;
    flex-direction:column;

    background:
    linear-gradient(rgba(0, 0, 0, 0.53), rgba(0, 0, 0, 0.43)),
    url('image/proteses.png') no-repeat;

    background-size:cover;
    background-position:center;
}

.hero h1{
    font-size:70px;

    color:#00bfff;

    text-shadow:0 0 20px #00bfff;

    margin-bottom:20px;
}

.hero p{
    font-size:22px;
    max-width:800px;

    margin-bottom:35px;
}

.btn{
    padding:15px 35px;

    border:none;
    border-radius:10px;

    background:#00bfff;
    color:white;

    font-size:18px;

    cursor:pointer;

    transition:0.3s;
}

.btn:hover{
    transform:scale(1.05);

    box-shadow:0 0 20px #00bfff;
}

/* PRODUTOS */

.produtos{
    padding:120px 8%;
}

.titulo{
    text-align:center;
    font-size:45px;

    color:#00bfff;

    margin-bottom:50px;
}

.cards{
    display:flex;
    justify-content:center;
    flex-wrap:wrap;
    gap:30px;
}

.card{
    width:320px;

    background:#11182e;

    border-radius:20px;

    overflow:hidden;

    transition:0.3s;

    box-shadow:0 0 20px rgba(0,191,255,0.2);
}

.card:hover{
    transform:translateY(-10px);

    box-shadow:0 0 25px #00bfff;
}

.card img{
    width:100%;
    height:240px;

    object-fit:cover;
}

.card-content{
    padding:20px;
}

.card h3{
    color:#00bfff;
    margin-bottom:10px;
}

.card p{
    line-height:1.6;
}

.preco{
    font-size:28px;
    font-weight:bold;

    margin:20px 0;
}

.card button{
    width:100%;
    padding:12px;

    border:none;
    border-radius:10px;

    background:#00bfff;
    color:white;

    font-size:16px;

    cursor:pointer;

    transition:0.3s;
}

.card button:hover{
    background:#009acd;

    box-shadow:0 0 15px #00bfff;
}

/* SOBRE */

.sobre{
    padding:100px 8%;

    text-align:center;

    background:#11182e;
}

.sobre p{
    max-width:900px;
    margin:auto;

    line-height:1.8;

    font-size:18px;
}

/* FOOTER */

footer{
    text-align:center;
    padding:25px;

    background:black;
    color:#777;
}

/* RESPONSIVO */

@media(max-width:768px){

    .hero h1{
        font-size:42px;
    }

    .hero p{
        font-size:18px;
    }

    nav{
        display:none;
    }

}

.search-box{
    display:flex;
    align-items:center;

    background:#11182e;

    border:1px solid #00bfff;

    border-radius:40px;

    overflow:hidden;

    width:400px;

    box-shadow:0 0 15px rgba(0,191,255,0.3);
}

.search-box input{
    flex:1;

    padding:12px 20px;

    border:none;
    outline:none;

    background:transparent;

    color:white;

    font-size:16px;
}

.search-box input::placeholder{
    color:#aaa;
}

.search-box button{
    width:60px;
    height:45px;

    border:none;

    background:#00bfff;

    color:white;

    cursor:pointer;

    font-size:18px;

    transition:0.3s;
}

.search-box button:hover{
    background:#009acd;
}
/* MENU DIREITA */

.menu-right{
    display:flex;
    align-items:center;
    gap:30px;
}

/* BOTÃO IA MENU */

.ia-menu-btn{
    padding:12px 28px;

    border:none;
    border-radius:14px;

    background:linear-gradient(45deg,#00bfff,#0066ff);

    color:white;

    font-size:15px;
    font-weight:bold;

    cursor:pointer;

    transition:0.3s;

    box-shadow:
    0 0 12px #00bfff,
    0 0 25px rgba(0,191,255,0.6);
}

.ia-menu-btn:hover{
    transform:scale(1.08);

    box-shadow:
    0 0 20px #00bfff,
    0 0 40px #00bfff;
}

</style>
</head>

<body>

<header>

    <div class="logo">CYBER PROSTHETICS</div>

    <div class="search-box">

        <input type="text" placeholder="Pesquisar próteses...">

        <button>🔍</button>

    </div>

    <div class="menu-right">

        <nav>
            <a href="#">Home</a>
            <a href="#">Próteses</a>
            <a href="#">Tecnologia</a>
            <a href="#">Contato</a>
        </nav>

        <button class="ia-menu-btn"> MODO IA</button>

    </div>

</header>

<!-- HERO -->

<section class="hero">

    <h1>PRÓTESES DO FUTURO</h1>

    <p>
        Tecnologia avançada, inteligência artificial e biomecânica
        para transformar vidas com próteses inteligentes e modernas.
    </p>

    <button class="btn">Explorar Produtos</button>

</section>

<!-- PRODUTOS -->

<section class="produtos">

    <h2 class="titulo">PRÓTESES EM DESTAQUE</h2>

   <div class="cards">

    <!-- CARD 1 -->
    <div class="card">

        <img src="https://images.unsplash.com/photo-1535378917042-10a22c95931a?q=80&w=1000">

        <div class="card-content">

            <h3>Braço Robótico</h3>

            <p>
                Tecnologia avançada para movimentos precisos e automação inteligente.
            </p>

            <div class="preco">R$ 24.999</div>

            <button>Comprar</button>

        </div>

    </div>

    <!-- CARD 2 -->
    <div class="card">

        <img src="https://ipobrasil.com.br/wp-content/uploads/2024/11/IPO-Brasil-Mulher-usando-braco-bionico-em-seu-coto-do-lado-esquerdo-GS2-MKT-Freepik.jpg">

        <div class="card-content">

            <h3>Mão Robótica</h3>

            <p>
                Sensores inteligentes com controle preciso e toque avançado.
            </p>

            <div class="preco">R$ 14.500</div>

            <button>Comprar</button>

        </div>

    </div>

    <!-- CARD 3 -->
    <div class="card">

        <img src="https://www.aluguelcadeirasderodas.com.br/wp-content/uploads/2023/08/Screenshot_17.jpg">

        <div class="card-content">

            <h3>Perna Mecânica</h3>

            <p>
                Mobilidade inteligente com estabilidade e resistência futurista.
            </p>

            <div class="preco">R$ 32.900</div>

            <button>Comprar</button>

        </div>

    </div>

    <!-- CARD 4 -->
    <div class="card">

        <img src="https://elements-resized.envatousercontent.com/elements-cover-images/ce494d4d-cf64-4a14-b968-563e04154a4b?w=1200&h=630&cf_fit=crop&q=85&format=jpeg&s=9cd2d676202c7851810b431e73c73f71587d951251ccc56a543ed93213132b4a">

        <div class="card-content">

            <h3>Pé Biônico</h3>

            <p>
                Equilíbrio e conforto utilizando biomecânica avançada.
            </p>

            <div class="preco">R$ 9.999</div>

            <button>Comprar</button>

        </div>

    </div>

    <!-- CARD 5 -->
    <div class="card">

        <img src="https://t.ctcdn.com.br/FkN2tHICe-GJxfp9JZWSBYQIa0k=/640x360/smart/i467201.jpeg">

        <div class="card-content">

            <h3>Dedos Robóticos</h3>

            <p>
                Movimentos naturais com precisão digital e resposta rápida.
            </p>

            <div class="preco">R$ 7.499</div>

            <button>Comprar</button>

        </div>

    </div>

    <!-- CARD 6 -->
    <div class="card">

        <img src="https://pedrogiglio.com/wp-content/uploads/2025/02/image-833x750.png">

        <div class="card-content">

            <h3>Joelho Mecânico </h3>

            <p>
                Sistema automático de estabilidade e adaptação ao movimento.
            </p>

            <div class="preco">R$ 18.900</div>

            <button>Comprar</button>

        </div>

    </div>

    <!-- CARD 7 -->
    <div class="card">

        <img src="https://hypescience.com/wp-content/uploads/2015/05/mao-robotica-open-source-1.jpg">

        <div class="card-content">

            <h3>Braço Completo Articulado</h3>

            <p>
                Estrutura completa com ombro inteligente e controle avançado.
            </p>

            <div class="preco">R$ 45.000</div>

            <button>Comprar</button>

        </div>

    </div>

    <!-- CARD 10 -->
    <div class="card">

        <img src="https://images.unsplash.com/photo-1548199973-03cce0bbc87b?q=80&w=1200">

        <div class="card-content">

            <h3>Proteses para Animais</h3>

            <p>
                animais de estimação com mobilidade e conforto utilizando tecnologia avançada.
            </p>

            <div class="preco">R$ 27.500</div>

            <button>Comprar</button>

        </div>

    </div>

</div>

</section>

<section class="sobre">

    <h2 class="titulo">SOBRE A CYBER PROSTHETICS</h2>

    <p>
        Desenvolvemos próteses futuristas utilizando robótica,
        inteligência artificial e engenharia biomecânica.
        Nosso objetivo é oferecer mobilidade, independência
        e inovação tecnológica para pessoas e animais.
    </p>

</section>

<footer>

    © 2026 Cyber Prosthetics - Todos os direitos reservados.

</footer>

</body>
</html>