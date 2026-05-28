<?php
include 'includes/conexao.php';
include 'includes/header.php';

$id = $_GET['id'];

$sql = "SELECT * FROM produtos WHERE id = $id";
$resultado = $conexao->query($sql);

$produto = $resultado->fetch_assoc();
?>

<section class="form-area">

    <h2>Editar Produto</h2>

    <form action="atualizar.php" method="POST">

        <input type="hidden" name="id" value="<?php echo $produto['id']; ?>">

        <input type="text" name="nome" value="<?php echo $produto['nome']; ?>">

        <input type="text" name="categoria" value="<?php echo $produto['categoria']; ?>">

        <input type="number" step="0.01" name="preco" value="<?php echo $produto['preco']; ?>">

        <input type="number" name="quantidade" value="<?php echo $produto['quantidade']; ?>">

        <textarea name="descricao"><?php echo $produto['descricao']; ?></textarea>

        <button type="submit">Atualizar</button>

    </form>

</section>

<?php include 'includes/footer.php'; ?>