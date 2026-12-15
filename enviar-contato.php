<?php

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);

    echo json_encode([
        'success' => false,
        'message' => 'Método não permitido.'
    ]);

    exit;
}

// RECEBIMENTO DOS DADOS

$nome = trim($_POST['nome'] ?? '');
$email = trim($_POST['email'] ?? '');
$telefone = trim($_POST['telefone'] ?? '');
$area = trim($_POST['area'] ?? '');
$empresa = trim($_POST['empresa'] ?? '');
$mensagem = trim($_POST['mensagem'] ?? '');
$privacidade = isset($_POST['privacidade']);

// VALIDAÇÕES

if (
    $nome === '' ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    $telefone === '' ||
    $area === '' ||
    $mensagem === '' ||
    !$privacidade
) {
    http_response_code(422);

    echo json_encode([
        'success' => false,
        'message' => 'Confira os campos obrigatórios e tente novamente.'
    ]);

    exit;
}

if (
    mb_strlen($nome) > 120 ||
    mb_strlen($telefone) > 20 ||
    mb_strlen($area) > 80 ||
    mb_strlen($empresa) > 150 ||
    mb_strlen($mensagem) > 500
) {
    http_response_code(422);

    echo json_encode([
        'success' => false,
        'message' => 'Um ou mais campos ultrapassaram o limite permitido.'
    ]);

    exit;
}

// DESTINATÁRIO DA CFD
// Substituir pelo endereço definitivo quando ele for criado.

$destinatario = 'contato@seudominio.com.br';

// PREPARAÇÃO DO E-MAIL

$assunto = 'Nova solicitação pelo site - CFD';

$corpo = "
NOVA SOLICITAÇÃO PELO SITE CFD

Nome: {$nome}
E-mail: {$email}
Telefone: {$telefone}
Área de interesse: {$area}
Empresa/Organização: {$empresa}

Mensagem:
{$mensagem}
";

// RESPOSTA TEMPORÁRIA
// O envio será implementado na etapa de configuração SMTP.

http_response_code(503);

echo json_encode([
    'success' => false,
    'message' => 'O recebimento de solicitações estará disponível em breve.'
]);

exit;
