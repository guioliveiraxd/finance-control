<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Nova Transação</title>
</head>
<body>

<h1>Adicionar Transação</h1>

<form action="save.php" method="POST">

    <label>Tipo:</label><br>
    <select name="type" required>
        <option value="">Selecione</option>
        <option value="entrada">Entrada</option>
        <option value="saida">Saída</option>
    </select>
    <br><br>

    <label>Descrição:</label><br>
    <input type="text" name="description" required>
    <br><br>

    <label>Valor:</label><br>
    <input type="number" name="amount" step="0.01" required>
    <br><br>

    <label>Categoria:</label><br>
    <input type="text" name="category" required>
    <br><br>

    <button type="submit">Salvar</button>

</form>

</body>
</html>
