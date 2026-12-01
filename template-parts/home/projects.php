<?php
$projects_page_id         = 201;
$projects_title           = get_the_title( $projects_page_id );
$projects_title_image     = get_field( 'title_image', $projects_page_id );
$projects_title_image_size = 'full';
?>
<section class="projects purple-color pb-28 md:pb-40 relative" aria-labelledby="home-projects-heading">
  <div class="container">
    <div class="text-center mb-8 md:mb-16">
      <h2 id="home-projects-heading" class="sr-only"><?php echo esc_html( $projects_title ); ?></h2>
      <a href="<?php echo esc_url( get_permalink( $projects_page_id ) ); ?>" tabindex="-1" aria-hidden="true">
        <?php
        /* Decorative lettering: the sr-only <h2> above carries the section title. */
        echo wp_get_attachment_image(
          (int) $projects_title_image,
          $projects_title_image_size,
          false,
          array(
            'alt'         => '',
            'aria-hidden' => 'true',
          )
        );
        ?>
      </a>
    </div>

    <div class="swiper swiper-current-projects" role="region" aria-label="<?php esc_attr_e( 'Current projects', 'gobsquad' ); ?>">
      <?php get_template_part( 'template-parts/partials/swiper-navigation' ); ?>
      <div class="swiper-wrapper mt-4">
        <?php
        $args  = array(
          'post_type'      => array( 'projects' ),
          'meta_key'       => 'is_current',
          'meta_value'     => true,
          'posts_per_page' => '-1',
        );
        $query = new WP_Query( $args );
        if ( $query->have_posts() ) {
          while ( $query->have_posts() ) {
            $query->the_post();
            ?>
            <div class="swiper-slide">
              <?php get_template_part( 'template-parts/partials/project-card' ); ?>
            </div>
            <?php
          }
        }
        wp_reset_postdata();
        ?>
      </div>
    </div>

    <div class="text-center">
      <a class="button" href="<?php echo esc_url( get_permalink( $projects_page_id ) ); ?>"><?php esc_html_e( 'More projects', 'gobsquad' ); ?></a>
    </div>
  </div>
  <?php
  $image = get_field( 'meta_image', $projects_page_id );
  if ( ! empty( $image['url'] ) ) :
    ?>
    <?php // Decorative background illustration — outside container so it can bleed. ?>
    <img class="absolute -bottom-16 md:-bottom-20 right-0 z-[-1]" src="<?php echo esc_url( $image['url'] ); ?>" alt="" aria-hidden="true" />
  <?php endif; ?>
</section>
