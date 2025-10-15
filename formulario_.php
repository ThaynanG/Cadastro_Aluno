<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Aluno</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h2>Cadastro de Aluno</h2>
    <form action="formulario.php" method="post">
        <label for="nome">Nome:</label>
        <input type="text" name="nome" required><br>

        <label for="ra">RA:</label>
        <input type="text" name="ra" required><br>

        <label for="email">Email:</label>
        <input type="email" name="email" required><br>

        <label for="curso">Nome do Curso:</label>
        <input type="text" name="curso" required><br>

        <button type="submit">Cadastrar</button>
    </form>
</body>
</html>
