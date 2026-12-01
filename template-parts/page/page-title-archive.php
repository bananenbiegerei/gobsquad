<?php
$archive_page_id = get_the_ID();
$image           = get_field( 'title_image', $archive_page_id );
$size            = 'full';
?>
<div class="col-span-12 mb-8">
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
  <div class="page-content mt-12">
    <?php
    while ( have_posts() ) :
      the_post();
      the_content();
    endwhile;
    ?>
  </div>
</div>
