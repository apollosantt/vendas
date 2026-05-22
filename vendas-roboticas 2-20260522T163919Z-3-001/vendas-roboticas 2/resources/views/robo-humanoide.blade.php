<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cyber Prosthetics</title>

<style>
/* --- RESET E ESTILOS GERAIS --- */
body {
    margin: 0;
    padding: 0;
    background-color: #0b0c10;
    color: #f0f0f0;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    overflow-x: hidden;
}

/* --- HEADER FIXO --- */
header {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 20px 40px;
    background: rgba(11, 12, 16, 0.85);
    backdrop-filter: blur(10px);
    z-index: 100;
    box-sizing: border-box;
    border-bottom: 1px solid rgba(0, 191, 255, 0.2);
}

header .logo {
    font-size: 28px;
    font-weight: bold;
    color: #00bfff;
    text-shadow: 0 0 15px #00bfff;
}

/* Barra de Pesquisa */
.search-box {
    display: flex;
    align-items: center;
    background: rgba(255, 255, 255, 0.05);
    border: 1px solid rgba(0, 191, 255, 0.3);
    border-radius: 20px;
    padding: 5px 15px;
    width: 300px;
    transition: 0.3s;
}

.search-box:focus-within {
    border-color: #00bfff;
    box-shadow: 0 0 10px rgba(0, 191, 255, 0.5);
}

.search-box input {
    background: none;
    border: none;
    color: white;
    outline: none;
    width: 100%;
    font-size: 14px;
}

.search-box button {
    background: none;
    border: none;
    color: #00bfff;
    cursor: pointer;
    font-size: 16px;
}

/* Menu Direito */
.menu-right {
    display: flex;
    align-items: center;
    gap: 30px;
}

.menu-right nav a {
    color: #f0f0f0;
    text-decoration: none;
    margin-left: 20px;
    font-weight: 500;
    transition: 0.3s;
}

.menu-right nav a:hover {
    color: #00bfff;
    text-shadow: 0 0 10px #00bfff;
}

.ia-menu-btn {
    background: transparent;
    border: 2px solid #00bfff;
    color: #00bfff;
    padding: 10px 20px;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    letter-spacing: 1px;
    transition: 0.3s;
    box-shadow: 0 0 10px rgba(0, 191, 255, 0.2);
}

.ia-menu-btn:hover {
    background: #00bfff;
    color: #000;
    box-shadow: 0 0 20px #00bfff;
}

/* --- HERO BANNER (SLIDESHOW DE FUNDO COM TEXTO ROTATIVO) --- */
.video-container {
    width: 100%;
    height: 100vh;
    position: relative;
    overflow: hidden;
}

.slide {
    position: absolute;
    width: 100%;
    height: 100vh;
    background-size: cover;
    background-position: center;
    display: flex;
    justify-content: center;
    align-items: center;
    flex-direction: column;
    opacity: 0;
    animation: fade 20s infinite;
    box-sizing: border-box;
}

.slide::before {
    content: "";
    position: absolute;
    inset: 0;
    background: rgba(0, 0, 0, 0.7); /* Escurece o fundo para dar leitura na frase */
    z-index: 1;
}

/* Conteúdo centralizado de cada slide */
.slide-content {
    position: relative;
    z-index: 2;
    text-align: center;
    max-width: 900px;
    padding: 20px;
    margin-top: 60px;
}

.slide-content h1 {
    font-size: 70px;
    margin-bottom: 20px;
    color: #00bfff;
    text-shadow: 0 0 25px #00bfff;
    letter-spacing: 2px;
}

.slide-content p {
    font-size: 24px;
    line-height: 1.6;
    color: #f0f0f0;
}

/* Imagens de fundo e Delays sincronizados */
.slide1 {
    background-image: url('https://napratica.org.br/wp-content/uploads/2018/06/robo.jpg');
    animation-delay: 0s;
}

.slide2 {
    background-image: url('https://vstatic.vietnam.vn/vietnam/resource/IMAGE/2026/02/08/1770535645526_60562029812531293470055237587380922451678769n-17705285741681092660159.webp');
    animation-delay: 5s;
}

.slide3 {
    background-image: url('https://images.unsplash.com/photo-1535378917042-10a22c95931a?q=80&w=1000');
    animation-delay: 10s;
}

.slide4 {
    background-image: url('https://t2.tudocdn.net/197717?w=567&h=340');
    animation-delay: 15s;
}

@keyframes fade {
    0% { opacity: 0; }
    5% { opacity: 1; }
    20% { opacity: 1; }
    25% { opacity: 0; }
    100% { opacity: 0; }
}

/* --- GRADE DE PRODUTOS --- */
.produtos {
    padding: 80px 40px;
    max-width: 1300px;
    margin: 0 auto;
}

.titulo {
    text-align: center;
    font-size: 36px;
    color: #00bfff;
    text-shadow: 0 0 15px rgba(0, 191, 255, 0.4);
    margin-bottom: 50px;
    letter-spacing: 2px;
}

.cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
    gap: 30px;
}

