<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Painel do Administrador</title>

    <link rel="stylesheet" href="app/style/estilo.css">
</head>

<body>

    <h1>Bem Vindo Administrador!</h1>

    <h2>Acrescente uma lista:</h2>

    <form action="index.php?action=criar" method="POST">

        <div class="formulario-publicacao">

            <input type="text" name="descricao" placeholder="Digite uma tarefa..." required>

            <input type="datetime-local" name="data_evento" aria-label="Data e hora" required>

            <select name="tipo">

                <?php foreach ($categorias ?? [] as $valor => $rotulo): ?>

                    <option value="<?php echo $valor; ?>">
                        <?php echo $rotulo; ?>
                    </option>

                <?php endforeach; ?>

            </select>

            <button type="submit">pronto!</button>

        </div>

    </form>

    <?php foreach ($categorias ?? [] as $valor => $rotulo): ?>

        <h3><?php echo $rotulo; ?></h3>

        <div id="<?php echo $valor; ?>">

            <?php if (!empty($porCategoria[$valor])): ?>

                <ul>

                    <?php foreach ($porCategoria[$valor] as $tarefa): ?>

                    <?php if (!empty($tarefa['data_evento'])): ?>
                    <small><?php echo date('d/m/Y H:i', strtotime($tarefa['data_evento'])); ?></small>
                    <?php endif; ?>

                        <li>

                            <?php echo htmlspecialchars($tarefa['descricao']); ?>

                            <form class="inline" action="index.php?action=excluir" method="POST" onsubmit="return confirm('Excluir esta tarefa?');">

                                <input type="hidden" name="id" value="<?php echo (int) $tarefa['id']; ?>">

                                <button type="submit">Excluir</button>

                            </form>

                            <button type="button" onclick='abrirModal(<?php echo (int) $tarefa["id"]; ?>, <?php echo json_encode($tarefa["descricao"], JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_HEX_TAG); ?>, "<?php echo !empty($tarefa["data_evento"]) ? date("Y-m-d\TH:i", strtotime($tarefa["data_evento"])) : ""; ?>")'>
                                Editar
                            </button>

                        </li>

                    <?php endforeach; ?>

                </ul>

            <?php else: ?>

                <p>Não há itens ainda!</p>

            <?php endif; ?>

        </div>

        <br>

    <?php endforeach; ?>


    <!-- Modal de edição -->

    <div id="modalEditar" class="modal">

        <div class="modal-conteudo">

            <h2>Editar tarefa</h2>

            <form action="index.php?action=editar" method="POST">

                <input type="hidden" name="id" id="editarId">

                <input type="text" name="descricao" id="editarDescricao" required>

                <input type="datetime-local" name="data_evento" id="editarData" aria-label="Data e hora" required>

                <button type="submit">Salvar</button>

                <button type="button" onclick="fecharModal()">
                    Cancelar
                </button>

            </form>

        </div>

    </div>


    <script>

        function abrirModal(id, descricao, data) {

            document.getElementById("editarId").value = id;

            document.getElementById("editarDescricao").value = descricao;

            document.getElementById("editarData").value = data;

            document.getElementById("modalEditar").style.display = "block";
        }

        function fecharModal() {

            document.getElementById("modalEditar").style.display = "none";
        }

    </script>


    <form action="index.php?action=logout" method="POST">

        <button type="submit">Voltar</button>

    </form>

</body>

</html>
