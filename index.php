<?php include 'cabecalho.php'; ?>

<body>
    <div class="container">
        <h1>Haras Prime - Sistema Interno</h1>
        <?php
          if (isset($_GET['errorMsg']) && !empty($_GET['errorMsg'])) {
            echo "<div class=error-box>"
              . "<strong>Erro(s)!</strong>" . $_GET['errorMsg']
              . "</div>";
          }
        ?>
        <div class="search-box">
            <h2>Buscar Cavalo no Plantel</h2>
            
            <form action="processa_busca.php" method="GET">
                <div class="form-group">
                    <label for="busca">Nome ou Raça do Animal:</label>
                    <input type="text" id="busca" name="txt_busca" placeholder="Ex: Quarto de Milha...">
                </div>
                <button type="submit">Pesquisar (GET)</button>
            </form>
        </div>
        <h2>Simulador de Financiamento Equino</h2>
        <form action="processa_financiamento.php" method="POST">
            <div class="form-group">
                <label for="nome">Nome do Proponente:</label>
                <input type="text" id="nome" name="txt_nome" required>
            </div>
            <div class="form-group">
                <label for="idade">Idade do Proponente:</label>
                <input type="number" id="idade" name="num_idade" required>
            </div>
            <div class="form-group">
                <label for="valor">Valor do Cavalo (R$):</label>
                <input type="number" step="0.01" id="valor" name="num_valor" required>
            </div>
            <div class="form-group">
                <label for="parcelas">Quantidade de Parcelas:</label>
                <select id="parcelas" name="sel_parcelas">
                    <option value="1">À vista (Sem Juros)</option>
                    <option value="12">12 parcelas (Adicional de 5%)</option>
                    <option value="24">24 parcelas (Adicional de 12%)</option>
                </select>
            </div>
            <button type="submit">Processar Simulação (POST)</button>
        </form>
    </div>
</body>

<?php include 'rodape.php'; ?>
