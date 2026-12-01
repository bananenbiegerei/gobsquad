<?php
// WP_Query arguments
$args = array(
  'page_id' => '67',
);
// The Query
$query = new WP_Query( $args );
// The Loop
if ( $query->have_posts() ) {
  while ( $query->have_posts() ) {
    $query->the_post();
    $image = get_field( 'title_image' );
    $size  = 'six-columns';
    ?>
    <div class="mb-4">
      <?php
      gob_the_heading_title_image(
        $image,
        get_the_title(),
        array(
          'level'    => 'h2',
          'size'     => $size,
          'id'       => 'home-contact-heading',
          'link_url' => get_permalink(),
        )
      );
      ?>
    </div>
    <?php the_post_thumbnail(); ?>
    <?php the_content(); ?>
  <?php }
}
// Restore original Post Data
wp_reset_postdata();
?>
