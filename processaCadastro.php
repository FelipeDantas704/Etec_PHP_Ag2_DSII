<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmação de Cadastro - Brincos & Cia</title>
    <link rel="stylesheet" href="https://www.w3schools.com/w3css/4/w3.css">
</head>
<body class="w3-light-grey">

<div class="w3-container w3-content w3-margin-top" style="max-width:700px;">
    <div class="w3-card-4 w3-white w3-round">

        <div class="w3-container w3-pink w3-round-top">
            <h2>Sucesso!</h2>
            <p>Dados recebidos com sucesso.</p>
        </div>

        <div class="w3-container w3-padding-16">
            <?php
            
            $nomeRecebido = htmlspecialchars($_POST['nome1']);
            $idadeRecebida = htmlspecialchars($_POST['idade2']);
            $profissaoRecebida = htmlspecialchars($_POST['profissao3']);
            $salarioRecebido = htmlspecialchars($_POST['salario4']);
            $experienciaRecebida = htmlspecialchars($_POST['experiencia5']);

           
            echo "<h3>Resumo dos Dados Cadastrados:</h3>";
            echo "<ul class='w3-ul w3-border w3-hoverable w3-margin-bottom'>";
            echo "<li><b>Nome:</b> " . $nomeRecebido . "</li>";
            echo "<li><b>Idade:</b> " . $idadeRecebida . " anos</li>";
            echo "<li><b>Profissão:</b> " . $profissaoRecebida . "</li>";
            echo "<li><b>Salário Pretendido:</b> R$ " . number_format($salarioRecebido, 2, ',', '.') . "</li>";
            echo "<li><b>Experiência Anterior:</b><br> " . nl2br($experienciaRecebida) . "</li>";
            echo "</ul>";
            echo "<div class='w3-panel w3-pale-green w3-leftbar w3-border-green w3-padding-16'>";
            echo "<p>Olá, <strong>" . $nomeRecebido . "</strong>! Ficamos muito felizes em receber o seu currículo.</p>";
            echo "<p>A nossa equipe avaliará o seu perfil para a vaga de <strong>" . $profissaoRecebida . "</strong>.</p>";
            echo "<p>O seu histórico contendo <em>\"" . $experienciaRecebida . "\"</em> será um grande diferencial no nosso processo seletivo. Em breve a gerência das Lojas Brincos e Companhia entrará em contato.</p>";
            echo "</div>";
            ?>
            
            <div class="w3-center w3-margin-top">
                <a href="cadastro.html" class="w3-btn w3-dark-grey w3-round">← Voltar ao Cadastro</a>
            </div>
            
        </div>
    </div>
</div>

</body>
</html>