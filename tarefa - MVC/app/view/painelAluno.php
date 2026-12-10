<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Aluno</title>
</head>

<body>

    <h1>Bem-vindo ao Mural Acadêmico</h1>

    <h2>
        <?php echo htmlspecialchars($_SESSION['nome']); ?>
    </h2>

    <h2>Controle de matérias:</h2>

    <?php

    $categorias = [
        'atividade' => 'Atividades',
        'trabalho' => 'Trabalhos',
        'prova' => 'Provas',
        'projeto' => 'Projetos'
    ];

    foreach ($categorias as $tipo => $nomeCategoria):

    ?>

        <h3><?php echo $nomeCategoria; ?></h3>

        <?php

        $encontrou = false;

        foreach ($publicacoes as $publicacao):

            if ($publicacao['tipo'] === $tipo):

                $encontrou = true;

        ?>

                <p>
                    <?php echo htmlspecialchars($publicacao['descricao']); ?>
                </p>

                <small>
                    <?php
                    $data = new DateTime($publicacao['data_criacao']);
                    echo htmlspecialchars($data->format('d/m/Y H:i'));
                    ?>
                </small>

                <hr>

        <?php

            endif;

        endforeach;

        if (!$encontrou):

        ?>

            <p>Não há itens ainda!</p>

        <?php endif; ?>

    <?php endforeach; ?>

    <form action="index.php?action=logout" method="POST">
        <button type="submit">Sair</button>
    </form>

</body>

</html>