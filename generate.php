<?php
function esc($v) {
  return htmlspecialchars($v ?? '', ENT_QUOTES, 'UTF-8');
}
$nome = esc($_POST['nome'] ?? '');
$data_nasc = esc($_POST['data_nasc'] ?? '');
$idade = esc($_POST['idade'] ?? '');
$email = esc($_POST['email'] ?? '');
$telefone = esc($_POST['telefone'] ?? '');
$endereco = esc($_POST['endereco'] ?? '');
$formacoes = isset($_POST['formacao']) ? array_map('esc', $_POST['formacao']) : [];
$experiencias = isset($_POST['experiencia']) ? array_map('esc', $_POST['experiencia']) : [];
$exp_desc = isset($_POST['exp_desc']) ? array_map('esc', $_POST['exp_desc']) : [];
$referencias = isset($_POST['referencia']) ? array_map('esc', $_POST['referencia']) : [];
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Currículo de <?php echo $nome; ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body>
<?php include 'includes/header.php'; ?>
<div class="container my-5">
  <div class="d-flex justify-content-between align-items-start">
    <div>
      <h2><?php echo $nome; ?></h2>
      <p class="mb-0"><?php echo $email ? "Email: $email" : ''; ?></p>
      <p><?php echo $telefone ? "Telefone: $telefone" : ''; ?></p>
      <p><?php echo $endereco ? "Endereço: $endereco" : ''; ?></p>
    </div>
    <div class="text-end">
      <p>Data de nascimento: <?php echo $data_nasc; ?></p>
      <p>Idade: <?php echo $idade; ?></p>
      <button class="btn btn-primary" onclick="window.print();">Imprimir / Baixar</button>
      <a href="index.php" class="btn btn-outline-secondary">Voltar</a>
    </div>
  </div>
  <hr>
  <h4>Formação Acadêmica</h4>
  <ul>
    <?php foreach ($formacoes as $f): if(trim($f)==='') continue; ?><li><?php echo $f; ?></li><?php endforeach; ?>
  </ul>
  <h4>Experiências Profissionais</h4>
  <?php for($i=0;$i<count($experiencias);$i++): $ex = trim($experiencias[$i]); $desc = $exp_desc[$i] ?? ''; if($ex==='') continue; ?>
  <div class="mb-3"><strong><?php echo $ex; ?></strong><p><?php echo $desc; ?></p></div>
  <?php endfor; ?>
  <h4>Referências</h4>
  <ul>
    <?php foreach($referencias as $r): if(trim($r)==='') continue; ?><li><?php echo $r; ?></li><?php endforeach; ?>
  </ul>
</div>
<?php include 'includes/footer.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>