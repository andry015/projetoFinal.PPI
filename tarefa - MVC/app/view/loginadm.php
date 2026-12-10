<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <link rel="stylesheet" href="app/style/estilo.css">
</head>
<body>

    <h2>Bem Vindo ADM digita sua senha para acessa seu painel do Administrador!</h2>

    <!--pra mostrar o erro ao  altenticar -->
    <?php if(isset($erro)): ?>
        <p style="color: red;">
            <?php echo htmlspecialchars($erro); ?>
        </p>
    <?php endif; ?>
    <!--form pra enviar os dados pela URL -->

    <!-- fazer um forteach-->
    <form action="index.php?action=verificarSenha" method="POST">

    <p>
        <label>Senha</label>
        <input type="password" name="senhaadm">
    </p>

    <br>
    <button type="submit">continuar</button>
    </form>
    <form action="index.php?action=logout" method="POST">
        <button type="submit">Sair</button>
    </form>
</body>
</html>