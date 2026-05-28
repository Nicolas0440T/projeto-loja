<?php

include 'includes/conexao.php';

$nome = $_POST['nome'];
$categoria = $_POST['categoria'];
$preco = $_POST['preco'];
$quantidade = $_POST['quantidade'];
$descricao = $_POST['descricao'];

$sql = "INSERT INTO produtos(nome, categoria, preco, quantidade, descricao)
VALUES ('$nome', '$categoria', '$preco', '$quantidade', '$descricao')";

if($conexao->query($sql) === TRUE){
    echo "
    <script>
        alert('Produto cadastrado com sucesso!');
        window.location='listar.php';
    </script>
    ";
}else{
    echo "Erro: " . $conexao->error;
}

?>