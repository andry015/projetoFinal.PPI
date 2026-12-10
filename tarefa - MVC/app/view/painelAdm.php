<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header('Location: login.php');
    exit;
}
?>

<!DOCTYPE html>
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

    <button type="button" onclick="window.location.href='login.php'">Sair</button>
</body>
</html>