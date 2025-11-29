<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Trabalho</title>

    <?php
    $introducao = "HABILIDADES DO SITE";
    echo "$introducao";
    ?>
</head>

<body>

<div class="site-box">

    <!-- CABEÇALHO -->
    <div class="cabecalho">
        <h1></h1>
    </div>

    <!-- TÍTULO -->
    <div class="titulo">
        <h1>Site em PHP</h1>
    </div>

    <!-- LOGO -->
    <div>
        <img src="img/logo.png" alt="logo etec">
    </div>

    <!-- DATA -->
    <div class="data-hora">
        <?php
        date_default_timezone_set('America/Sao_Paulo');
        echo date('d/m/Y H:i:s');
        ?>
    </div>

    <!-- RODAPÉ -->
    <div class="rodape">
        <p>Mikael Henryque & Mirella Luna | 4 bimestre | Lógica da Programação | 2025 - etec</p>
    </div>

    <!-- FUNDO -->
    <div class="imagem"></div>

</div>

<ul>
 <li><a href="abu6.php" target="_blank">hello word</a></li>
 <li><a href="abu2.php" target="_blank">Meu Nome</a></li>
 <li><a href="abu3.php" target="_blank">Idade</a></li>
 <li><a href="abu4.php" target="_blank">Soma de Numero</a></li>
 <li><a href="abu5.php" target="_blank">loop</a></li>
 <li><a href="abu7.php" target="_blank">idade + nome</a></li>
</ul>

<style>

    /* CAIXA PRINCIPAL */
    .site-box {
        width: 800px;
        height: 800px;
        margin: 0 auto;
        border: 1px solid;
        overflow: hidden;
        position: relative; /* ISSO É O MAIS IMPORTANTE */
    }

    /* FUNDO (AGORA NÃO BUGA MAIS) */
    .imagem {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url("img/etec.jpeg");
        background-size: contain; /* NÃO ESTICA */
        background-position: center;
        background-repeat: no-repeat;
        z-index: -1; /* fica atrás de tudo */
    }

    .cabecalho {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px;
        font-family: Arial;
        font-size: 20px;
    }

    .titulo {
        text-align: center;
        font-family: Arial;
        font-size: 24px;
    }

    .rodape {
        height: 60px;
        background: #222;
        color: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        font-family: Arial;
        font-size: 16px;
        margin-top: 20px;
    }

    .ul {
      align-items: center;
      justify-content: center;
    }

</style>

</body>
</html>