<?php


$nome = $_POST['nome'];
$ra = $_POST['ra'];
$idade = $_POST['idade'];
$genero = $_POST['genero'];
$email = $_POST['email'];
$telefone = $_POST['telefone'];
$rua = $_POST['rua'];
$bairro = $_POST['bairro'];
$cidade = $_POST['cidade'];
$cep = $_POST['cep'];


$endereco = $rua . ", " . $bairro . ", " . $cidade . " - CEP: " . $cep;


$aluno = array(
    'nome' => $nome,
    'ra' => $ra,
    'idade' => $idade,
    'genero' => $genero,
    'email' => $email,
    'telefone' => $telefone,
    'endereco' => $endereco
);


$arquivo = 'alunos.txt';


$alunos = array();
if(file_exists($arquivo)){
    $conteudo = file_get_contents($arquivo);
    if(!empty($conteudo)){
        $alunos = unserialize($conteudo);
    }
}


$alunos[] = $aluno;

file_put_contents($arquivo, serialize($alunos));


header('Location: cadastro.php?sucesso=1');
exit;

?>