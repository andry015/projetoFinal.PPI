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
    <form action="index.php?action=autenticar" method="POST">
    <label>
        <input type="radio" name="turma" id="">
        Info4V
    </label>
    <label>
        <input type="radio" name="turma" id="">
        Info3V
    </label>
    <label>
        <input type="radio" name="turma" id="">
        Info2M
    </label>
    <label>
        <input type="radio" name="turma" id="">
        Info1V
    </label>
    <br>
    <button type="submit">continuar</button>
    </form>
    
</body>
</html>