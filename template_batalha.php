<?php
// =========================================================================
// PROJETO NOVE — TEMPLATE DA ARENA E MOTOR DE TURNOS
// Arquivo incluído por batalha.php. Mantenha os dois arquivos na mesma pasta.
// =========================================================================

// Informa os valores básicos usados na tela e no motor.
$heroi_hp_max   = (int) ($heroi_hp_max ?? ($personagens[$heroi_id ?? 0]['hp'] ?? 100));
$inimigo_hp_max = (int) ($inimigo_hp_max ?? ($personagens[$inimigo_id ?? 0]['hp'] ?? 100));
$heroi_hp_max   = max(1, $heroi_hp_max);
$inimigo_hp_max = max(1, $inimigo_hp_max);

$heroi_hp      = (int) ($heroi_hp ?? $heroi_hp_max);
$inimigo_hp    = (int) ($inimigo_hp ?? $inimigo_hp_max);
$heroi_carga   = max(0, (int) ($heroi_carga ?? 0));
$inimigo_carga = max(0, (int) ($inimigo_carga ?? 0));
$turno         = max(1, (int) ($turno ?? 1));
$item_usado    = (bool) ($item_usado ?? false);

// Recupera os dados completos dos personagens cadastrados em batalha.php.
$dados_heroi   = $personagens[$heroi_id ?? 0] ?? [];
$dados_inimigo = $personagens[$inimigo_id ?? 0] ?? [];

$heroi             = $heroi ?? ($dados_heroi['nome'] ?? 'Herói');
$inimigo           = $inimigo ?? ($dados_inimigo['nome'] ?? 'Oponente');
$heroi_elemento    = $heroi_elemento ?? ($dados_heroi['elemento'] ?? 'ECO');
$inimigo_elemento  = $inimigo_elemento ?? ($dados_inimigo['elemento'] ?? 'ECO');
$heroi_passiva     = $heroi_passiva ?? ($dados_heroi['passiva'] ?? '');
$inimigo_passiva   = $inimigo_passiva ?? ($dados_inimigo['passiva'] ?? '');
$heroi_classe      = $dados_heroi['classe'] ?? 'Aventureiro';
$inimigo_classe    = $dados_inimigo['classe'] ?? 'Oponente';
$heroi_sprite      = $heroi_sprite ?? ($dados_heroi['sprite'] ?? '');
$inimigo_sprite    = $inimigo_sprite ?? ($dados_inimigo['sprite'] ?? '');
$heroi_ataque      = (int) ($heroi_ataque ?? ($dados_heroi['ataque'] ?? 100));
$inimigo_ataque    = (int) ($inimigo_ataque ?? ($dados_inimigo['ataque'] ?? 100));
$heroi_defesa      = (int) ($heroi_defesa ?? ($dados_heroi['defesa'] ?? 50));
$inimigo_defesa    = (int) ($inimigo_defesa ?? ($dados_inimigo['defesa'] ?? 50));

$nome_ataque_basico = $nome_ataque_basico ?? ($dados_heroi['nome_ataque_basico'] ?? 'Ataque Básico');
$nome_ataque_carregado = $nome_ataque_carregado ?? ($dados_heroi['nome_ataque_carregado'] ?? 'Ataque Carregado');
$nome_habilidade = $nome_habilidade ?? ($dados_heroi['nome_habilidade'] ?? 'Habilidade Especial');
$nome_item = $nome_item ?? 'Ampola de Vitalidade';

// Ciclo elemental do Projeto Nove: ECO > VÉU > ÍMPETO > ECO.
if (!function_exists('projeto_nove_tem_vantagem')) {
    function projeto_nove_tem_vantagem(string $atacante, string $defensor): bool
    {
        $vantagens = [
            'ECO'    => 'VÉU',
            'VÉU'    => 'ÍMPETO',
            'ÍMPETO' => 'ECO'
        ];

        $atacante = strtoupper(trim($atacante));
        $defensor = strtoupper(trim($defensor));
        return isset($vantagens[$atacante]) && $vantagens[$atacante] === $defensor;
    }
}

