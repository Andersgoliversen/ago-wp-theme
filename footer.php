<?php defined( 'ABSPATH' ) || exit; ?>
<footer class="max-w-7xl mx-auto py-8 px-4 text-sm text-center">
    <nav class="mb-4 flex flex-wrap justify-center gap-4" aria-label="<?php esc_attr_e( 'Footer', 'andersgoliversen' ); ?>">
        <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
           class="no-underline text-inherit decoration-transparent transition-transform duration-150 hover:scale-105 active:scale-95"><!-- Click feedback -->
            <?php bloginfo( 'name' ); ?>
        </a>
        <?php if ( has_nav_menu( 'primary' ) ) : ?>
            <?php
            wp_nav_menu(
                array(
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'flex flex-wrap gap-4 justify-center',
                    'depth'          => 1,
                    'fallback_cb'    => false,
                )
            );
            ?>
        <?php else : ?>
            <?php ag_render_fallback_nav_links( false ); ?>
        <?php endif; ?>
        <a href="https://github.com/Andersgoliversen" target="_blank" rel="noopener"
           class="no-underline text-inherit decoration-transparent transition-transform duration-150 hover:scale-105 active:scale-95 ag-interactive"
           aria-label="<?php esc_attr_e( 'GitHub profile', 'andersgoliversen' ); ?>"><!-- Darken and shrink on click -->
            <svg width="20" height="20" viewBox="0 0 16 16" class="w-5 h-5 fill-current ag-icon" aria-hidden="true">
                <path d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82A7.64 7.64 0 0 1 8 4.69c.68 0 1.36.09 2 .27 1.53-1.03 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.19 0 .21.15.46.55.38A8.014 8.014 0 0 0 16 8c0-4.42-3.58-8-8-8z"/>
            </svg>
        </a>
        <a href="https://www.youtube.com/@andersgoliversen" target="_blank" rel="noopener"
           class="no-underline text-inherit decoration-transparent transition-transform duration-150 hover:scale-105 active:scale-95 ag-interactive"
           aria-label="<?php esc_attr_e( 'YouTube channel', 'andersgoliversen' ); ?>"><!-- Darken and shrink on click -->
            <svg width="20" height="20" viewBox="0 0 48 48" class="w-5 h-5 fill-current ag-icon" aria-hidden="true">
                <circle cx="24" cy="24" r="24" fill="currentColor" class="youtube-bg" />
                <polygon points="20,32 20,16 32,24" fill="#fff"/>
            </svg>
        </a>
    </nav>
    <?php
    // Category links on every page keep each archive one click from anywhere, so
    // older posts stay within a few clicks of the homepage for visitors and crawlers.
    $ag_footer_categories = get_categories(
        array(
            'parent'     => 0,
            'hide_empty' => true,
            'exclude'    => array( (int) get_option( 'default_category' ) ),
            'orderby'    => 'name',
        )
    );
    $ag_footer_categories = array_filter(
        $ag_footer_categories,
        function ( $category ) {
            return ! ag_is_thin_term( $category );
        }
    );
    if ( $ag_footer_categories ) :
        ?>
        <nav class="mb-4 flex flex-wrap justify-center gap-4" aria-label="<?php esc_attr_e( 'Browse by category', 'andersgoliversen' ); ?>">
            <?php foreach ( $ag_footer_categories as $ag_category ) : ?>
                <a href="<?php echo esc_url( get_category_link( $ag_category ) ); ?>"
                   class="no-underline text-inherit decoration-transparent transition-transform duration-150 hover:scale-105 active:scale-95"><?php echo esc_html( $ag_category->name ); ?></a>
            <?php endforeach; ?>
        </nav>
    <?php endif; ?>
    &copy; <?php echo esc_html( date_i18n( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>
</footer>

<?php wp_footer(); ?>
</body>
</html>
