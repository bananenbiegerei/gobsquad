<?php
/**
 * Homepage review blockquote.
 *
 * @package GobSquad
 */

$quote       = get_field( 'blockquote_quote' );
$source_name = get_field( 'blockquote_source_name' );
$source_url  = get_field( 'blockquote_source_url' );
$project     = get_field( 'blockquote_project' );
$image       = get_field( 'blockquote_image' );

if ( ! $quote && ! $source_name && ! $project && ! $image ) {
	return;
}
?>
<figure class="text-center">
	<?php if ( $quote ) : ?>
		<blockquote
			class="m-0 p-0 mb-4"
			<?php echo $source_url ? ' cite="' . esc_url( $source_url ) . '"' : ''; ?>
		>
			<p class="text-lg sm:text-xl leading-heading font-bold mb-0">
				<?php echo esc_html( $quote ); ?>
			</p>
		</blockquote>
	<?php endif; ?>

	<?php if ( $source_name || $project ) : ?>
		<figcaption class="text-base mb-2">
			<?php if ( $source_name ) : ?>
				<cite class="not-italic">
					<?php if ( $source_url ) : ?>
						<a href="<?php echo esc_url( $source_url ); ?>"><?php echo esc_html( $source_name ); ?></a>
					<?php else : ?>
						<?php echo esc_html( $source_name ); ?>
					<?php endif; ?>
				</cite>
			<?php endif; ?>

			<?php if ( $project instanceof WP_Post ) : ?>
				<p class="mt-2 mb-0">
					<a href="<?php echo esc_url( get_permalink( $project ) ); ?>">
						<?php echo esc_html( get_the_title( $project ) ); ?>
					</a>
				</p>
			<?php endif; ?>
		</figcaption>
	<?php endif; ?>

	<?php if ( is_array( $image ) && ! empty( $image['ID'] ) ) : ?>
		<?php
		echo wp_get_attachment_image(
			(int) $image['ID'],
			'medium',
			false,
			array(
				'class'    => 'mx-auto mb-3 h-auto w-[153px]',
				'decoding' => 'async',
			)
		);
		?>
	<?php endif; ?>
</figure>
