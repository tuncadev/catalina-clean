<?php
/**
 * Front page template.
 */

declare( strict_types=1 );

get_header();
?>

<main id="main" class="site-main">
	<?php
	while ( have_posts() ) {
		the_post();
		the_content();
	}
	?>
</main>

<?php
get_footer();
