<?php
include 'includes/conexao.php';
include 'includes/header.php';

$resultado = $conexao->query("SELECT * FROM produtos");
?>

<section class="lista-area">

    <h2>Produtos Cadastrados</h2>

    <input type="text" id="pesquisa" placeholder="Pesquisar produto..." onkeyup="filtrarTabela()">

    <table id="tabelaProdutos">

        <tr>
            <th>ID</th>
            <th>Nome</th>
            <th>Categoria</th>
            <th>Preço</th>
            <th>Quantidade</th>
            <th>Ações</th>
        </tr>

        <?php while($produto = $resultado->fetch_assoc()) { ?>

        <tr>
            <td><?php echo $produto['id']; ?></td>
            <td><?php echo $produto['nome']; ?></td>
            <td><?php echo $produto['categoria']; ?></td>
            <td>R$ <?php echo number_format($produto['preco'],2,',','.'); ?></td>
            <td><?php echo $produto['quantidade']; ?></td>

            <td>
                <a class="editar" href="editar.php?id=<?php echo $produto['id']; ?>">Editar</a>

                <a class="excluir" href="excluir.php?id=<?php echo $produto['id']; ?>" onclick="return confirmarExclusao()">Excluir</a>
            </td>
        </tr>

        <?php } ?>

    </table>

</section>

<?php include 'includes/footer.php'; ?>