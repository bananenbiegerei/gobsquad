<?php
$news_page_id          = 59;
$news_title            = get_the_title( $news_page_id );
$news_title_image      = get_field( 'title_image', $news_page_id );
$news_title_image_size = 'full';
?>
<div class="col-span-12">
  <div class="text-center mb-8 md:mb-16">
    <?php
    gob_the_heading_title_image(
      $news_title_image,
      $news_title,
      array(
        'level'    => 'h2',
        'size'     => $news_title_image_size,
        'id'       => 'home-news-heading',
        'link_url' => get_permalink( $news_page_id ),
      )
    );
    ?>
  </div>
</div>
<?php get_template_part( 'template-parts/partials/news-feeds' ); ?>
