<?php
echo "PHP funcionando!";
?>

<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $telefone = filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_STRING);
    $tipo = filter_input(INPUT_POST, 'appointmentType', FILTER_SANITIZE_STRING);
    $participantes = filter_input(INPUT_POST, 'people', FILTER_SANITIZE_STRING);
    $data = filter_input(INPUT_POST, 'date', FILTER_SANITIZE_STRING);
    $hora = filter_input(INPUT_POST, 'time', FILTER_SANITIZE_STRING);
    $instrumento = filter_input(INPUT_POST, 'instrument', FILTER_SANITIZE_STRING);
    $mensagem = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
    $preferencia = filter_input(INPUT_POST, 'preferencia_contato', FILTER_SANITIZE_STRING);

    if (!$nome || !$email || !$telefone || !$tipo || !$data || !$hora || !$preferencia) {
        http_response_code(400);
        echo "Por favor, preencha todos os campos obrigatórios.";
        exit;
    }

    if (empty($participantes)) {
        $participantes = 'Não informado';
    }

    if ($tipo === 'aula' && !$instrumento) {
        http_response_code(400);
        echo "Por favor, selecione um instrumento para a aula experimental.";
        exit;
    }

    $to = "helo.clement.cardoso@gmail.com";
    $subject = "Nova Solicitação de Agendamento - Escola de Música";

    $body = "Nova solicitação recebida:\n\n";
    $body .= "Nome: $nome\n";
    $body .= "Email: $email\n";
    $body .= "Telefone: $telefone\n";
    $body .= "Tipo de Agendamento: $tipo\n";
    $body .= "Número de Participantes: $participantes\n";
    if ($tipo === 'aula') {
      $body .= "Instrumento escolhido: $instrumento\n";
    }
    $body .= "Data: $data\n";
    $body .= "Horário: $hora\n";
    $body .= "Preferência de Contato: $preferencia\n";
    $body .= "Mensagem: $mensagem\n";

    $headers = "From: $email\r\n";
    $headers .= "Reply-To: $email\r\n";

    if (mail($to, $subject, $body, $headers)) {
        http_response_code(200);
        echo "Enviado com sucesso!";
    } else {
        http_response_code(500);
        echo "Erro ao enviar o email.";
    }
} else {
    http_response_code(405);
    echo "Método inválido.";
}
?>
