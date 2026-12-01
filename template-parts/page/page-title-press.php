<?php
$press_page_id = '64';
$image         = get_field( 'title_image', $press_page_id );
$size          = 'full';
?>
<div class="col-span-12">
  <?php
  gob_the_heading_title_image(
    $image,
    get_the_archive_title(),
    array(
      'level' => 'h1',
      'size'  => $size,
    )
  );
  ?>
  <div class="page-content">
    <?php
    while ( have_posts() ) :
      the_post();
      the_content();
    endwhile;
    ?>
  </div>
</div>
