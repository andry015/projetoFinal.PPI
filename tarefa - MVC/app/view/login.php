<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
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
        <?php foreach($turmas as $turma): ?>
        <label>
            <input type="radio"name="turma"value="<?php echo htmlspecialchars($turma['turma']); ?>">
                <?php echo htmlspecialchars($turma['turma']); ?>
        </label>
        <?php endforeach; ?>

    <p>
        <label>Senha</label>
        <input type="password" name="senha">
    </p>
            <h2> Você é administrador?</h2>
        <label>
            <input type="radio" name="adm" value= true id="">
            sim
        </label>

        <label>
            <input type="radio" name="adm" value= false id="">
            não
        </label>

    <br>
    <button type="submit">proseguir</button>
    </form>
    
    <br>
    <form action="index.php?action=autenticar" method="post">
    </form>

</body>
</html>