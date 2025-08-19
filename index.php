<?php
session_start();
require_once "dbconect.php";

// Buscar comentários
$sql = "SELECT * FROM comentarios ORDER BY data_comentario DESC";
$result = $conn->query($sql);
$comentarios = $result->fetch_all(MYSQLI_ASSOC);

// Gerar token CSRF simples
if (!isset($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrf_token = $_SESSION['csrf_token'];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>A Noite Mais Escura</title>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 0;
            background: #0d0d0d;
            color: #f1f1f1;
        }
        header {
            background: linear-gradient(135deg, #000, #1a1a1a);
            padding: 20px;
            text-align: center;
            border-bottom: 2px solid #222;
        }
        header h1 {
            font-size: 2.5rem;
            color: #e6e6e6;
            margin: 0;
            letter-spacing: 2px;
        }
        main {
            max-width: 900px;
            margin: auto;
            padding: 20px;
        }
        .foto {
            background: #1a1a1a;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            box-shadow: 0 0 12px rgba(255,255,255,0.05);
            transition: transform 0.3s ease;
        }
        .foto:hover {
            transform: scale(1.01);
        }
        .foto img {
            width: 100%;
            border-radius: 10px;
        }
        .foto p {
            margin-top: 10px;
            font-size: 1.1rem;
            line-height: 1.5;
            color: #dcdcdc;
        }
        footer {
            background: #111;
            padding: 30px;
            margin-top: 30px;
            border-top: 2px solid #222;
        }
        footer h2 {
            margin-bottom: 10px;
            color: #fff;
        }
        form input, form textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 12px;
            border: none;
            border-radius: 6px;
            font-size: 1rem;
            background: #222;
            color: #f1f1f1;
        }
        form textarea {
            resize: none;
        }
        form button {
            background: #4cafef;
            color: #fff;
            padding: 12px 20px;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-size: 1rem;
            transition: 0.3s;
        }
        form button:hover {
            background: #2196f3;
        }
        .comentario {
            background: #1a1a1a;
            margin-top: 15px;
            padding: 12px;
            border-radius: 8px;
            border-left: 4px solid #4cafef;
        }
        .comentario strong {
            color: #4cafef;
        }
        .comentario span {
            font-size: 0.85rem;
            color: #aaa;
            margin-left: 8px;
        }
        .comentario p {
            margin: 8px 0 0;
            line-height: 1.4;
        }
    </style>
</head>
<body>
<header>
    <h1>A Noite Mais Escura</h1>
</header>

<main>
    <div class="foto">
        <img src="https://picsum.photos/900/300?random=1" alt="Foto 1">
        <p>No silêncio da noite, a escuridão envolve a cidade como um manto.</p>
    </div>
    <div class="foto">
        <img src="https://picsum.photos/900/300?random=2" alt="Foto 2">
        <p>As ruas desertas revelam segredos guardados pelas sombras.</p>
    </div>
    <div class="foto">
        <img src="https://picsum.photos/900/300?random=3" alt="Foto 3">
        <p>Um farol distante rompe a penumbra, guiando passos incertos.</p>
    </div>
    <div class="foto">
        <img src="https://picsum.photos/900/300?random=4" alt="Foto 4">
        <p>A lua testemunha silenciosa, ilumina lembranças escondidas.</p>
    </div>
    <div class="foto">
        <img src="https://picsum.photos/900/300?random=5" alt="Foto 5">
        <p>No coração da noite, nasce a esperança de um novo amanhecer.</p>
    </div>
</main>

<footer>
    <h2>Deixe seu comentário</h2>
    <form method="post" action="salvar_comentario.php">
        <input type="text" name="nome" placeholder="Seu nome" required>
        <textarea name="texto" placeholder="Escreva seu comentário..." rows="4" required></textarea>
        <input type="hidden" name="csrf_token" value="<?= htmlspecialchars($csrf_token) ?>">
        <button type="submit">Enviar</button>
    </form>

    <h2>Comentários recentes</h2>
    <?php foreach ($comentarios as $c): ?>
        <div class="comentario">
            <strong><?= htmlspecialchars($c['nome']) ?></strong> 
            <span>(<?= date("d/m/Y H:i", strtotime($c['data_comentario'])) ?>)</span>
            <p><?= nl2br(htmlspecialchars($c['texto'])) ?></p>
        </div>
    <?php endforeach; ?>
</footer>
</body>
</html>
