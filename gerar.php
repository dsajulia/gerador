<?php
/**
 * api/gerar.php
 * Gerador de Pretextos — geração pré-definida (sorteio de elementos)
 *
 * Parâmetros esperados (GET):
 *   tipo              -> "pretextos" (fixo nesta versão)
 *   modo              -> "predefinido" (obrigatório) ou "ia" (não implementado)
 *   assunto           -> texto informado pelo usuário
 *   reroll            -> opcional: "culpado_inesperado" | "imprevisto_bizarro" | "consequencia"
 *   atual_culpado_inesperado, atual_imprevisto_bizarro, atual_consequencia
 *                     -> opcional: valores atuais na tela, para manter no reroll
 */

header('Content-Type: application/json; charset=utf-8');

// ---------- Listas de elementos (mínimo 5 opções cada, conforme enunciado) ----------

$culpados_inesperados = [
    'meu pendrive',
    'a calopsita da minha vizinha',
    'o roteador de casa',
    'meu despertador quântico',
    'um aplicativo de meditação',
    'a impressora do laboratório',
    'meu gato',
];

$imprevistos_bizarros = [
    'confundiu meu arquivo com uma atualização urgente',
    'teve uma crise de identidade e virou impressora',
    'ativou o modo férias sem avisar ninguém',
    'entrou em modo filosófico e travou',
    'decidiu reorganizar minhas pastas sozinho',
    'começou a falar em outro idioma',
    'apagou tudo achando que era lixo',
];

$consequencias = [
    'preciso recuperar o documento do limbo da nuvem',
    'agora preciso convencê-lo de que ele não é uma impressora',
    'tive que negociar com ele por quinze minutos',
    'só volta ao normal depois de um reinício espiritual',
    'ainda estou tentando entender o que aconteceu',
    'precisei chamar um amigo para traduzir a situação',
    'até agora ninguém sabe explicar o motivo',
];

// ---------- Funções auxiliares ----------

function sortear(array $lista): string
{
    return $lista[array_rand($lista)];
}

function montarFrase(string $assunto, string $culpado, string $imprevisto, string $consequencia): string
{
    $assunto = trim($assunto);
    $assunto = mb_strtoupper(mb_substr($assunto, 0, 1)) . mb_substr($assunto, 1);

    return "{$assunto}, pois {$culpado} {$imprevisto} e {$consequencia}.";
}

function responderErro(string $mensagem, int $status = 400): void
{
    http_response_code($status);
    echo json_encode(['erro' => $mensagem], JSON_UNESCAPED_UNICODE);
    exit;
}

// ---------- Leitura dos parâmetros ----------

$tipo = $_GET['tipo'] ?? 'pretextos';
$modo = $_GET['modo'] ?? 'predefinido';
$assunto = isset($_GET['assunto']) ? trim($_GET['assunto']) : '';
$reroll = $_GET['reroll'] ?? null;

if ($assunto === '') {
    responderErro('O campo "assunto" é obrigatório.');
}

if ($tipo !== 'pretextos') {
    responderErro('Este projeto implementa apenas o gerador de Pretextos nesta versão.');
}

// A trilha avançada (LLM) não foi implementada por causa do prazo da turma.
if ($modo === 'ia') {
    http_response_code(501);
    echo json_encode([
        'gerador' => 'pretextos',
        'modo' => 'nao-implementado',
        'erro' => 'A geração por IA não foi implementada nesta entrega (trilha avançada opcional).',
    ], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($modo !== 'predefinido') {
    responderErro('Modo inválido. Use "predefinido".');
}

// ---------- Elementos atuais na tela (para reroll parcial) ----------

$culpado = $_GET['atual_culpado_inesperado'] ?? null;
$imprevisto = $_GET['atual_imprevisto_bizarro'] ?? null;
$consequencia = $_GET['atual_consequencia'] ?? null;

$elementosValidos = [
    'culpado_inesperado' => $culpados_inesperados,
    'imprevisto_bizarro' => $imprevistos_bizarros,
    'consequencia' => $consequencias,
];

if ($reroll !== null && !array_key_exists($reroll, $elementosValidos)) {
    responderErro('Elemento de reroll inválido.');
}

// Se for reroll, mantém os outros elementos (se enviados) e sorteia só o pedido.
// Se não houver valores atuais (primeira geração), sorteia os três.
if ($reroll === 'culpado_inesperado' || $culpado === null) {
    $culpado = sortear($culpados_inesperados);
}
if ($reroll === 'imprevisto_bizarro' || $imprevisto === null) {
    $imprevisto = sortear($imprevistos_bizarros);
}
if ($reroll === 'consequencia' || $consequencia === null) {
    $consequencia = sortear($consequencias);
}

$frase = montarFrase($assunto, $culpado, $imprevisto, $consequencia);

// ---------- Resposta ----------

$resposta = [
    'gerador' => 'pretextos',
    'modo' => 'predefinido',
    'assunto' => $assunto,
    'elementos' => [
        'culpado_inesperado' => $culpado,
        'imprevisto_bizarro' => $imprevisto,
        'consequencia' => $consequencia,
    ],
    'frase' => $frase,
    'reroll_disponivel' => [
        'culpado_inesperado',
        'imprevisto_bizarro',
        'consequencia',
    ],
    'linhas_maximas' => 5,
];

if ($reroll !== null) {
    $resposta['reroll'] = $reroll;
}

echo json_encode($resposta, JSON_UNESCAPED_UNICODE);
