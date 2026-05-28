function validarFormulario(){

    let nome = document.getElementById('nome').value;
    let categoria = document.getElementById('categoria').value;
    let preco = document.getElementById('preco').value;
    let quantidade = document.getElementById('quantidade').value;
    let descricao = document.getElementById('descricao').value;

    if(nome === '' || categoria === '' || preco === '' || quantidade === '' || descricao === ''){
        alert('Preencha todos os campos!');
        return false;
    }

    if(preco <= 0){
        alert('Preço inválido!');
        return false;
    }

    alert('Formulário validado com sucesso!');

    return true;
}
//O linguagem dificil do djabo
function confirmarExclusao(){
    return confirm('Deseja realmente excluir este produto?');
}

function filtrarTabela(){

    let input = document.getElementById('pesquisa');
    let filtro = input.value.toUpperCase();
    let tabela = document.getElementById('tabelaProdutos');
    let tr = tabela.getElementsByTagName('tr');

    for(let i = 1; i < tr.length; i++){

        let td = tr[i].getElementsByTagName('td')[1];

        if(td){
            let texto = td.textContent || td.innerText;

            if(texto.toUpperCase().indexOf(filtro) > -1){
                tr[i].style.display = '';
            }else{
                tr[i].style.display = 'none';
            }
        }
    }
}