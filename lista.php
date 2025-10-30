<?php
$arquivo = 'alunos.txt';
$alunos = array();

if(file_exists($arquivo)){
    $conteudo = file_get_contents($arquivo);
    if(!empty($conteudo)){
        $alunos = unserialize($conteudo);
        
        
        usort($alunos, function($a, $b){
            return $a['ra'] - $b['ra'];
        });
    }
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Alunos</title>
    <link rel="stylesheet" href="cadastro_princpal.css">
</head>

<body>
    <div class="container">
        <nav class="menu">
            <h2>Menu</h2>
            <ul>
                <li><a href="cadastro.php">Cadastrar Aluno</a></li>
                <li><a href="lista.php">Ver Alunos Cadastrados</a></li>
            </ul>
        </nav>
        
        <div class="principal">
            <div class="title-cadastro">
                <h1 class="h1">Alunos Cadastrados</h1>
            </div>
            
            <?php if(empty($alunos)): ?>
                <p style="font-size: 18px; margin-top: 20px;">Nenhum aluno cadastrado ainda.</p>
            <?php else: ?>
                <table class="tabela">
                    <thead>
                        <tr>
                            <th>RA</th>
                            <th>Nome</th>
                            <th>Idade</th>
                            <th>Gênero</th>
                            <th>Email</th>
                            <th>Telefone</th>
                            <th>Endereço</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($alunos as $aluno): ?>
                        <tr>
                            <td><?php echo $aluno['ra']; ?></td>
                            <td><?php echo $aluno['nome']; ?></td>
                            <td><?php echo $aluno['idade']; ?></td>
                            <td><?php echo $aluno['genero']; ?></td>
                            <td><?php echo $aluno['email']; ?></td>
                            <td><?php echo $aluno['telefone']; ?></td>
                            <td><?php echo $aluno['endereco']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            <?php endif; ?>
        </div>
    </div>
</body>

</html>