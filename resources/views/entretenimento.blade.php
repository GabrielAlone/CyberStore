<!DOCTYPE html>
<html lang="pt-BR">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Cyber Prosthetics - Entretenimento</title>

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
    background-image: url('https://images.unsplash.com/photo-1622979135225-d2ba269cf1ac?q=80&w=1000');
    animation-delay: 0s;
}

.slide2 {
    background-image: url('https://images.unsplash.com/photo-1508614589041-895b88991e3e?q=80&w=1000');
    animation-delay: 5s;
}

.slide3 {
    background-image: url('https://images.unsplash.com/photo-1593305841991-05c297ba4575?q=80&w=1000');
    animation-delay: 10s;
}

.slide4 {
    background-image: url('https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?q=80&w=1000');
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
        <input type="text" placeholder="Pesquisar eletrônicos...">
        <button>🔍</button>
    </div>

    <div class="menu-right">
        <nav>       
            <a href="/pagina">inicio</a>
            <a href="/entretenimento">Entretenimento</a>
            <a href="/modo-IA">Modo-IA</a>
        </nav>
    </div>
</header>

<section class="video-container">

    <div class="slide slide1">
        <div class="slide-content">
            <h1>Entretenimento</h1>
            <p>
                Explore novas realidades e tecnologias imersivas. O futuro do lazer digital, 
                dos jogos de alta performance e dos gadgets inteligentes está aqui.
            </p>
        </div>
    </div>

    <div class="slide slide2">
        <div class="slide-content">
            <h1>Drones de Alta Performance</h1>
            <p>
                Capture imagens aéreas cinematográficas em 8K e faça acrobacias em alta velocidade 
                com sistemas de navegação assistidos por inteligência artificial.
            </p>
        </div>
    </div>

    <div class="slide slide3">
        <div class="slide-content">
            <h1>Consoles & Simuladores</h1>
            <p>
                Sinta cada curva e impacto com cockpits imersivos e processamento gráfico de última geração 
                projetados para os games mais exigentes do mercado.
            </p>
        </div>
    </div>

    <div class="slide slide4">
        <div class="slide-content">
            <h1>Óculos VR Ultra Imersivos</h1>
            <p>
                Telas micro-OLED, rastreamento ocular e conexão neural para você se teletransportar 
                diretamente para dentro de mundos virtuais hiper-realistas.
            </p>
        </div>
    </div>

</section>

<section class="produtos">

    <h2 class="titulo">PRODUTOS EM DESTAQUE</h2>

    <div class="cards">

        <div class="card">
            <img src="https://images.unsplash.com/photo-1622979135225-d2ba269cf1ac?q=80&w=1000">
            <div class="card-content">
                <h3>Óculos VR Quantum</h3>
                <p>Resolução 8K por olho, lentes pancake avançadas e feedback haptico total no headset.</p>
                <div class="preco">R$ 5.999</div>
                <button>Comprar</button>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1508614589041-895b88991e3e?q=80&w=1000">
            <div class="card-content">
                <h3>Drone Cyber Hawk 4K</h3>
                <p>Sensores anti-colisão 360°, estabilização inteligente e autonomia de voo estendida.</p>
                <div class="preco">R$ 3.450</div>
                <button>Comprar</button>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1593305841991-05c297ba4575?q=80&w=1000">
            <div class="card-content">
                <h3>Console Holográfico X</h3>
                <p>Projeções 3D interativas diretamente na sua sala, dispensando o uso de telas tradicionais.</p>
                <div class="preco">R$ 4.890</div>
                <button>Comprar</button>
            </div>
        </div>

        <div class="card">
            <img src="https://images.unsplash.com/photo-1607604276583-eef5d076aa5f?q=80&w=1000">
            <div class="card-content">
                <h3>Simulador Race Pro</h3>
                <p>Banco com movimentação hidráulica ativa que simula a física de corrida real em tempo real.</p>
                <div class="preco">R$ 12.999</div>
                <button>Comprar</button>
            </div>
        </div>

    </div>
</section>

<section class="sobre">
    <h2 class="titulo">SOBRE A CYBER ENTERTAINMENT</h2>
    <p>
        Redefinimos os limites do lazer utilizando tecnologia de ponta, 
        dispositivos de realidade virtual e inteligência artificial avançada. 
        Nosso objetivo é equipar entusiastas e gamers com os melhores gadgets do mercado futurista.
    </p>
</section>

<footer>
    © 2026 Cyber Prosthetics - Todos os direitos reservados.
</footer>

</body>
</html>

