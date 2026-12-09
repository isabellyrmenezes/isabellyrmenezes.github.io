<?php
// =========================================================================
// PROJETO NOVE — SELEÇÃO DE PERSONAGEM
// =========================================================================
session_start();
require __DIR__ . '/personagens.php';

$e = static function ($valor): string {
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$classes_elementos = [
    'ECO' => 'eco',
    'VÉU' => 'veu',
    'ÍMPETO' => 'impeto'
];
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $e($titulo); ?> — Seleção de Personagem</title>
    <style>
        :root{color-scheme:dark;--bg:#00000;--panel:#66000;--line:rgb(83, 0, 0);--text:#f1f1fa;--muted:#a8abc2;--eco:#56a9ee;--veu:#b08af2;--impeto:#e17863;--gold:#e6c77c}
        *{box-sizing:border-box}body{margin:0;min-height:100vh;color:var(--text);background:radial-gradient(ellipse at 15% 8%,rgba(158, 34, 34, 0.7),transparent 34%),radial-gradient(ellipse at 85% 12%,rgb(44, 0, 0),transparent 32%),linear-gradient(145deg,#080912,#111221 55%,#090a12);font-family:Inter,Segoe UI,Arial,sans-serif}
        .container{width:min(1160px,calc(100% - 32px));margin:auto;padding:34px 0 48px}.topo{text-align:center;margin-bottom:28px}.eyebrow{color:var(--gold);font-size:.75rem;font-weight:800;letter-spacing:.22em;text-transform:uppercase}.topo h1{margin:10px 0;font-size:clamp(1.9rem,5vw,3rem);letter-spacing:.06em;text-transform:uppercase}.topo p{color:var(--muted);margin:0}.intro{max-width:760px;margin:0 auto 26px;padding:16px 20px;border:1px solid var(--line);border-radius:16px;background:rgb(36, 16, 16);text-align:center;line-height:1.6;color:#c7c9d8}
        .grid-3{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:18px}.card{position:relative;overflow:hidden;padding:20px;border:1px solid var(--line);border-radius:17px;background:rgba(77, 19, 19, 0.94);box-shadow:0 16px 45px rgba(0,0,0,.25)}.card:before{content:"";position:absolute;top:0;left:0;right:0;height:4px;background:var(--line)}.card.eco:before{background:var(--eco)}.card.veu:before{background:var(--veu)}.card.impeto:before{background:linear-gradient(90deg,var(--impeto),var(--gold))}.tag{display:inline-block;color:var(--muted);font-size:.72rem;font-weight:800;letter-spacing:.13em}.sprite{display:block;width:100%;height:150px;object-fit:contain;margin:12px auto;image-rendering:pixelated}.sprite-placeholder{height:150px;display:flex;align-items:center;justify-content:center;color:var(--muted);font-size:.82rem;border:1px dashed var(--line);border-radius:12px;margin:12px 0}.card h2{font-size:1.15rem;margin:8px 0 3px}.subtitle{color:var(--gold);font-size:.85rem;margin:0 0 12px}.meta{display:grid;grid-template-columns:1fr 1fr;gap:7px;margin:12px 0}.meta span{padding:8px;border:1px solid var(--line);border-radius:9px;font-size:.78rem;color:#daddf0}.stats{display:flex;gap:7px;margin:12px 0}.stats span{flex:1;text-align:center;padding:8px 5px;border-radius:8px;background:rgba(221, 163, 5, 0.91);font-size:.82rem}.moves{font-size:.82rem;line-height:1.55;color:#c7c9d8;min-height:58px}.moves strong{color:var(--text)}.condition{font-size:.8rem;color:var(--muted);line-height:1.45;min-height:35px}.btn{display:block;width:100%;margin-top:15px;padding:12px 14px;border:1px solid rgba(196, 49, 49, 0.65);border-radius:10px;background:#292b43;color:var(--text);font-size:.9rem;font-weight:800;cursor:pointer}.btn:hover{background:#373a57;border-color:var(--gold)}.elemento-eco{color:var(--eco)}.elemento-veu{color:var(--veu)}.elemento-impeto{color:var(--impeto)}.footer{text-align:center;color:#777d9a;font-size:.76rem;letter-spacing:.12em;margin-top:25px}
        @media(max-width:850px){.grid-3{grid-template-columns:repeat(2,minmax(0,1fr))}}@media(max-width:560px){.grid-3{grid-template-columns:1fr}.container{width:calc(100% - 22px);padding-top:22px}.card{padding:17px}}
    </style>
</head>
<body>
<div class="container">
    <header class="topo">
        <div class="eyebrow">Instituto Limiar • Projeto Nove</div>
        <h1><?php echo $e($titulo); ?></h1>
        <p>Escolha seu participante para entrar na Arena das Nove Portas.</p>
    </header>

    <section class="intro">
        Nove participantes. Três camadas elementais. Um único Núcleo Limiar.
        Selecione seu personagem para iniciar o confronto e descobrir os segredos do Instituto.
    </section>

    <main class="grid-3">
        <?php foreach ($personagens as $id => $p): ?>
            <?php $classe_elemento = $classes_elementos[$p['elemento']] ?? ''; ?>
            <article class="card <?php echo $e($classe_elemento); ?>">
                <span class="tag">PARTICIPANTE <?php echo (int) $id + 1; ?> • <span class="elemento-<?php echo $e($classe_elemento); ?>"><?php echo $e($p['elemento']); ?></span></span>

                <?php if (!empty($p['sprite']) && is_file(__DIR__ . '/' . $p['sprite'])): ?>
                    <img src="<?php echo $e($p['sprite']); ?>" alt="Sprite de <?php echo $e($p['nome']); ?>" class="sprite">
                <?php else: ?>
                    <div class="sprite-placeholder">Sprite ainda não adicionado</div>
                <?php endif; ?>

                <h2><?php echo $e($p['nome']); ?></h2>
                <p class="subtitle"><?php echo $e($p['titulo_personagem']); ?> • <?php echo (int) $p['idade']; ?> anos</p>

                <div class="meta">
                    <span><strong>Classe:</strong> <?php echo $e($p['classe']); ?></span>
                    <span><strong>Condição:</strong> <?php echo $e($p['condicao']); ?></span>
                </div>

                <div class="stats">
                    <span>HP: <strong><?php echo (int) $p['hp']; ?></strong></span>
                    <span>ATK: <strong><?php echo (int) $p['ataque']; ?></strong></span>
                    <span>DEF: <strong><?php echo (int) $p['defesa']; ?></strong></span>
                </div>

                <p class="moves"><strong>Passiva:</strong> <?php echo $e($p['passiva']); ?><br>
                    <strong>Básico:</strong> <?php echo $e($p['nome_ataque_basico']); ?><br>
                    <strong>Habilidade:</strong> <?php echo $e($p['nome_habilidade']); ?></p>

                <form action="batalha.php" method="POST">
                    <input type="hidden" name="heroi_id" value="<?php echo (int) $id; ?>">
                    <button type="submit" class="btn">Entrar na Arena com <?php echo $e($p['codinome']); ?></button>
                </form>
            </article>
        <?php endforeach; ?>
    </main>

    <footer class="footer">PROJETO NOVE • ARENA DAS NOVE PORTAS • INSTITUTO LIMIAR</footer>
</div>
</body>
</html>
