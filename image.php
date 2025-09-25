<?php
include './inc/functions.inc.php';
include './inc/images.inc.php';

$file_name = e($_GET['image']);

$imgTitle = $imageTitles[$file_name];
$imgDesc = $imageDescriptions[$file_name];

?>
<?php include './views/header.php'; ?>
<h1><?= $imgTitle ?></h1>
<img class="image" src="./images/<?php echo rawurldecode($file_name); ?>" alt="photo">
<p><?= $imgDesc ?></p>

<a href="gallery.php">Back to gallery</a>
<?php include './views/footer.php'; ?>
