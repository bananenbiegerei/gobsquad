<?php
/**
 * Shop archive title lettering.
 *
 * The accessible page title is the sr-only <h1> in archive-product.php;
 * this image is decorative only so it is not announced twice.
 */
if ( get_field( 'title_image_option', 'option' ) ) :
  $image = get_field( 'title_image_option', 'option' );
  $size  = 'full';
  if ( $image ) :
    ?>
    <div class="relative [&_img]:h-[160px] [&_img]:w-auto [&_img]:max-w-none">
      <?php
      echo wp_get_attachment_image(
        (int) $image,
        $size,
        false,
        array(
          'alt'         => '',
          'aria-hidden' => 'true',
        )
      );
      ?>
    </div>
    <?php
  endif;
endif;
