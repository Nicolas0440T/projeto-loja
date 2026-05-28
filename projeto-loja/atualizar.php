<?php

include 'includes/conexao.php';

$id = $_POST['id'];
$nome = $_POST['nome'];
$categoria = $_POST['categoria'];
$preco = $_POST['preco'];
$quantidade = $_POST['quantidade'];
$descricao = $_POST['descricao'];

$sql = "UPDATE produtos SET
nome='$nome',
categoria='$categoria',
preco='$preco',
quantidade='$quantidade',
descricao='$descricao'
WHERE id=$id";

if($conexao->query($sql) === TRUE){

    echo "
    <script>
        alert('Produto atualizado!');
        window.location='listar.php';
    </script>
    ";

}else{
    echo "Erro: " . $conexao->error;
}

?>