// Aplica o bônus de vantagem elemental definido no GDD (+15%).
if (!function_exists('projeto_nove_dano_elemental')) {
    function projeto_nove_dano_elemental(int $dano, string $elemento_atacante, string $elemento_defensor): int
    {
        return projeto_nove_tem_vantagem($elemento_atacante, $elemento_defensor)
            ? (int) ceil($dano * 1.15)
            : $dano;
    }
}

// Processamento do turno. O WHILE da habilidade foi mantido conforme o template da aula.
if (!isset($turno_valido) && isset($_POST['acao']) && $heroi_hp > 0 && $inimigo_hp > 0) {
    $acao = (string) $_POST['acao'];
    $turno_valido = false;
    $relato_heroi = '';

    // 1. ATAQUE BÁSICO — causa dano e gera 1 carga.
    if ($acao === 'basico') {
        $multiplicador = (float) ($dados_heroi['multiplicador_basico'] ?? 1.0);
        $dano_base = max(1, (int) round($heroi_ataque * $multiplicador) - $inimigo_defesa + random_int(0, 3));
        $dano = projeto_nove_dano_elemental($dano_base, $heroi_elemento, $inimigo_elemento);
        $inimigo_hp = max(0, $inimigo_hp - $dano);
        $heroi_carga++;
        $turno_valido = true;
        $texto_vantagem = projeto_nove_tem_vantagem($heroi_elemento, $inimigo_elemento) ? ' (vantagem elemental +15%)' : '';
        $relato_heroi = "⚔️ Turno {$turno}: {$heroi} usou [{$nome_ataque_basico}] e causou {$dano} de dano{$texto_vantagem}. (+1 Carga)";
    }

    // 2. ATAQUE CARREGADO — exige e consome 2 cargas.
    elseif ($acao === 'carregado') {
        if ($heroi_carga >= 2) {
            $multiplicador = (float) ($dados_heroi['multiplicador_carregado'] ?? 1.60);
            $dano_base = max(2, (int) round($heroi_ataque * $multiplicador) - $inimigo_defesa);
            $dano = projeto_nove_dano_elemental($dano_base, $heroi_elemento, $inimigo_elemento);
            $inimigo_hp = max(0, $inimigo_hp - $dano);
            $heroi_carga -= 2;
            $turno_valido = true;
            $texto_vantagem = projeto_nove_tem_vantagem($heroi_elemento, $inimigo_elemento) ? ' (vantagem elemental +15%)' : '';
            $relato_heroi = "💥 Turno {$turno}: {$heroi} usou [{$nome_ataque_carregado}] e causou {$dano} de dano{$texto_vantagem}!";
        } else {
            $msg_turno = "⚠️ Carga insuficiente! Você tem {$heroi_carga}/2 de Carga.";
        }
    }

    // 3. HABILIDADE ESPECIAL — exige 1 carga e consome todas as cargas usando WHILE.
    elseif ($acao === 'habilidade') {
        if ($heroi_carga >= 1) {
            $golpes = 0;
            $dano_total_combo = 0;

            while ($heroi_carga > 0) {
                $dano_total_combo += random_int(9, 14);
                $heroi_carga--;
                $golpes++;
            }

            $dano_total_combo = projeto_nove_dano_elemental($dano_total_combo, $heroi_elemento, $inimigo_elemento);
            $inimigo_hp = max(0, $inimigo_hp - $dano_total_combo);
            $turno_valido = true;
            $texto_vantagem = projeto_nove_tem_vantagem($heroi_elemento, $inimigo_elemento) ? ' (vantagem elemental +15%)' : '';
            $relato_heroi = "✨ Turno {$turno}: [{$nome_habilidade}] acertou {$golpes} golpe(s) com WHILE e causou {$dano_total_combo} de dano{$texto_vantagem}!";
        } else {
            $msg_turno = "⚠️ Você precisa de pelo menos 1 Carga para ativar [{$nome_habilidade}]!";
        }
    }

    // 4. ITEM ÚNICO — Ampola de Vitalidade recupera 20% do HP máximo.
    elseif ($acao === 'item') {
        if (!$item_usado) {
            $cura_prevista = (int) ceil($heroi_hp_max * 0.20);
            $cura_real = min($cura_prevista, $heroi_hp_max - $heroi_hp);
            $heroi_hp = min($heroi_hp_max, $heroi_hp + $cura_prevista);
            $item_usado = true;
            $turno_valido = true;
            $relato_heroi = "🧪 Turno {$turno}: {$heroi} usou [{$nome_item}] e recuperou {$cura_real} HP!";
        } else {
            $msg_turno = "⚠️ Você já utilizou [{$nome_item}] nesta batalha!";
        }
    }

    // Contra-ataque do oponente controlado pela IA.
    if ($turno_valido) {
        if ($inimigo_hp <= 0) {
            $inimigo_hp = 0;
            $msg_turno = $relato_heroi . " | 🏆 VITÓRIA! {$inimigo} foi derrotado na Arena das Nove Portas!";
        } else {
            $sorteio_ia = random_int(1, 100);
            $atk_ini_basico = $dados_inimigo['nome_ataque_basico'] ?? 'Ataque Básico';
            $atk_ini_hab = $dados_inimigo['nome_habilidade'] ?? 'Habilidade Especial';

            if ($sorteio_ia <= 70) {
                $dano_ia_base = max(1, $inimigo_ataque - $heroi_defesa + random_int(0, 3));
                $dano_ia = projeto_nove_dano_elemental($dano_ia_base, $inimigo_elemento, $heroi_elemento);
                $heroi_hp = max(0, $heroi_hp - $dano_ia);
                $texto_vantagem_ia = projeto_nove_tem_vantagem($inimigo_elemento, $heroi_elemento) ? ' (vantagem elemental +15%)' : '';
                $relato_ia = "👹 {$inimigo} usou [{$atk_ini_basico}] e causou {$dano_ia} de dano{$texto_vantagem_ia}!";
            } elseif ($sorteio_ia <= 90) {
                $dano_ia_base = max(2, ($inimigo_ataque + 6) - $heroi_defesa);
                $dano_ia = projeto_nove_dano_elemental($dano_ia_base, $inimigo_elemento, $heroi_elemento);
                $heroi_hp = max(0, $heroi_hp - $dano_ia);
                $texto_vantagem_ia = projeto_nove_tem_vantagem($inimigo_elemento, $heroi_elemento) ? ' (vantagem elemental +15%)' : '';
                $relato_ia = "🔥 {$inimigo} usou [{$atk_ini_hab}] e causou {$dano_ia} de dano especial{$texto_vantagem_ia}!";
            } else {
                $cura_ia = 12;
                $cura_real_ia = min($cura_ia, $inimigo_hp_max - $inimigo_hp);
                $inimigo_hp = min($inimigo_hp_max, $inimigo_hp + $cura_ia);
                $relato_ia = "✧ {$inimigo} estabilizou sua ressonância e recuperou {$cura_real_ia} HP.";
            }

            $msg_turno = $relato_heroi . ' | ' . $relato_ia;
            $turno++;

            if ($heroi_hp <= 0) {
                $heroi_hp = 0;
                $msg_turno .= ' | 💠 DERROTA! Seu personagem perdeu o confronto, mas a pesquisa continua.';
            }
        }
    }
}

