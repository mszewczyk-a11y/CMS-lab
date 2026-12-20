<?php
/**
 * Title: Koło Działa – serwis i kontakt
 * Slug: kolo-dziala/hero-cta
 * Categories: featured, banner
 * Description: Sekcja otwierająca stronę serwisu z przyciskiem kontaktowym i zdjęciem warsztatu.
 */

defined( 'ABSPATH' ) || exit;

$contact = get_page_by_path( 'kontakt' );
$contact_url = $contact ? get_permalink( $contact ) : home_url( '/kontakt/' );
$images = get_posts(
	array(
		'post_type'   => 'attachment',
		'post_status' => 'inherit',
		'name'        => 'regulacja-przerzutki-w-serwisie-kolo-dziala',
		'numberposts' => 1,
	)
);
$image = $images[0] ?? null;
$image_url = $image ? wp_get_attachment_image_url( $image->ID, 'full' ) : false;
$alt = __( 'Mechanik reguluje tylną przerzutkę pomarańczowego roweru', 'kolo-dziala' );
?>
<!-- wp:group {"align":"wide","className":"kd-hero","layout":{"type":"default"}} -->
<div class="wp-block-group alignwide kd-hero">
	<!-- wp:columns {"className":"kd-split"} -->
	<div class="wp-block-columns kd-split">
		<!-- wp:column -->
		<div class="wp-block-column">
			<!-- wp:heading {"level":1} -->
			<h1 class="wp-block-heading"><?php esc_html_e( 'Serwis rowerowy blisko domu', 'kolo-dziala' ); ?></h1>
			<!-- /wp:heading -->

			<!-- wp:paragraph -->
			<p><?php esc_html_e( 'Skrzypią hamulce? Spada łańcuch? Zanim zaczniemy naprawę, ustalimy z Tobą koszt i termin odbioru.', 'kolo-dziala' ); ?></p>
			<!-- /wp:paragraph -->

			<!-- wp:buttons -->
			<div class="wp-block-buttons">
				<!-- wp:button -->
				<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="<?php echo esc_url( $contact_url ); ?>"><?php esc_html_e( 'Zapytaj o termin', 'kolo-dziala' ); ?></a></div>
				<!-- /wp:button -->
			</div>
			<!-- /wp:buttons -->
		</div>
		<!-- /wp:column -->

		<?php if ( $image_url ) : ?>
			<?php
			$cover = array(
				'url'                => $image_url,
				'id'                 => $image->ID,
				'alt'                => $alt,
				'dimRatio'           => 0,
				'isUserOverlayColor' => true,
				'layout'             => array( 'type' => 'constrained' ),
			);
			?>
			<!-- wp:column -->
			<div class="wp-block-column">
				<!-- wp:cover <?php echo serialize_block_attributes( $cover ); ?> -->
				<div class="wp-block-cover"><img class="wp-block-cover__image-background wp-image-<?php echo absint( $image->ID ); ?>" alt="<?php echo esc_attr( $alt ); ?>" src="<?php echo esc_url( $image_url ); ?>" data-object-fit="cover"/><span aria-hidden="true" class="wp-block-cover__background has-background-dim-0 has-background-dim"></span><div class="wp-block-cover__inner-container">
					<!-- wp:paragraph -->
					<p></p>
					<!-- /wp:paragraph -->
				</div></div>
				<!-- /wp:cover -->
			</div>
			<!-- /wp:column -->
		<?php endif; ?>
	</div>
	<!-- /wp:columns -->
</div>
<!-- /wp:group -->
