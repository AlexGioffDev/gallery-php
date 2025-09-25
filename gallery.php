<?php
include './inc/functions.inc.php';
include './inc/images.inc.php';

?>
<?php include './views/header.php'; ?>

<div class="container">
<?php foreach($imageTitles AS $nameFile => $nameImage) { ?>
    <a href="image.php?<?php echo http_build_query(['image' => e($nameFile)]) ?>"  class="card">
          <p><?= $nameImage ?></p>
    <img src="./images/<?php echo rawurldecode($nameFile); ?>" alt="img-<?php echo e($nameFile); ?>" />
    </a>
<?php } ?>
</div>


<?php include './views/footer.php'; ?>
