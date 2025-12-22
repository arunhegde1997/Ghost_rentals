<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

get_header(); ?>

<div <?php generate_do_attr( 'content' ); ?>>
    <main <?php generate_do_attr( 'main' ); ?>>

        <?php
        while ( have_posts() ) :
            the_post();

            // Loads content-single.php
            get_template_part( 'content', 'single' );

        endwhile;
        ?>

    </main>
</div>

<?php
generate_construct_sidebars();
get_footer();