// Compatibilidade com versões anteriores do motor da aula.
if (isset($mensagem)) {
    $msg_turno = $mensagem;
}
if (isset($heroi_item_usado)) {
    $item_usado = (bool) $heroi_item_usado;
}

// Guarda o estado do combate para que a página mantenha o turno após o POST.
if (session_status() === PHP_SESSION_ACTIVE) {
    $vars_sessao = [
        'batalha_iniciada', 'turno', 'titulo', 'msg_turno', 'log_batalha',
        'heroi_id', 'inimigo_id',
        'heroi', 'heroi_nome', 'heroi_hp', 'heroi_hp_max', 'heroi_ataque', 'heroi_atk', 'heroi_defesa', 'heroi_def', 'heroi_carga',
        'heroi_elemento', 'heroi_passiva', 'heroi_sprite', 'item_usado', 'heroi_item_usado',
        'nome_ataque_basico', 'nome_atk_basico', 'nome_ataque_carregado', 'nome_atk_carregado', 'nome_habilidade', 'nome_item',
        'inimigo', 'inimigo_nome', 'inimigo_hp', 'inimigo_hp_max', 'inimigo_ataque', 'inimigo_atk', 'inimigo_defesa', 'inimigo_def', 'inimigo_carga',
        'inimigo_elemento', 'inimigo_passiva', 'inimigo_sprite'
    ];

    foreach ($vars_sessao as $variavel) {
        if (isset($$variavel)) {
            $_SESSION[$variavel] = $$variavel;
        } elseif (isset($_SESSION[$variavel])) {
            $$variavel = $_SESSION[$variavel];
        }
    }
}

