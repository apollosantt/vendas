<!DOCTYPE html>
<html lang="pt-BR">

<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cyber IA</title>

<style>

/* RESET */

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family:Arial, Helvetica, sans-serif;
}

body{
    background:#030712;
    color:white;
    overflow:hidden;
    height:100vh;
}

/* SIDEBAR */

.sidebar{
    width:260px;
    height:100vh;

    background:#08101f;

    padding:25px;

    border-right:1px solid rgba(0,191,255,0.2);

    position:fixed;
    left:0;
    top:0;

    z-index:5;
}

.logo{
    font-size:32px;
    font-weight:bold;

    color:#00bfff;

    margin-bottom:40px;

    text-shadow:0 0 15px #00bfff;
}

.new-chat{
    width:100%;
    padding:15px;

    border:none;
    border-radius:12px;

    background:linear-gradient(45deg,#00bfff,#0066ff);

    color:white;

    font-size:16px;
    font-weight:bold;

    cursor:pointer;

    transition:0.3s;
}

.new-chat:hover{
    transform:scale(1.03);
    box-shadow:0 0 20px #00bfff;
}

/* HISTÓRICO */

.history{
    margin-top:40px;
}

.history h3{
    color:#00bfff;
    margin-bottom:20px;
}

.chat-item{
    padding:14px;
    margin-bottom:14px;

    background:#11182e;

    border-radius:12px;

    cursor:pointer;

    transition:0.3s;
}

.chat-item:hover{
    background:#182544;
}

/* ÁREA CHAT */

.chat-area{
    margin-left:260px;

    width:calc(100% - 260px);
    height:100vh;

    position:relative;

    overflow:hidden;

    background:#030712;
}

/* IMAGEM FUNDO */

.chat-area::before{
    content:"";

    position:absolute;

    top:50%;
    left:50%;

    transform:translate(-50%,-50%);

    width:900px;
    height:900px;

    background-image:url('image/logo-foto.png');

    background-repeat:no-repeat;
    background-position:center;
    background-size:contain;

    opacity:0.15;

    z-index:0;
}

/* TOPO */

.chat-top{
    padding:25px 35px;

    border-bottom:1px solid rgba(0,191,255,0.15);

    display:flex;
    justify-content:space-between;
    align-items:center;

    position:relative;
    z-index:2;
}

.chat-top h2{
    color:#00bfff;
}

.online{
    color:#00ff88;
    font-weight:bold;
}

/* MENSAGENS */

.messages-area{
    position:absolute;

    top:90px;
    left:0;

    width:100%;
    height:calc(100vh - 180px);

    overflow-y:auto;

    padding:30px;

    z-index:2;
}

.msg{
    display:flex;
    gap:15px;

    margin-bottom:20px;

    align-items:flex-start;
}

.msg.user{
    justify-content:flex-end;
}

.msg-avatar{
    width:45px;
    height:45px;

    border-radius:50%;

    background:#00bfff;

    display:flex;
    justify-content:center;
    align-items:center;

    font-size:22px;
}

.msg-bubble{
    max-width:700px;

    padding:18px;

    border-radius:15px;

    background:#11182e;

    line-height:1.6;

    font-size:16px;
}

.msg.user .msg-bubble{
    background:#0066ff;
}

#typingIndicator{
    color:#00bfff;
    margin-top:10px;
}

/* INPUT */

.chat-input{
    width:calc(100% - 260px);

    position:fixed;

    bottom:0;
    right:0;

    padding:20px 30px;

    background:#050816;

    border-top:1px solid rgba(0,191,255,0.15);

    display:flex;
    gap:15px;

    z-index:10;
}

.chat-input input{
    flex:1;

    padding:18px 20px;

    border:none;
    outline:none;

    border-radius:15px;

    background:#11182e;

    color:white;

    font-size:16px;
}

