<?php
$page_id = '56';
$image   = get_field( 'title_image', $page_id );
$size    = 'full';
?>
<div class="col-span-12 mb-8">
  <?php
  gob_the_heading_title_image(
    $image,
    get_the_title( $page_id ),
    array(
      'level' => 'h1',
      'size'  => $size,
    )
  );
  ?>
</div>
