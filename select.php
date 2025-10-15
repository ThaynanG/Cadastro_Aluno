<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Alunos Cadastrados</title>
    <link rel="stylesheet" href="estilos.css">
</head>
<body>
    <h2>Lista de Alunos Cadastrados</h2>
    <table border="1">
        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>RA</th>
            <th>Email</th>
            <th>Curso</th>
        </tr>
        <?php
        include("conexao.php");
        $sql = "SELECT * FROM alunos";
        $resultado = $conn->query($sql);

        if ($resultado->num_rows > 0) {
            while ($row = $resultado->fetch_assoc()) {
                echo "<tr><td>".$row["id"]."</td><td>".$row["nome"]."</td><td>".$row["ra"]."</td><td>".$row["email"]."</td><td>".$row["curso"]."</td></tr>";
            }
        } else {
            echo "<tr><td colspan='5'>Nenhum aluno cadastrado.</td></tr>";
        }

        $conn->close();
        ?>
    </table>
</body>
</html>
