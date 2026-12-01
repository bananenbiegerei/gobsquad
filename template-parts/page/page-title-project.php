<?php
$image = get_field( 'title_image' );
$size  = 'full';
?>
<div class="mb-8">
  <?php
  gob_the_heading_title_image(
    $image,
    get_the_title(),
    array(
      'level' => 'h1',
      'size'  => $size,
    )
  );
  ?>
</div>
