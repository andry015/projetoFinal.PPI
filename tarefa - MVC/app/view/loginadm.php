<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
</head>
<body>
    <h2>Bem Vindo ao Mural!</h2>
    <p>escolha a sua turma:</p>
    <!--pra mostrar o erro ao  altenticar -->
    <?php if(isset($erro)): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($erro); ?>
        </p>
    <?php endif; ?>
    <!--form pra enviar os dados pela URL -->

    <?php $turmas = $turmas ?? []; ?>

    <!-- fazer um forteach-->
    <form action="index.php?action=autenticar" method="POST">
    <label>
        <?php foreach ($turmas as $turma): ?>
            <label>
                <input type="radio"name="turma"value="<?php echo htmlspecialchars($turma['turma']); ?>">
                    <?php echo htmlspecialchars($turma['turma']); ?>
            </label>
        <br>
        <?php endforeach; ?>
        <!--<input type="radio" name="turma" value="info4v" id="">
        Info4V
    </label>
    <label>
        <input type="radio" name="turma" value="info3v" id="">
        Info3V
    </label>
    <label>
        <input type="radio" name="turma" value="info2m" id="">
        Info2M
    </label>
    <label>
        <input type="radio" name="turma" value="info1v" id="">
        Info1V
    </label>
    -->
    <p>
        <label>Senha</label>
        <input type="password" name="senha">
    </p>

    <br>
    <button type="submit">continuar</button>
    </form>
</body>
</html>