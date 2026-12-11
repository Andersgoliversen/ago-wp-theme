<?php defined( 'ABSPATH' ) || exit; ?>
<?php get_header(); ?>
<main id="content" tabindex="-1" class="max-w-3xl mx-auto px-4 py-12 space-y-12">
    <h1 class="text-3xl font-semibold mb-4">
        <?php the_archive_title(); ?>
    </h1>
    <?php
    // Show the term description (set under Posts > Tags/Categories) as an intro.
    if ( 1 === max( 1, (int) get_query_var( 'paged' ) ) ) {
        the_archive_description( '<div class="archive-description">', '</div>' );
    }

    if ( have_posts() ) :
        while ( have_posts() ) :
            the_post();
            ?>
            <article class="space-y-4">
                <?php
                the_title( '<h2 class="text-2xl font-semibold mb-4"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' );

                // Image-led posts: the featured image is the content that makes an archive useful.
                if ( has_post_thumbnail() ) {
                    echo '<a href="' . esc_url( get_permalink() ) . '">';
                    the_post_thumbnail( 'large', array( 'class' => 'w-full max-h-[48rem] object-cover object-center', 'sizes' => '(max-width: 640px) calc(100vw - 2rem), 600px' ) );
                    echo '</a>';
                }

                the_excerpt();
                ?>
            </article>
            <?php
        endwhile;
        ag_custom_posts_pagination();
    else :
        echo '<p>' . esc_html__( 'No posts found.', 'andersgoliversen' ) . '</p>';
    endif;
    ?>
</main>
<?php get_footer(); ?>
