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

    <!-- fazer um forteach-->
    <form action="index.php?action=autenticar" method="POST">
    <label>
        <?php

        
        ?>
        <input type="radio" name="turma" value="info4v" id="">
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

    <p>
        <label>Senha</label>
        <input type="password" name="senha">
    </p>

    <br>
    <button type="submit">continuar</button>
    </form>
    
    <br>
    <form action="" method="post">
        <label>
        <input type="radio" name="adm" value="sim" id="">
        sim
    </label>

    <label>
        <input type="radio" name="adm" value="nao" id="">
        não
    </label>
    <button type="submit">proseguir</button>
    </form>

</body>
</html>