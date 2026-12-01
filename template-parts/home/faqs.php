<?php
$faqs_page_id          = 106;
$faqs_title            = get_the_title( $faqs_page_id );
$faqs_title_image      = get_field( 'title_image', $faqs_page_id );
$faqs_title_image_size = 'full';
$faqs_meta_image       = get_field( 'meta_image', $faqs_page_id );
$faqs_meta_image_url   = ( is_array( $faqs_meta_image ) && ! empty( $faqs_meta_image['url'] ) ) ? $faqs_meta_image['url'] : '';
?>
<section class="projects purple-color"<?php if ( $faqs_meta_image_url ) : ?> style="background-image: url('<?php echo esc_url( $faqs_meta_image_url ); ?>')"<?php endif; ?> aria-labelledby="home-faqs-heading">
  <div class="container">
    <div class="text-center mb-8 md:mb-16">
      <?php
      gob_the_heading_title_image(
        $faqs_title_image,
        $faqs_title,
        array(
          'level'    => 'h2',
          'size'     => $faqs_title_image_size,
          'id'       => 'home-faqs-heading',
          'link_url' => get_permalink( $faqs_page_id ),
        )
      );
      ?>
    </div>
    <?php
    $posts = get_field( 'faq_selection' );
    if ( $posts ) :
      ?>
      <ul class="accordion m-0 p-0 list-none bg-translucent-white">
        <?php foreach ( $posts as $post ) : // variable must be called $post (IMPORTANT) ?>
          <?php setup_postdata( $post ); ?>
          <?php get_template_part( 'template-parts/partials/faq-card' ); ?>
        <?php endforeach; ?>
      </ul>
      <?php
      wp_reset_postdata(); // IMPORTANT - reset the $post object so the rest of the page works correctly
    endif;
    ?>
    <div class="text-center mt-4">
      <a class="button" href="<?php echo esc_url( get_permalink( $faqs_page_id ) ); ?>"><?php esc_html_e( 'More FAQs', 'gobsquad' ); ?></a>
    </div>
  </div>
</section>
