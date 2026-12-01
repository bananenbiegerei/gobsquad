<?php
/*
 * Page title (<h1>) with optional ACF "title_image".
 *
 * Also used on archives (e.g. archive-projects.php) where there is no
 * singular post: fall back to the archive title so the <h1> is never empty.
 */
$page_id = is_singular() ? get_the_ID() : 0;
$title   = is_singular() ? get_the_title( $page_id ) : get_the_archive_title();
$image   = $page_id ? get_field( 'title_image', $page_id ) : null;
$size    = 'full';
?>
<div class="col-span-12 mb-8">
  <?php
  gob_the_heading_title_image(
    $image,
    $title,
    array(
      'level' => 'h1',
      'size'  => $size,
    )
  );
  ?>
</div>
