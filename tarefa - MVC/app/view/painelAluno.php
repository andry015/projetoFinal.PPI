<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Aluno</title>
    <link rel="stylesheet" href="app/style/estilo.css">
</head>

<body>

    <h1>Aqui é o Mural Acadêmico da sua turma! ˙ᵕ˙</h1>

    <h2>
        <?php echo htmlspecialchars($_SESSION['nome']); ?>
    </h2>

    <h2>Controle de matérias:</h2>

        <?php
    $categorias = [
        'atividade' => 'Atividades',
        'trabalho'  => 'Trabalhos',
        'prova'     => 'Provas',
        'projeto'   => 'Projetos'
    ];
    ?>

    <div class="quadro">
        <?php foreach ($categorias as $tipo => $nomeCategoria): ?>

            <section class="coluna <?php echo $tipo; ?>">
                <h3 class="coluna-titulo"><?php echo $nomeCategoria; ?></h3>

                <?php
                $encontrou = false;
                foreach ($publicacoes ?? [] as $publicacao):
                    if ($publicacao['tipo'] === $tipo):
                        $encontrou = true;
                ?>
                    <article class="card">
                        <p><?php echo htmlspecialchars($publicacao['descricao']); ?></p>
                        <small>
                            <?php if (!empty($publicacao['data_evento'])): ?>
                            <small><?php echo date('d/m/Y H:i', strtotime($publicacao['data_evento'])); ?></small>
                            <?php endif; ?>
                        </small>
                    </article>
                <?php
                    endif;
                endforeach;

                if (!$encontrou):
                ?>
                    <p class="vazio">Não há itens ainda!</p>
                <?php endif; ?>
            </section>

        <?php endforeach; ?>
    </div>

    <form action="index.php?action=logout" method="POST">
        <button type="submit">Voltar</button>
    </form>

</body>

</html>