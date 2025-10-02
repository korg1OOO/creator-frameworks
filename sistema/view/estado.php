            <?php
                require_once('../dao/estadoDao.php');
                $obj=null;
                if(isset($_GET['id']))
                    $obj=(new estadoDao())->buscaPorId($_GET['id']);
                    $acao=$obj?3:1;
                    ?>
<html>
    <head>
        <title>Cadastro de estado</title>
        <link rel="stylesheet" href="../css/estilos.css">
    </head>
    <body>
        <form action="../control/estadoControl.php?a=<?php echo $acao ?>" method="post">
        <h1>Cadastro de estado</h1>
            <label for='id'>id</label>
<input type='text' value='<?php echo isset($obj['id']) ? $obj['id'] : ''; ?>'name='id'><br>
<label for='nome'>nome</label>
<input type='text' value='<?php echo isset($obj['nome']) ? $obj['nome'] : ''; ?>'name='nome'><br>
<label for='sigla'>sigla</label>
<input type='text' value='<?php echo isset($obj['sigla']) ? $obj['sigla'] : ''; ?>'name='sigla'><br>

             <button type="submit">Enviar</button>
        </form>
    </body>
</html>