.card {
    background: #1f2833;
    border: 1px solid rgba(255, 255, 255, 0.05);
    border-radius: 15px;
    overflow: hidden;
    transition: 0.3s;
    display: flex;
    flex-direction: column;
}

.card:hover {
    transform: translateY(-10px);
    border-color: #00bfff;
    box-shadow: 0 10px 25px rgba(0, 191, 255, 0.2);
}

.card img {
    width: 100%;
    height: 220px;
    object-fit: cover;
    border-bottom: 2px solid rgba(0, 191, 255, 0.2);
}

.card-content {
    padding: 20px;
    display: flex;
    flex-direction: column;
    flex-grow: 1;
}

.card-content h3 {
    margin: 0 0 10px 0;
    font-size: 22px;
    color: #ffffff;
}

.card-content p {
    font-size: 14px;
    line-height: 1.5;
    margin-bottom: 20px;
    flex-grow: 1;
    color: #a9b7c6;
}

.preco {
    font-size: 24px;
    font-weight: bold;
    color: #00bfff;
    margin-bottom: 15px;
}

.card-content button {
    background: #00bfff;
    color: #000;
    border: none;
    padding: 12px;
    font-size: 16px;
    font-weight: bold;
    border-radius: 8px;
    cursor: pointer;
    transition: 0.3s;
}

.card-content button:hover {
    background: #0066ff;
    color: white;
    box-shadow: 0 0 15px #0066ff;
}

/* --- SEÇÃO SOBRE --- */
.sobre {
    background: #141a22;
    padding: 80px 40px;
    text-align: center;
    border-top: 1px solid rgba(0, 191, 255, 0.1);
}

.sobre p {
    max-width: 800px;
    margin: 0 auto;
    font-size: 18px;
    line-height: 1.8;
    color: #c8d6e5;
}

/* --- FOOTER --- */
footer {
    text-align: center;
    padding: 30px;
    background: #0b0c10;
    font-size: 14px;
    color: #666;
    border-top: 1px solid rgba(255, 255, 255, 0.05);
}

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

<header>
    <div class="logo">CYBER PROSTHETICS</div>

    <div class="search-box">
        <input type="text" placeholder="Pesquisar próteses...">
        <button>🔍</button>
    </div>

    <div class="menu-right">
        <nav>       
            <a href="/pagina">inicio</a>
            <a href="/modo-IA">Modo-IA</a>
        </nav>
    </div>
</header>

<section class="video-container">

    <div class="slide slide1">
        <div class="slide-content">
            <h1>Robô Doméstico</h1>
            <p>
                Inteligência artificial avançada para ajudar nas tarefas de casa,
                organização, limpeza e assistência inteligente para sua família.
            </p>
        </div>
    </div>

    <div class="slide slide2">
        <div class="slide-content">
            <h1>Robô Esportivo</h1>
            <p>
                Performance futurista para treinos, exercícios e monitoramento corporal.
                Tecnologia criada para atletas e alta performance.
            </p>
        </div>
    </div>

    <div class="slide slide3">
        <div class="slide-content">
            <h1>Robô de Trabalho</h1>
            <p>
                Automação inteligente para empresas, produtividade avançada
                e soluções tecnológicas para o futuro do mercado.
            </p>
        </div>
    </div>

    <div class="slide slide4">
        <div class="slide-content">
            <h1>Robô Infantil</h1>
            <p>
                Um companheiro inteligente e divertido para crianças,
                criado para ensinar, interagir e desenvolver criatividade.
            </p>
        </div>
    </div>

</section>

<section class="produtos">

    <h2 class="titulo">PRÓTESES EM DESTAQUE</h2>

    <div class="cards">

        <div class="card">
            <img src="https://napratica.org.br/wp-content/uploads/2018/06/robo.jpg">
            <div class="card-content">
                <h3>Robô Doméstico</h3>
                <p>Tecnologia avançada para movimentos precisos e automação inteligente.</p>
                <div class="preco">R$ 24.999</div>
                <button>Comprar</button>
            </div>
        </div>

        <div class="card">
            <img src="https://vstatic.vietnam.vn/vietnam/resource/IMAGE/2026/02/08/1770535645526_60562029812531293470055237587380922451678769n-17705285741681092660159.webp">
            <div class="card-content">
                <h3>Robô Esportivo</h3>
                <p>Sensores inteligentes com controle preciso e toque avançado.</p>
                <div class="preco">R$ 14.500</div>
                <button>Comprar</button>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1535378917042-10a22c95931a?q=80&w=1000">
            <div class="card-content">
                <h3>Robô de Trabalho</h3>
                <p>Mobilidade inteligente com estabilidade e resistência futurista.</p>
                <div class="preco">R$ 32.900</div>
                <button>Comprar</button>
            </div>
        </div>

        <div class="card">
            <img src="https://t2.tudocdn.net/197717?w=567&h=340">
            <div class="card-content">
                <h3>Robô Infantil</h3>
                <p>Equilíbrio e conforto utilizando biomecânica avançada.</p>
                <div class="preco">R$ 9.999</div>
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