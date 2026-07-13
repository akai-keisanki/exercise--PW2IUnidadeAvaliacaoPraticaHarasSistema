<?php
  $errorMsg = '';

  if (!isset($_POST['txt_nome']) || empty($_POST['txt_nome'])) {
    $errorMsg = $errorMsg . '<br>' . 'Nenhum nome fornecido.';
  }

  if (!isset($_POST['num_idade']) || empty($_POST['num_idade']) || !is_numeric($_POST['num_idade'])) {
    $errorMsg = $errorMsg . '<br>' . 'Nenhuma idade válida fornecida. Insira um número válido.';
  }

  if (!isset($_POST['num_valor']) || empty($_POST['num_valor']) || !is_numeric($_POST['num_valor'])) {
    $errorMsg = $errorMsg . '<br>' . 'Nenhum valor válido fornecido. Insira um número válido.';
  }

  if (!isset($_POST['sel_parcelas']) || empty($_POST['sel_parcelas']) || !in_array($_POST['sel_parcelas'], ['1', '12', '24'])) {
    $errorMsg = $errorMsg . '<br>' . 'Nenhuma quantidade de parcelas válida fornecida. Insira \'1\', \'12\' ou \'24\'.';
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
  $nome = $_POST['txt_nome'];
  $idade = $_POST['num_idade'];
  $valor = $_POST['num_valor'];
  $n_parcelas = $_POST['sel_parcelas'];

  $juros = 0;
  $parcela = 0;
  $parcelas = [];
  $valorTotal = 0;
  $valorBase = $valor;
  $cupom = 'Nenhum';

  switch ($n_parcelas) {
  case '12':
    $valorBase += .05 * $valorBase;
    break;
  case '24':
    $juros = 0.12;
  }

  for ($i = 1; $i <= $n_parcelas; ++$i) {
    $parcela = $valorBase / $n_parcelas;
    $parcela *= (1 + $juros) * $i;

    $parcelas[] = $parcela;
    $valorTotal += $parcela;
  }

  if ($idade >= 18 && $valor > 3e4) {
    $cupom = 'Cupom VIP de R$1.000,00';
  }
?>

<body>
    <div class='container'>
      <h2>Financiamento</h2>
      <p><?php echo '<strong>Nome:</strong> ' . $nome; ?></p>
      <p><?php echo '<strong>Idade:</strong> ' . ($idade . ' anos'); ?></p>
      <p><?php echo '<strong>Valor:</strong> ' . ('R$' . $valor); ?></p>
      <p><?php echo '<strong>Valor base:</strong> ' . ('R$' . $valorBase); ?></p>
      <p><?php echo '<strong>Juros:</strong> ' . $juros; ?></p>
      <div class=part>
        <h3>Parcelas:</h3>
        <?php
          for ($i = 1; $i <= $n_parcelas; ++$i) {
            echo '<p>' . ('<strong>' . ($i . 'ª') . ':</strong> ') . ('R$' . $parcelas[$i - 1]) . '</p>';
          }
        ?>
      </div>
      <p><?php echo '<strong>Valor total:</strong> ' . ('R$' . $valorTotal); ?></p>
      <p><?php echo '<strong>Cupom</strong> ' . $cupom; ?></p>
    </div>
</body>

<?php include 'rodape.php'; ?>
