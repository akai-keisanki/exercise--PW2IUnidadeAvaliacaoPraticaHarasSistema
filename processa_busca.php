<?php
  $errorMsg = '';

  if (!isset($_GET['txt_busca']) || $_GET['txt_busca'] == '') {
    $errorMsg = $errorMsg . '<br>' . 'Nenhum nome ou raça para pesquisar.';
  }

  if (!empty($errorMsg)) {
    header('Location: '
      . 'http://localhost/I_Unidade_Avaliacao_Pratica_Haras_Sistema/index.php'
      . '?' . http_build_query([ 'errorMsg' => $errorMsg ]));
    exit;
  }
?>

<?php include 'cabecalho.php'; ?>

<?php
  $busca = $_GET['txt_busca']
?>

<body>
    <div class='container'>
      <h2>Busca</h2>
      <p><?php echo '<strong>Nome/Raça:</strong> ' . $busca; ?></p>
    </div>
</body>

<?php include 'rodape.php'; ?>
