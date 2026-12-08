<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
</head>
<body>
    <h1>Bem Vindo!</h1>
    <h2>Controle de matérias:</h2>
    <br>

    <input id="texto" type="text" placeholder="digite sua tarefa...">
    <button id="acrescentar">pronto</button>
    <div id="lista"></div>

    <!--
    <script>
        const input = document.getElementById('texto');
        const lista = document.getElementById('lista');

        function adicionar() {
            const valor = input.value.trim();
            if (!valor) return;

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
    -->

</body>
</html>