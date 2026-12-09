<?php
// =========================================================================
// PROJETO NOVE — INICIALIZAÇÃO E CONTROLE DA BATALHA
// Usa personagens.php como cadastro único dos nove participantes.
// =========================================================================
session_start();
require __DIR__ . '/personagens.php';

$total_personagens = count($personagens);

function projeto_nove_limpar_estado_batalha(): void
{
    $chaves = [
        'turno', 'msg_turno', 'log_batalha',
        'heroi', 'heroi_nome', 'heroi_hp', 'heroi_hp_max', 'heroi_ataque', 'heroi_atk',
        'heroi_defesa', 'heroi_def', 'heroi_carga', 'heroi_elemento', 'heroi_passiva',
        'heroi_sprite', 'item_usado', 'heroi_item_usado',
        'nome_ataque_basico', 'nome_atk_basico', 'nome_ataque_carregado',
        'nome_atk_carregado', 'nome_habilidade', 'nome_item',
        'inimigo', 'inimigo_nome', 'inimigo_hp', 'inimigo_hp_max',
        'inimigo_ataque', 'inimigo_atk', 'inimigo_defesa', 'inimigo_def',
        'inimigo_carga', 'inimigo_elemento', 'inimigo_passiva', 'inimigo_sprite'
    ];

    foreach ($chaves as $chave) {
        unset($_SESSION[$chave]);
    }
}

$acao = (string) ($_POST['acao'] ?? '');

// Seleção de personagem recebida de index.php.
if (isset($_POST['heroi_id'])) {
    $novo_heroi_id = filter_var($_POST['heroi_id'], FILTER_VALIDATE_INT);

    if ($novo_heroi_id !== false && isset($personagens[$novo_heroi_id])) {
        $heroi_id = (int) $novo_heroi_id;
        $inimigo_id = ($heroi_id + 1) % $total_personagens;
        projeto_nove_limpar_estado_batalha();
    }
} else {
    $heroi_id = isset($_SESSION['heroi_id']) ? (int) $_SESSION['heroi_id'] : 0;
    $inimigo_id = isset($_SESSION['inimigo_id']) ? (int) $_SESSION['inimigo_id'] : (($heroi_id + 1) % $total_personagens);
}

// Avança para o próximo oponente, preservando o personagem escolhido.
if ($acao === 'nova_batalha') {
    $inimigo_id = ($inimigo_id + 1) % $total_personagens;
    if ($inimigo_id === $heroi_id) {
        $inimigo_id = ($inimigo_id + 1) % $total_personagens;
    }
    projeto_nove_limpar_estado_batalha();
    unset($_POST['acao']);
}

// Retorna à tela de seleção para escolher qualquer um dos nove personagens.
if ($acao === 'reiniciar') {
    projeto_nove_limpar_estado_batalha();
    unset($_SESSION['heroi_id'], $_SESSION['inimigo_id']);
    header('Location: index.php');
    exit;
}

// Valida os IDs para impedir referências inexistentes ou confronto consigo mesmo.
if (!isset($personagens[$heroi_id])) {
    $heroi_id = 0;
}
if (!isset($personagens[$inimigo_id]) || $inimigo_id === $heroi_id) {
    $inimigo_id = ($heroi_id + 1) % $total_personagens;
}

$_SESSION['heroi_id'] = $heroi_id;
$_SESSION['inimigo_id'] = $inimigo_id;

$dados_heroi = $personagens[$heroi_id];
$dados_inimigo = $personagens[$inimigo_id];

// Dados do herói.
$heroi = $dados_heroi['nome'];
$heroi_nome = $heroi;
$heroi_hp_max = (int) $dados_heroi['hp'];
$heroi_ataque = (int) $dados_heroi['ataque'];
$heroi_atk = $heroi_ataque;
$heroi_defesa = (int) $dados_heroi['defesa'];
$heroi_def = $heroi_defesa;
$heroi_elemento = $dados_heroi['elemento'];
$heroi_passiva = $dados_heroi['passiva'];
$heroi_sprite = $dados_heroi['sprite'];
$heroi_classe = $dados_heroi['classe'];

// Dados do oponente.
$inimigo = $dados_inimigo['nome'];
$inimigo_nome = $inimigo;
$inimigo_hp_max = (int) $dados_inimigo['hp'];
$inimigo_ataque = (int) $dados_inimigo['ataque'];
$inimigo_atk = $inimigo_ataque;
$inimigo_defesa = (int) $dados_inimigo['defesa'];
$inimigo_def = $inimigo_defesa;
$inimigo_elemento = $dados_inimigo['elemento'];
$inimigo_passiva = $dados_inimigo['passiva'];
$inimigo_sprite = $dados_inimigo['sprite'];
$inimigo_classe = $dados_inimigo['classe'];

// Nomes dos ataques e consumível.
$nome_ataque_basico = $dados_heroi['nome_ataque_basico'];
$nome_ataque_carregado = $dados_heroi['nome_ataque_carregado'];
$nome_habilidade = $dados_heroi['nome_habilidade'];
$nome_item = $dados_heroi['nome_item'];

// Multiplicadores de dano específicos do personagem.
$heroi_mult_basico = (float) $dados_heroi['multiplicador_basico'];
$heroi_mult_carregado = (float) $dados_heroi['multiplicador_carregado'];

// Recupera o estado do combate ou inicia a luta com HP e cargas completas.
$heroi_hp = isset($_SESSION['heroi_hp']) ? (int) $_SESSION['heroi_hp'] : $heroi_hp_max;
$inimigo_hp = isset($_SESSION['inimigo_hp']) ? (int) $_SESSION['inimigo_hp'] : $inimigo_hp_max;
$turno = isset($_SESSION['turno']) ? (int) $_SESSION['turno'] : 1;
$heroi_carga = isset($_SESSION['heroi_carga']) ? (int) $_SESSION['heroi_carga'] : 0;
$inimigo_carga = isset($_SESSION['inimigo_carga']) ? (int) $_SESSION['inimigo_carga'] : 0;
$item_usado = isset($_SESSION['item_usado']) ? (bool) $_SESSION['item_usado'] : false;
$batalha_iniciada = true;
$msg_turno = $_SESSION['msg_turno'] ?? 'A ressonância começou. Escolha sua ação.';

include __DIR__ . '/template_batalha.php';
