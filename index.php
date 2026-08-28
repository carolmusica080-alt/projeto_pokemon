<?php
$limite =  1;
$url_lista = "https://pokeapi.co/api/v2/pokemon/?limit=$limite";
$resposta_lista = file_get_contents($url_lista);
$listagem = json_decode($resposta_lista, true);

$detalhes = array();

foreach($listagem['results'] as $poke){
    $atual = $poke['name'];
    $url_detalhes = "https://pokeapi.co/api/v2/pokemon/$atual/";
    $resposta_detalhes = file_get_contents($url_detalhes);
    $detalhes[] = json_decode($resposta_detalhes, true);
}

//echo "<pre>"
//var_dump($listagem);
//echo "<pre>"


?>



<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</head>

<body>
    <header></header>
    <main>
    <?php foreach($detalhes as $poke): ?>
    <div class="card" style="width: 18rem;">
  <img src="<?php echo $poke['sprites']['front_default']?>" class="card-img-top" alt="...">
  <div class="card-body">
    <h5 class="card-title">Card title</h5>
    <p class="card-text">Some quick example text to build on the card title and make up the bulk of the card’s content.</p>
    <a href="#" class="btn btn-primary">Go somewhere</a>
  </div>
</div>
<?php endforeach; ?> 
</main>
<footer></footer>
</body>
</html>