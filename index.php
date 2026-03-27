<?php
include_once './conexao.php';
require './lib/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulário de Contato - Bootstrap</title>
    <!-- Link do CSS do Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .form-container {
            max-width: 600px;
            margin: 50px auto;
            background: #fff;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>

<body>

    <?php

    $dados = filter_input_array(INPUT_POST, FILTER_DEFAULT);

    if ($_SERVER['REQUEST_METHOD'] == 'POST') {
        //var_dump($dados);
        unset($dados['SendAddMsg']);

        $query_msg = "INSERT INTO contatos
                    (nome, email, assunto, conteudo, created_at)
                    VALUES (:nome, :email, :assunto, :conteudo, NOW())";
        $cad_msg = $conn->prepare($query_msg);

        $cad_msg->bindParam(':nome', $dados['nome'], PDO::PARAM_STR);
        $cad_msg->bindParam(':email', $dados['email'], PDO::PARAM_STR);
        $cad_msg->bindParam(':assunto', $dados['assunto'], PDO::PARAM_STR);
        $cad_msg->bindParam(':conteudo', $dados['conteudo'], PDO::PARAM_STR);

        $cad_msg->execute();

        if ($cad_msg->rowCount()) {
            $mail = new PHPMailer(true);

            try {
                //Server settings
                //$mail->SMTPDebug = SMTP::DEBUG_SERVER;        
                $mail->CharSet = "UTF-8";
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'zyzf4yko0802@gmail.com';
                $mail->Password   = 'mcvmoxflleatinwj';
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;

                //E-mail enviado para o cliente
                $mail->setFrom('zyzf4yko0802@gmail.com', 'Atendimento');
                $mail->addAddress($dados['email'], $dados['nome']);

                $mail->isHTML(true);
                $mail->Subject = 'Recebi a mensagem de contato';
                $mail->Body = "Prezado(a) " . $dados['nome'] . "<br><br>Recebi o seu e-mail.<br>Será lido o mais rápido possível.<br>Em breve será respondido.<br><br>Assunto: " . $dados['assunto'] . "<br>Conteúdo: " . $dados['conteudo'];
                $mail->AltBody = "Prezado(a) " . $dados['nome'] . "\n\nRecebi o seu e-mail.\nSerá lido o mais rápido possível.\nEm breve será respondido.\n\nAssunto: " . $dados['assunto'] . "\nConteúdo: " . $dados['conteudo'];

                $mail->send(); //Enviar email

                $mail->clearAddresses(); //limpar os destinatario

                //E-mail enviado para o colaborador
                $mail->setFrom('zyzf4yko0802@gmail.com', 'Atendimento');
                $mail->addAddress('kelly@celke.com.br', 'Kelly');

                $mail->isHTML(true);
                $mail->Subject = $dados['assunto'];
                $mail->Body = "Nome: " . $dados['nome'] . "<br>Email: " . $dados['email'] . "<br>Assunto: " . $dados['assunto'] . "<br>Conteúdo: " . $dados['conteudo'];
                $mail->AltBody = "Nome: " . $dados['nome'] . "\nEmail: " . $dados['email'] . "\nAssunto: " . $dados['assunto'] . "\nConteúdo: " . $dados['conteudo'];

                $mail->send();

                echo "Mensagem enviada com sucesso!<br>";
                unset($dados);
            } catch (Exception $e) {

                echo "Erro: Mensagem não enviada com sucesso!<br>";
            }
        } else {
            echo "Erro: Mensagem não enviada com sucesso!<br>";
        }
    }
    ?>

    <div class="container">
        <div class="form-container">
            <h2 class="mb-4 text-center">Entre em Contato</h2>

            <form name="AddMsg" action="#" method="POST">

                <div class="mb-3">
                    <label for="nome" class="form-label">Nome</label>
                    <input type="text" class="form-control" id="nome" name="nome" value="<?php if (isset($dados['nome'])) {
                                                                                                echo $dados['nome'];
                                                                                            }  ?>" placeholder="Digite seu nome completo" required>
                </div>


                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input type="email" class="form-control" id="email" name="email" value="<?php if (isset($dados['email'])) {
                                                                                                echo $dados['email'];
                                                                                            } ?>" placeholder="nome@exemplo.com" required>
                </div>


                <div class="mb-3">
                    <label for="assunto" class="form-label">Assunto</label>
                    <input type="text" class="form-control" id="assunto" name="assunto" value="<?php if (isset($dados['assunto'])) {
                                                                                                    echo $dados['assunto'];
                                                                                                } ?>" placeholder="Qual o motivo do contato?" required>
                </div>


                <div class="mb-3">
                    <label for="conteudo" class="form-label">Conteúdo (Mensagem)</label>
                    <textarea class="form-control" id="conteudo" name="conteudo" rows="5" placeholder="Escreva sua mensagem aqui..." required>
                
                    </textarea>
                </div>


                <div class="d-grid">
                    <button type="submit" name="SendAddMgs" id="SendAddMgs" class="btn btn-primary">Enviar Mensagem</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Link do JS do Bootstrap (opcional, mas recomendado para componentes interativos) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>