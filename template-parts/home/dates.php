<?php
$dates_page_id         = 56;
$dates_title           = get_the_title( $dates_page_id );
$dates_title_image     = get_field( 'title_image', $dates_page_id );
$dates_title_image_size = 'full';
$dates_meta_image      = get_field( 'meta_image', $dates_page_id );
?>
<section class="dates green relative pb-28 md:pb-40" aria-labelledby="home-dates-heading">
  <div class="container">
    <div class="text-center mb-8 md:mb-16">
      <?php
      gob_the_heading_title_image(
        $dates_title_image,
        $dates_title,
        array(
          'level'    => 'h2',
          'size'     => $dates_title_image_size,
          'id'       => 'home-dates-heading',
          'link_url' => get_permalink( $dates_page_id ),
        )
      );
      ?>
    </div>

    <div class="swiper swiper-dates green-color" role="region" aria-label="<?php esc_attr_e( 'Upcoming dates', 'gobsquad' ); ?>">
      <?php get_template_part( 'template-parts/partials/swiper-navigation' ); ?>
      <div class="swiper-wrapper">
        <?php
        $today = current_time( 'Ymd' );
        $args  = array(
          'post_type'      => 'post',
          'posts_per_page' => 20,
          'meta_query'     => array(
            array(
              'key'     => 'end',
              'compare' => '>=',
              'value'   => $today,
            ),
          ),
          'meta_key' => 'start',
          'orderby'  => 'meta_value_num',
          'order'    => 'ASC',
        );
        $query = new WP_Query( $args );
        if ( $query->have_posts() ) {
          while ( $query->have_posts() ) {
            $query->the_post();
            ?>
            <div class="swiper-slide">
              <?php get_template_part( 'template-parts/partials/date-card' ); ?>
            </div>
            <?php
          }
        }
        wp_reset_postdata();
        ?>
      </div>
    </div>

    <div class="text-center">
      <a class="button" href="<?php echo esc_url( get_permalink( $dates_page_id ) ); ?>"><?php esc_html_e( 'View all dates', 'gobsquad' ); ?></a>
    </div>
  </div>
  <?php if ( ! empty( $dates_meta_image['url'] ) ) : ?>
    <?php // Decorative background illustration — outside container so it can bleed. ?>
    <img class="absolute z-[-1] -bottom-[80px] left-0 w-[500px]" src="<?php echo esc_url( $dates_meta_image['url'] ); ?>" alt="" aria-hidden="true" />
  <?php endif; ?>
</section>