$titulo = $titulo ?? 'Projeto Nove — Arena das Nove Portas';
$msg_turno = $msg_turno ?? 'A ressonância foi iniciada. Escolha sua ação.';

// Percentuais corretos das barras de vida (cada barra usa o HP do próprio personagem).
$heroi_pct = (int) max(0, min(100, round(($heroi_hp / $heroi_hp_max) * 100)));
$inimigo_pct = (int) max(0, min(100, round(($inimigo_hp / $inimigo_hp_max) * 100)));

// Função de escape para impedir que nomes ou mensagens quebrem o HTML.
$e = static function ($valor): string {
    return htmlspecialchars((string) $valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};

$elemento_heroi_css = 'elemento-' . strtolower(str_replace(['Í', 'É', ' '], ['i', 'e', '-'], $heroi_elemento));
$elemento_inimigo_css = 'elemento-' . strtolower(str_replace(['Í', 'É', ' '], ['i', 'e', '-'], $inimigo_elemento));
$heroi_tem_vantagem = projeto_nove_tem_vantagem($heroi_elemento, $inimigo_elemento);
$inimigo_tem_vantagem = projeto_nove_tem_vantagem($inimigo_elemento, $heroi_elemento);
$batalha_encerrada = ($heroi_hp <= 0 || $inimigo_hp <= 0);
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $e($titulo); ?></title>
    <link rel="stylesheet" href="style.css">
    <style>
        :root {
            color-scheme: dark;
            --fundo: #090a12;
            --painel: rgba(20, 22, 37, .94);
            --linha: rgba(177, 183, 220, .18);
            --texto: #f1f1fa;
            --suave: #a8abc2;
            --eco: #56a9ee;
            --veu: #b08af2;
            --impeto: #e17863;
            --dourado: #e6c77c;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            color: var(--texto);
            background:
                radial-gradient(ellipse at 15% 8%, rgba(55, 101, 171, .18), transparent 34%),
                radial-gradient(ellipse at 85% 12%, rgba(135, 67, 150, .16), transparent 32%),
                linear-gradient(145deg, #080912, #111221 55%, #090a12);
            font-family: Inter, Segoe UI, Arial, sans-serif;
        }
        .container { width: min(1120px, calc(100% - 32px)); margin: 0 auto; padding: 30px 0 44px; }
        .topo { text-align: center; margin: 0 auto 22px; }
        .eyebrow { color: var(--dourado); font-size: .75rem; font-weight: 800; letter-spacing: .24em; text-transform: uppercase; }
        .topo h1 { margin: 8px 0; font-size: clamp(1.9rem, 5vw, 3.2rem); letter-spacing: .06em; text-transform: uppercase; }
        .topo p { margin: 0; color: var(--suave); letter-spacing: .05em; }
        .lore-banner, .painel, .card {
            background: var(--painel);
            border: 1px solid var(--linha);
            border-radius: 18px;
            box-shadow: 0 18px 55px rgba(0, 0, 0, .28);
        }
        .lore-banner { margin: 22px 0; padding: 17px 20px; text-align: center; }
        .lore-banner strong { display: block; color: var(--dourado); letter-spacing: .12em; text-transform: uppercase; font-size: .78rem; }
        .lore-banner p { margin: 8px 0 0; color: #c7c9d8; line-height: 1.55; }
        .painel { padding: 18px 20px; margin: 18px 0; }
        .mensagem-turno { margin: 0; line-height: 1.6; }
        .arena { display: grid; grid-template-columns: minmax(0, 1fr) auto minmax(0, 1fr); gap: 18px; align-items: center; }
        .card { min-width: 0; padding: 22px; position: relative; overflow: hidden; }
        .card::before { content: ''; position: absolute; inset: 0 0 auto; height: 4px; background: var(--linha); }
        .card.elemento-eco::before { background: var(--eco); }
        .card.elemento-veu::before { background: var(--veu); }
        .card.elemento-impeto::before { background: linear-gradient(90deg, var(--impeto), var(--dourado)); }
        .tag { display: inline-flex; align-items: center; gap: 7px; color: var(--suave); font-size: .72rem; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        .elemento-nome { font-weight: 900; }
        .elemento-nome.elemento-eco { color: var(--eco); }
        .elemento-nome.elemento-veu { color: var(--veu); }
        .elemento-nome.elemento-impeto { color: var(--impeto); }
        .sprite { display: block; width: min(170px, 70%); height: 170px; object-fit: contain; margin: 14px auto; image-rendering: pixelated; }
        .espelhar { transform: scaleX(-1); }
        .card h2 { margin: 10px 0 5px; font-size: 1.2rem; overflow-wrap: anywhere; }
        .classe { color: var(--suave); font-size: .9rem; margin: 0 0 16px; }
        .hp-label { display: flex; justify-content: space-between; gap: 10px; margin: 0 0 7px; color: #d9dbea; font-size: .86rem; }
        .barra-fundo { height: 12px; background: #34364b; border-radius: 99px; overflow: hidden; }
        .barra-hp { height: 100%; width: 0; background: linear-gradient(90deg, #3cba86, #9be0a5); border-radius: inherit; transition: width .25s ease; }
        .inimigo-bar { background: linear-gradient(90deg, #a64a59, #e28a83); }
        .atributos { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 8px; margin-top: 16px; }
        .atributos span { padding: 9px 7px; border: 1px solid var(--linha); border-radius: 10px; color: #daddf0; text-align: center; font-size: .82rem; }
        .passiva { margin: 12px 0 0; padding: 10px 12px; background: rgba(255,255,255,.035); border-radius: 10px; color: #c4c7db; font-size: .84rem; }
        .versus { color: var(--dourado); font-weight: 900; font-size: 1.2rem; letter-spacing: .15em; text-shadow: 0 0 22px rgba(230,199,124,.25); }
        .vantagem { margin: 16px 0 0; padding: 10px 13px; border-radius: 10px; color: #e8d9ac; background: rgba(230,199,124,.08); border: 1px solid rgba(230,199,124,.2); font-size: .85rem; text-align: center; }
        .painel h3 { margin: 0 0 14px; font-size: 1rem; letter-spacing: .04em; }
        .grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; }
        .btn { min-height: 72px; padding: 13px 15px; border: 1px solid var(--linha); border-radius: 12px; background: #25283e; color: var(--texto); font-size: .94rem; font-weight: 800; cursor: pointer; transition: transform .15s ease, border-color .15s ease, background .15s ease; }
        .btn:hover:not(:disabled) { transform: translateY(-2px); border-color: rgba(230,199,124,.65); background: #30334d; }
        .btn small { display: block; margin-top: 6px; color: #c0c3d7; font-size: .78rem; font-weight: 500; }
        .btn-basico { border-left: 4px solid var(--eco); }
        .btn-carregado { border-left: 4px solid var(--impeto); }
        .btn-habilidade { border-left: 4px solid var(--veu); }
        .btn-item { border-left: 4px solid var(--dourado); }
        .btn-secundario { min-height: 48px; background: rgba(255,255,255,.045); }
        .btn:disabled { opacity: .4; cursor: not-allowed; }
        .rodape { margin-top: 22px; color: #777d9a; font-size: .78rem; text-align: center; letter-spacing: .08em; }
        @media (max-width: 760px) {
            .arena { grid-template-columns: 1fr; }
            .versus { text-align: center; }
            .card { padding: 18px; }
            .sprite { height: 140px; }
        }
        @media (max-width: 480px) {
            .container { width: min(100% - 20px, 1120px); padding-top: 20px; }
            .grid-2 { grid-template-columns: 1fr; }
            .atributos { grid-template-columns: 1fr 1fr; }
            .painel { padding: 15px; }
        }
    </style>
</head>
<body>
<div class="container">
    <header class="topo">
        <div class="eyebrow">Instituto Limiar • Registro de Combate</div>
        <h1><?php echo $e($titulo); ?></h1>
        <p>Arena das Nove Portas<?php echo ' • Turno #' . (int) $turno; ?></p>
    </header>

    <section class="lore-banner">
        <strong>Projeto Nove — Protocolo de Ressonância</strong>
        <p>Nove participantes. Três camadas elementais. Uma arena construída para testar a conexão com o Núcleo Limiar. Vença o confronto para avançar na investigação.</p>
    </section>

    <section class="painel" aria-live="polite">
        <p class="mensagem-turno"><strong><?php echo $e($msg_turno); ?></strong></p>
        <?php if ($heroi_tem_vantagem): ?>
            <div class="vantagem">Ressonância favorável: <?php echo $e($heroi_elemento); ?> tem vantagem sobre <?php echo $e($inimigo_elemento); ?> (+15% de dano).</div>
        <?php elseif ($inimigo_tem_vantagem): ?>
            <div class="vantagem">Atenção: <?php echo $e($inimigo_elemento); ?> tem vantagem elemental sobre <?php echo $e($heroi_elemento); ?>. O oponente causa +15% de dano.</div>
        <?php else: ?>
            <div class="vantagem">Ressonância neutra: nenhum dos elementos possui vantagem nesta batalha.</div>
        <?php endif; ?>
    </section>

    <main class="arena">
        <!-- Cartão do personagem controlado pelo jogador -->
        <section class="card <?php echo $e($elemento_heroi_css); ?>">
            <span class="tag">SEU PERSONAGEM • <span class="elemento-nome <?php echo $e($elemento_heroi_css); ?>"><?php echo $e($heroi_elemento); ?></span></span>

            <?php if ($heroi_sprite !== '' && is_file(__DIR__ . '/' . ltrim($heroi_sprite, '/'))): ?>
                <img src="<?php echo $e($heroi_sprite); ?>" alt="Sprite de <?php echo $e($heroi); ?>" class="sprite">
            <?php endif; ?>

            <h2><?php echo $e($heroi); ?></h2>
            <p class="classe"><?php echo $e($heroi_classe); ?></p>
            <p class="hp-label"><span>Pontos de Vida</span><strong><?php echo (int) $heroi_hp; ?> / <?php echo (int) $heroi_hp_max; ?></strong></p>
            <div class="barra-fundo"><div class="barra-hp" style="width: <?php echo $heroi_pct; ?>%;"></div></div>

            <div class="atributos">
                <span>ATK: <?php echo (int) $heroi_ataque; ?></span>
                <span>DEF: <?php echo (int) $heroi_defesa; ?></span>
                <span>Carga: <?php echo (int) $heroi_carga; ?></span>
            </div>
            <?php if ($heroi_passiva !== ''): ?>
                <p class="passiva"><strong>Passiva:</strong> <?php echo $e($heroi_passiva); ?></p>
            <?php endif; ?>
        </section>

        <div class="versus" aria-label="contra">VS</div>

        <!-- Cartão do oponente controlado pela IA -->
        <section class="card <?php echo $e($elemento_inimigo_css); ?>">
            <span class="tag">OPONENTE • <span class="elemento-nome <?php echo $e($elemento_inimigo_css); ?>"><?php echo $e($inimigo_elemento); ?></span></span>

            <?php if ($inimigo_sprite !== '' && is_file(__DIR__ . '/' . ltrim($inimigo_sprite, '/'))): ?>
                <img src="<?php echo $e($inimigo_sprite); ?>" alt="Sprite de <?php echo $e($inimigo); ?>" class="sprite espelhar">
            <?php endif; ?>

            <h2><?php echo $e($inimigo); ?></h2>
            <p class="classe"><?php echo $e($inimigo_classe); ?></p>
            <p class="hp-label"><span>Pontos de Vida</span><strong><?php echo (int) $inimigo_hp; ?> / <?php echo (int) $inimigo_hp_max; ?></strong></p>
            <div class="barra-fundo"><div class="barra-hp inimigo-bar" style="width: <?php echo $inimigo_pct; ?>%;"></div></div>

            <div class="atributos">
                <span>ATK: <?php echo (int) $inimigo_ataque; ?></span>
                <span>DEF: <?php echo (int) $inimigo_defesa; ?></span>
                <span>Carga: <?php echo (int) $inimigo_carga; ?></span>
            </div>
            <?php if ($inimigo_passiva !== ''): ?>
                <p class="passiva"><strong>Passiva:</strong> <?php echo $e($inimigo_passiva); ?></p>
            <?php endif; ?>
        </section>
    </main>

    <section class="painel">
        <h3>Escolha sua ação no turno</h3>
        <form method="POST" class="grid-2">
            <button type="submit" name="acao" value="basico" class="btn btn-basico" <?php echo $batalha_encerrada ? 'disabled' : ''; ?>>
                Ataque Básico
                <small><?php echo $e($nome_ataque_basico); ?> • Gera +1 Carga</small>
            </button>
            <button type="submit" name="acao" value="carregado" class="btn btn-carregado" <?php echo ($batalha_encerrada || $heroi_carga < 2) ? 'disabled' : ''; ?>>
                Ataque Carregado
                <small><?php echo $e($nome_ataque_carregado); ?> • Custa 2 Cargas</small>
            </button>
            <button type="submit" name="acao" value="habilidade" class="btn btn-habilidade" <?php echo ($batalha_encerrada || $heroi_carga < 1) ? 'disabled' : ''; ?>>
                Habilidade Especial
                <small><?php echo $e($nome_habilidade); ?> • Custa toda a Carga</small>
            </button>
            <button type="submit" name="acao" value="item" class="btn btn-item" <?php echo ($batalha_encerrada || $item_usado) ? 'disabled' : ''; ?>>
                Usar Consumível
                <small><?php echo $e($nome_item); ?> • 1 vez por batalha</small>
            </button>
        </form>

        <form method="POST" class="grid-2" style="margin-top: 12px;">
            <button type="submit" name="acao" value="nova_batalha" class="btn btn-secundario">
                ⚔️ Próximo Oponente
                <small>Avançar para o próximo confronto da Arena</small>
            </button>
            <button type="submit" name="acao" value="reiniciar" class="btn btn-secundario">
                ↻ Trocar de Personagem
                <small>Selecionar o próximo participante</small>
            </button>
        </form>
    </section>

    <footer class="rodape">PROJETO NOVE • INSTITUTO LIMIAR • ARENA DAS NOVE PORTAS</footer>
</div>
</body>
</html>
