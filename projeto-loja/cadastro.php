<?php include 'includes/header.php'; ?>

<section class="form-area">

    <h2>Novo Produto</h2>

    <form action="salvar.php" method="POST" onsubmit="return validarFormulario()">

        <input type="text" name="nome" id="nome" placeholder="Nome do produto">

        <input type="text" name="categoria" id="categoria" placeholder="Categoria">

        <input type="number" step="0.01" name="preco" id="preco" placeholder="Preço">

        <input type="number" name="quantidade" id="quantidade" placeholder="Quantidade">

        <textarea name="descricao" id="descricao" placeholder="Descrição"></textarea>

        <button type="submit">Salvar Produto</button>

    </form>

</section>

<?php include 'includes/footer.php'; ?>