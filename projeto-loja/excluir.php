<?php

include 'includes/conexao.php';

$id = $_GET['id'];

$sql = "DELETE FROM produtos WHERE id = $id";

if($conexao->query($sql) === TRUE){

    echo "
    <script>
        alert('Produto excluído!');
        window.location='listar.php';
    </script>
    ";

}else{
    echo "Erro ao excluir";
}

?>