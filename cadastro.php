<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro Alunos</title>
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
                <h1 class="h1">Cadastro de Alunos da Unicamp</h1>
            </div>
            <div class="sub-text">
                <p>Preencha as informações para se cadastrar</p>
            </div>

            <?php
            if(isset($_GET['sucesso'])){
                echo '<p style="color: green; font-weight: bold;">Aluno cadastrado com sucesso!</p>';
            }
            ?>

            <div class="formulario">
                <form action="processa_cadastro.php" method="post" class="all-forms">
                    <fieldset class="fieldset1">
                        <h2 class="title-f1">Informações gerais</h2>
                        <ul>
                            <li>
                                <label for="nome">Nome Completo:</label>
                                <input type="text" name="nome" id="nome" required="required"
                                    placeholder="Ex: Joyce G. Queiroz">
                            </li>
                            <li>
                                <label for="ra">RA:</label>
                                <input type="text" name="ra" id="ra" required="required" placeholder="Ex: 283993">
                            </li>
                            <li>
                                <label for="idade">Idade:</label>
                                <input type="number" name="idade" id="idade" required="required" placeholder="Sua idade"
                                    min="1" max="100">
                            </li>
                            <li>
                                <label for="genero_masc">Masculino</label>
                                <input type="radio" name="genero" id="genero_masc" value="Masculino">
                            </li>
                            <li>
                                <label for="genero_fem">Feminino</label>
                                <input type="radio" name="genero" id="genero_fem" value="Feminino">
                            </li>
                            <li>
                                <label for="email">Email:</label>
                                <input type="email" name="email" id="email" placeholder="E-mail da DAC" required="required">
                            </li>
                            <li>
                                <label for="telefone">Telefone:</label>
                                <input type="tel" name="telefone" id="telefone" placeholder="xxx-xxx-xxxx">
                            </li>
                        </ul>
                    </fieldset>
                    <fieldset class="fieldset2">
                        <h2 class="title-f2">Endereço</h2>
                        <ul>
                            <li>
                                <label for="rua">Rua:</label>
                                <input type="text" name="rua" id="rua" placeholder="Ex: Rua das Flores, 241">
                            </li>
                            <li>
                                <label for="bairro">Bairro:</label>
                                <input type="text" name="bairro" id="bairro" placeholder="Ex: Centro">
                            </li>
                            <li>
                                <label for="cidade">Cidade:</label>
                                <input type="text" name="cidade" id="cidade" placeholder="Ex: Campinas">
                            </li>
                            <li>
                                <label for="cep">CEP:</label>
                                <input type="text" name="cep" id="cep" placeholder="xxxxx-xxx">
                            </li>
                        </ul>
                    </fieldset>
                    <div style="text-align: center; margin-top: 20px;">
                        <button type="submit" style="background-color: #008B8B; color: white; padding: 10px 30px; border: none; border-radius: 5px; font-size: 16px; cursor: pointer;">Cadastrar</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>

</html>