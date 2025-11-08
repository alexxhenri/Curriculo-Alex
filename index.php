<?php
// index.php
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Gerador de Currículos - Formulário</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>

<div class="container my-5">
  <h1 class="mb-4">Gerador de Currículos</h1>
  <form action="generate.php" method="post" id="cvForm">
    <div class="row">
      <div class="col-md-6 mb-3">
        <label for="nome" class="form-label">Nome completo</label>
        <input type="text" class="form-control" id="nome" name="nome" required>
      </div>
      <div class="col-md-3 mb-3">
        <label for="data_nasc" class="form-label">Data de nascimento</label>
        <input type="date" class="form-control" id="data_nasc" name="data_nasc" required>
      </div>
      <div class="col-md-3 mb-3">
        <label for="idade" class="form-label">Idade</label>
        <input type="text" class="form-control" id="idade" name="idade" readonly>
      </div>
    </div>

    <div class="mb-3">
      <label for="email" class="form-label">E-mail</label>
      <input type="email" class="form-control" id="email" name="email">
    </div>

    <div class="mb-3">
      <label for="telefone" class="form-label">Telefone</label>
      <input type="text" class="form-control" id="telefone" name="telefone">
    </div>

    <div class="mb-3">
      <label for="endereco" class="form-label">Endereço</label>
      <input type="text" class="form-control" id="endereco" name="endereco">
    </div>

    <hr>
    <h5>Formação Acadêmica</h5>
    <div id="formacoesWrapper">
      <div class="formacaoItem mb-3">
        <input type="text" class="form-control mb-2" name="formacao[]" placeholder="Curso - Instituição (ex: ADS - UNIPAR)">
      </div>
    </div>
    <button type="button" id="addFormacao" class="btn btn-sm btn-outline-primary mb-3">+ Adicionar formação</button>

    <hr>
    <h5>Experiências Profissionais</h5>
    <div id="expWrapper">
      <div class="expItem border rounded p-3 mb-3">
        <input type="text" class="form-control mb-2" name="experiencia[]" placeholder="Cargo - Empresa (ex: Desenvolvedor - ACME)">
        <textarea class="form-control" name="exp_desc[]" rows="2" placeholder="Descrição (atividades, período)"></textarea>
      </div>
    </div>
    <button type="button" id="addExp" class="btn btn-sm btn-outline-primary mb-3">+ Adicionar experiência</button>

    <hr>
    <h5>Referências</h5>
    <div id="refWrapper">
      <div class="refItem mb-3">
        <input type="text" class="form-control" name="referencia[]" placeholder="Nome - Contato">
      </div>
    </div>
    <button type="button" id="addRef" class="btn btn-sm btn-outline-primary mb-3">+ Adicionar referência</button>

    <hr>
    <div class="d-flex gap-2">
      <button type="submit" class="btn btn-success">Gerar Currículo</button>
      <button type="reset" class="btn btn-secondary">Limpar</button>
    </div>
  </form>
</div>

<?php include 'includes/footer.php'; ?>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="js/script.js"></script>
</body>
</html>