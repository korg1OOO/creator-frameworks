            <?php
                require_once('../dao/cidadeDao.php');
                $obj=null;
                if(isset($_GET['id']))
                    $obj=(new cidadeDao())->buscaPorId($_GET['id']);
                    $acao=$obj?3:1;
                    ?>
<html>
    <head>
        <title>Cadastro de cidade</title>
        <link rel="stylesheet" href="../css/estilos.css">
    </head>
    <body>
        <form action="../control/cidadeControl.php?a=<?php echo $acao ?>" method="post">
        <h1>Cadastro de cidade</h1>
            <label for='id'>id</label>
<input type='text' value='<?php echo isset($obj['id']) ? $obj['id'] : ''; ?>'name='id'><br>
<label for='nome'>nome</label>
<input type='text' value='<?php echo isset($obj['nome']) ? $obj['nome'] : ''; ?>'name='nome'><br>
<label for='habitantes'>habitantes</label>
<input type='text' value='<?php echo isset($obj['habitantes']) ? $obj['habitantes'] : ''; ?>'name='habitantes'><br>
<label for='idestado'>idestado</label>
<input type='text' value='<?php echo isset($obj['idestado']) ? $obj['idestado'] : ''; ?>'name='idestado'><br>

             <button type="submit">Enviar</button>
        </form>
    </body>
</html>