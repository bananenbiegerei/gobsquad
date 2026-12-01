<?php get_header(); ?>
<h1 class="sr-only"><?php echo esc_html( get_bloginfo( 'name' ) ); ?> – <?php echo esc_html( get_bloginfo( 'description' ) ); ?></h1>

<section class="container">
	<div class="grid grid-cols-12 gap-x-6 sm:gap-x-8">
		<div class="col-span-12 sm:col-span-6 purple-color bg-translucent-white">
			<?php get_template_part( 'template-parts/home/featured-project' ); ?>
		</div>
		<div class="col-span-12 sm:col-span-6 fuchsia-color bg-translucent-white">
			<?php get_template_part( 'template-parts/home/about-us' ); ?>
		</div>
	</div>
</section>

<section class="container py-8 md:py-16 md:pt-32 text-center">
	<?php get_template_part( 'template-parts/home/blockquote' ); ?>
</section>

<section class="py-8 md:py-16 md:pt-32">
	<?php get_template_part( 'template-parts/home/dates' ); ?>
</section>

<div class="pt-8 md:pt-16 relative purple-color">
	<?php get_template_part( 'template-parts/home/projects' ); ?>
</div>

<?php // get_template_part( 'template-parts/home/news' ); ?>

<div class="py-8 md:py-16 relative red-color">
	<?php get_template_part( 'template-parts/home/faqs' ); ?>
</div>

<?php get_footer(); ?>