.chat-input button{
    width:75px;

    border:none;
    border-radius:15px;

    background:linear-gradient(45deg,#00bfff,#0066ff);

    color:white;

    font-size:24px;

    cursor:pointer;

    transition:0.3s;
}

.chat-input button:hover{
    transform:scale(1.05);

    box-shadow:0 0 20px #00bfff;
}

/* RESPONSIVO */

@media(max-width:900px){

    .sidebar{
        display:none;
    }

    .chat-area{
        margin-left:0;
        width:100%;
    }

    .chat-input{
        width:100%;
    }

}

</style>
</head>

<body>

<!-- SIDEBAR -->

<div class="sidebar">

    <div class="logo">CYBER IA</div>

    <button class="new-chat">
        + Nova Conversa
    </button>

    <div class="history">

        <h3>Histórico</h3>

        <div class="chat-item">
            Próteses Inteligentes
        </div>

        <div class="chat-item">
            Tecnologia Robótica
        </div>

        <div class="chat-item">
            IA Futurista
        </div>

    </div>

</div>

<!-- CHAT -->

<div class="chat-area">

    <!-- TOPO -->

    <div class="chat-top">

        <h2>🤖 Assistente Cyber IA</h2>

        <div class="online">
            ONLINE
        </div>

    </div>

    <!-- MENSAGENS -->

    <div id="messagesArea" class="messages-area">

        <div class="msg ai">

            <div class="msg-avatar">🧠</div>

            <div class="msg-bubble">
                Olá! Eu sou a Cyber IA 🤖
            </div>

        </div>

        <div id="typingIndicator" style="display:none;">
            Cyber IA digitando...
        </div>

    </div>

</div>

<!-- INPUT -->

<div class="chat-input">

    <input
        type="text"
        id="chatInput"
        placeholder="Digite sua mensagem..."
    >

    <button onclick="sendMessage()">➤</button>

</div>

<script>

// ===== IA =====

function generateAIResponse(msg){

    msg = msg.toLowerCase();

    if(
        msg.includes('oi') ||
        msg.includes('olá') ||
        msg.includes('ola')
    ){

        return '👋 Olá! Eu sou a Cyber IA. Como posso ajudar você hoje?';

    }

    else if(
        msg.includes('robô') ||
        msg.includes('robo')
    ){

        return '🤖 Temos robôs humanoides, Esportistico e domésticos com inteligência artificial avançada.';

    }

    else if(
        msg.includes('prótese') ||
        msg.includes('protese')
    ){

        return '🦾 Nossas próteses biônicas utilizam sensores inteligentes e movimentos automatizados.';

    }

    else if(msg.includes('ia')){

        return '🧠 A Cyber IA utiliza algoritmos modernos para automação e interação inteligente.';

    }

    else if(msg.includes('drone')){

        return '🚁 Nossos drones possuem navegação inteligente e visão computacional avançada.';

    }

    else if(
        msg.includes('preço') ||
        msg.includes('valor')
    ){

        return '💰 Os preços variam conforme o modelo e a tecnologia do produto.';

    }

    else{

        return '🤖 A Cyber IA analisou sua mensagem. Pergunte sobre robótica, IA, drones ou próteses.';

    }

}

// ===== ENVIAR =====

function sendMessage(){

    const input = document.getElementById('chatInput');

    const msg = input.value.trim();

    if(msg === '') return;

    appendMessage(msg, 'user');

    input.value = '';

    const typing = document.getElementById('typingIndicator');

    typing.style.display = 'block';

    setTimeout(() => {

        typing.style.display = 'none';

        const response = generateAIResponse(msg);

        appendMessage(response, 'ai');

    }, 1000);

}

// ===== ADICIONAR MSG =====

function appendMessage(text, role){

    const area = document.getElementById('messagesArea');

    const div = document.createElement('div');

    div.className = 'msg ' + role;

    div.innerHTML = `
    
        <div class="msg-avatar">
            ${role === 'ai' ? '🧠' : '👤'}
        </div>

        <div class="msg-bubble">
            ${text}
        </div>

    `;

    area.appendChild(div);

    area.scrollTop = area.scrollHeight;

}

// ===== ENTER =====

document
.getElementById('chatInput')
.addEventListener('keypress', function(event){

    if(event.key === 'Enter'){

        sendMessage();

    }

});

</script>

</body>
</html>