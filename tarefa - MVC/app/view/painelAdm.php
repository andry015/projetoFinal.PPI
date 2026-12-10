<!--DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Bem Vindo Administrador!</h1>
    <h2>Acrescente uma turma:</h2>
    <input id="nome" type="text" placeholder="digite o nome da turma...">
    <button id="criar" type="button">criar</button>
    <br>


    <h2>Acrescente uma lista:</h2>
    <input id="texto" type="text" placeholder="digite a tarefa...">
    <select id="categoria">
        <option value="atividade">Atividade</option>
        <option value="trabalho">Trabalho</option>
        <option value="prova">Prova</option>
        <option value="projeto">Projeto</option>
    </select> 
    <button id="acrescentar">pronto!</button>

    <h3>Atividades</h3>
    <div id="atividade"></div>
    <br>

    <h3>Trabalhos</h3>
    <div id="trabalho"></div>
    <br>

    <h3>Provas</h3>
    <div id="prova"></div>
    <br>

    <h3>Projetos</h3>
    <div id="projeto"></div>
    <br>

    <script>
        const input = document.getElementById('texto');
        const categoria = document.getElementById('categoria');

        function adicionar() {
            const valor = input.value.trim();
            if (!valor) return;

            const lista = document.getElementById('categoria.value');
            const caixa = document.createElement('div');
            caixa.className = 'caixinha';
            caixa.textContent = valor;

            const remover = document.createElement('button');
            remover.textContent = '×';
            remover.onclick = () => caixa.remove();
            caixa.appendChild(remover);

            lista.appendChild(caixa);
            input.value = '';
            input.focus();
        }

        document.getElementById('acrescentar').onclick = adicionar;
        input.addEventListener('keydown', e => { if (e.key === 'Enter') adicionar(); });
    </script>

    <form action="index.php?action=logout" method="POST">
    <button type="submit">Voltar</button>
</body>
</html-->

<?php
    // Esta view só é carregada por admController::painelAdm(),
    // que já confere id_adm e tipo === 'adm' na sessão.
    require_once __DIR__ . '/../config/database.php';

    $db   = new Database();
    $conn = $db->conectar();

    $id_turma = (int) $_SESSION['id_turma'];

    $categorias = [
        'atividade' => 'Atividades',
        'trabalho'  => 'Trabalhos',
        'prova'     => 'Provas',
        'projeto'   => 'Projetos',
    ];

    // ---------- AÇÕES (criar / editar / excluir) ----------
    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao'])) {

        $acao      = $_POST['acao'];
        $descricao = trim($_POST['descricao'] ?? '');
        $id        = (int) ($_POST['id'] ?? 0);

        if ($acao === 'criar' && $descricao !== '') {
            $tipo = $_POST['tipo'] ?? 'atividade';
            if (!isset($categorias[$tipo])) {
                $tipo = 'atividade';
            }

            $stmt = $conn->prepare("INSERT INTO mural (tipo, descricao, id_turma) VALUES (?, ?, ?)");
            $stmt->bind_param("ssi", $tipo, $descricao, $id_turma);
            $stmt->execute();

        } elseif ($acao === 'editar' && $descricao !== '' && $id > 0) {
            $stmt = $conn->prepare("UPDATE mural SET descricao = ? WHERE id = ? AND id_turma = ?");
            $stmt->bind_param("sii", $descricao, $id, $id_turma);
            $stmt->execute();

        } elseif ($acao === 'excluir' && $id > 0) {
            $stmt = $conn->prepare("DELETE FROM mural WHERE id = ? AND id_turma = ?");
            $stmt->bind_param("ii", $id, $id_turma);
            $stmt->execute();
        }

        // evita reenviar o formulário ao atualizar a página
        header("Location: index.php?action=painelAdm");
        exit;
    }

    // ---------- LISTAR (agrupado por tipo) ----------
    $porCategoria = array_fill_keys(array_keys($categorias), []);

    $stmt = $conn->prepare("SELECT id, tipo, descricao FROM mural WHERE id_turma = ? ORDER BY data_criacao DESC");
    $stmt->bind_param("i", $id_turma);
    $stmt->execute();
    $resultado = $stmt->get_result();

    while ($row = $resultado->fetch_assoc()) {
        if (isset($porCategoria[$row['tipo']])) {
            $porCategoria[$row['tipo']][] = $row;
        }
    }
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel do Administrador</title>
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-conteudo {
            background-color: white;
            width: 300px;
            margin: 150px auto;
            padding: 20px;
            border-radius: 10px;
        }

        .inline { display: inline; }
    </style>
</head>
<body>
    <h1>Bem Vindo Administrador!</h1>

    <h2>Acrescente uma turma:</h2>
    <!-- ainda sem back-end -->
    <input id="nome" type="text" placeholder="digite o nome da turma...">
    <button id="criar" type="button">criar</button>
    <br>

    <h2>Acrescente uma lista:</h2>
    <form action="index.php?action=painelAdm" method="POST">
        <input type="hidden" name="acao" value="criar">
        <input type="text" name="descricao" placeholder="digite a tarefa..." required>
        <select name="tipo">
            <?php foreach ($categorias as $valor => $rotulo): ?>
                <option value="<?php echo $valor; ?>"><?php echo $rotulo; ?></option>
            <?php endforeach; ?>
        </select>
        <button type="submit">pronto!</button>
    </form>

    <?php foreach ($categorias as $valor => $rotulo): ?>
        <h3><?php echo $rotulo; ?></h3>
        <div id="<?php echo $valor; ?>">
            <?php if (!empty($porCategoria[$valor])): ?>
                <ul>
                    <?php foreach ($porCategoria[$valor] as $tarefa): ?>
                        <li>
                            <?php echo htmlspecialchars($tarefa['descricao']); ?>

                            <form class="inline" action="index.php?action=painelAdm" method="POST"
                                  onsubmit="return confirm('Excluir esta tarefa?');">
                                <input type="hidden" name="acao" value="excluir">
                                <input type="hidden" name="id" value="<?php echo (int) $tarefa['id']; ?>">
                                <button type="submit">Excluir</button>
                            </form>

                            <button type="button"
                                onclick="abrirModal(<?php echo (int) $tarefa['id']; ?>, <?php echo htmlspecialchars(json_encode($tarefa['descricao']), ENT_QUOTES); ?>)">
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

            <form action="index.php?action=painelAdm" method="POST">
                <input type="hidden" name="acao" value="editar">
                <input type="hidden" name="id" id="editarId">
                <input type="text" name="descricao" id="editarDescricao" required>

                <button type="submit">Salvar</button>
                <button type="button" onclick="fecharModal()">Cancelar</button>
            </form>
        </div>
    </div>

    <script>
        function abrirModal(id, descricao) {
            document.getElementById("editarId").value = id;
            document.getElementById("editarDescricao").value = descricao;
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