<?php
// Recebimento dos dados enviados via POST e armazenamento em variáveis
$nome = isset($_POST['nome1']) ? $_POST['nome1'] : 'Não informado';
$idade = isset($_POST['idade2']) ? $_POST['idade2'] : 'Não informada';
$profissao = isset($_POST['profissao3']) ? $_POST['profissao3'] : 'Não informada';
$salario = isset($_POST['salario4']) ? $_POST['salario4'] : '0.00';
$experiencia = isset($_POST['experiencia5']) ? $_POST['experiencia5'] : 'Não informada';

// Formatação do salário para padrão monetário brasileiro
$salarioFormatado = number_format((float)$salario, 2, ',', '.');
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de Cadastro - Brincos e Companhia</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body class="w3-light-grey">

    <div class="w3-container w3-content w3-padding-32" style="max-width: 650px;">
        <div class="w3-card-4 w3-white w3-round-large">
            <div class="w3-container w3-teal w3-round-large">
                <h2>Dados Recebidos com Sucesso!</h2>
            </div>

            <div class="w3-container w3-padding-16">
                <!-- Exibição das informações uma por linha -->
                <p><b>Nome Completo:</b> <?php echo htmlspecialchars($nome); ?></p>
                <p><b>Idade:</b> <?php echo htmlspecialchars($idade); ?> anos</p>
                <p><b>Profissão:</b> <?php echo htmlspecialchars($profissao); ?></p>
                <p><b>Salário Pretendido:</b> R$ <?php echo $salarioFormatado; ?></p>
                <p><b>Experiência Anterior:</b> <?php echo nl2br(htmlspecialchars($experiencia)); ?></p>

                <hr class="w3-border-teal">

                <!-- Mensagem personalizada obrigatória contendo nome, profissão e experiência -->
                <div class="w3-panel w3-pale-green w3-leftbar w3-border-green w3-padding-16">
                    <h3>Confirmação de Análise</h3>
                    <p>
                        Agradecemos a candidatura de <b><?php echo htmlspecialchars($nome); ?></b>! 
                        Analisamos o perfil para a vaga de <b><?php echo htmlspecialchars($profissao); ?></b> 
                        e destacamos a seguinte trajetória informada: <i>"<?php echo htmlspecialchars($experiencia); ?>"</i>.
                        Em breve nossa equipe entrará em contato.
                    </p>
                </div>

                <!-- Botão de retorno ao formulário -->
                <div class="w3-center w3-margin-top">
                    <a href="cadastro.html" class="w3-button w3-teal w3-round-large">Voltar ao Formulário</a>
                </div>
            </div>
        </div>
    </div>

</body>
</html>