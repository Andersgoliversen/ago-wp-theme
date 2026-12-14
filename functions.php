<?php
/**
 * Theme setup and utilities.
 *
 * @package andersgoliversen
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register navigation and theme supports.
 */
function ag_theme_setup() {
    load_theme_textdomain( 'andersgoliversen', get_template_directory() . '/languages' );

    // Register a primary navigation menu.
    register_nav_menus( array( 'primary' => __( 'Primary', 'andersgoliversen' ) ) );
    // Let WordPress manage the document title.
    add_theme_support( 'title-tag' );
    // Enable support for Post Thumbnails on posts and pages.
    add_theme_support( 'post-thumbnails' );
    // Enable support for responsive embedded content (e.g., YouTube videos).
    add_theme_support( 'responsive-embeds' );
    // Enable support for a custom logo.
    add_theme_support( 'custom-logo' );
}
add_action( 'after_setup_theme', 'ag_theme_setup' );

/**
 * Return the default navigation links used when no menu is assigned.
 *
 * @return array[]
 */
function ag_default_nav_links() {
    return array(
        array(
            'slug'  => '/blog/',
            'label' => __( 'Blog', 'andersgoliversen' ),
            'check' => is_home() || is_category(),
        ),
        array(
            'slug'  => '/gallery/',
            'label' => __( 'Gallery', 'andersgoliversen' ),
            'check' => is_page( 'gallery' ),
        ),
        array(
            'slug'  => '/projects/',
            'label' => __( 'Projects', 'andersgoliversen' ),
            'check' => is_page( 'projects' ),
        ),
        array(
            'slug'  => '/about/',
            'label' => __( 'About', 'andersgoliversen' ),
            'check' => is_page( 'about' ),
        ),
    );
}

/**
 * Render fallback links matching the current site navigation.
 *
 * @param bool $mark_current Whether to mark current fallback links.
 */
function ag_render_fallback_nav_links( $mark_current = true ) {
    foreach ( ag_default_nav_links() as $link ) {
        $classes = 'no-underline text-inherit decoration-transparent transition-transform duration-150 hover:scale-105 active:scale-95';

        if ( $mark_current && $link['check'] ) {
            $classes .= ' font-semibold';
        }

        printf(
            '<a href="%1$s" class="%2$s">%3$s</a>',
            esc_url( home_url( $link['slug'] ) ),
            esc_attr( $classes ),
            esc_html( $link['label'] )
        );
    }
}

/**
 * Add the theme's link classes to assigned WordPress menus.
 *
 * @param array    $atts Menu item link attributes.
 * @param WP_Post  $item Menu item.
 * @param stdClass $args Menu args.
 * @return array
 */
function ag_nav_menu_link_attributes( $atts, $item, $args ) {
    if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
        return $atts;
    }

    $classes = 'no-underline text-inherit decoration-transparent transition-transform duration-150 hover:scale-105 active:scale-95';
    if ( in_array( 'current-menu-item', (array) $item->classes, true ) || in_array( 'current_page_item', (array) $item->classes, true ) ) {
        $classes .= ' font-semibold';
    }

    $atts['class'] = empty( $atts['class'] ) ? $classes : $atts['class'] . ' ' . $classes;

    return $atts;
}
add_filter( 'nav_menu_link_attributes', 'ag_nav_menu_link_attributes', 10, 3 );

/**
 * Preload the self-hosted fonts used above the fold.
 *
 * The @font-face rules live in assets/css/theme.css. Only the Latin regular
 * files for body text (Source Sans 3) and headings (Alegreya) are preloaded;
 * other weights, italics and Latin Extended load on demand.
 */
function ag_preload_fonts() {
    if ( is_admin() ) {
        return;
    }

    $fonts = array(
        'source-sans-3-latin.woff2',
        'alegreya-latin.woff2',
    );

    foreach ( $fonts as $font ) {
        printf(
            '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n",
            esc_url( get_template_directory_uri() . '/assets/fonts/' . $font )
        );
    }
}
add_action( 'wp_head', 'ag_preload_fonts', 1 );

/**
 * Enqueue theme assets with file modification time for cache busting.
 */
function ag_enqueue_assets() {
    $theme_uri  = get_template_directory_uri();
    $theme_path = get_template_directory();

    $css = '/assets/css/theme.css';
    $js  = '/assets/js/theme.min.js'; // Changed to .min.js

    if ( file_exists( $theme_path . $css ) ) {
        // Enqueue the main stylesheet. filemtime() is used for cache-busting by appending
        // the file's last modification time as a version string.
        wp_enqueue_style( 'ag-theme', $theme_uri . $css, array(), filemtime( $theme_path . $css ) );
    }

    // Check if the minified JS file exists, otherwise fall back to the original.
    if ( file_exists( $theme_path . $js ) ) {
        wp_enqueue_script( 'ag-theme', $theme_uri . $js, array(), filemtime( $theme_path . $js ), true );
    } elseif ( file_exists( $theme_path . str_replace( '.min.js', '.js', $js ) ) ) {
        // Fallback to non-minified version if .min.js is not found
        $js_fallback = str_replace( '.min.js', '.js', $js );
        wp_enqueue_script( 'ag-theme', $theme_uri . $js_fallback, array(), filemtime( $theme_path . $js_fallback ), true );
    }

    wp_localize_script(
        'ag-theme',
        'agThemeL10n',
        array(
            'blogPostImageAlt' => __( 'Blog post image', 'andersgoliversen' ),
            'restPostsUrl'     => esc_url_raw( rest_url( 'wp/v2/posts' ) ),
            'loadingPosts'     => __( 'Loading posts…', 'andersgoliversen' ),
            'postsLoaded'      => __( 'More posts loaded.', 'andersgoliversen' ),
            'postsError'       => __( 'Could not load posts. Try again or use View All Posts.', 'andersgoliversen' ),
            'postsEnd'         => __( 'You have reached the last post.', 'andersgoliversen' ),
            'lightboxLabel'    => __( 'Image viewer', 'andersgoliversen' ),
            'previousImage'    => __( 'Previous image', 'andersgoliversen' ),
            'nextImage'        => __( 'Next image', 'andersgoliversen' ),
            'closeLightbox'    => __( 'Close image viewer', 'andersgoliversen' ),
        )
    );
}
add_action( 'wp_enqueue_scripts', 'ag_enqueue_assets' );

/**
 * Output custom root variables.
 */
function ag_output_root_vars() {
    $paper_texture = wp_get_attachment_image_url( 9848, 'full' );
    $stone_texture = wp_get_attachment_image_url( 9849, 'full' );

    $paper_texture = $paper_texture ? 'url(' . esc_url_raw( $paper_texture ) . ')' : 'none';
    $stone_texture = $stone_texture ? 'url(' . esc_url_raw( $stone_texture ) . ')' : 'none';

    $style  = '<style>';
    $style .= ':root{' 
        . '--pagebg-light:#F6F2EC;'
        . '--pagebg-dark:#161613;'
        . '--panelbg-light:#F6F2EC;'
        . '--panelbg-dark:#1C1C18;'
        . '--headerbg-light:#EFE5D8;'
        . '--headerbg-dark:#191A16;'
        . '--footerbg-light:#E5DACB;'
        . '--footerbg-dark:#141411;'
        . '--color-text-light:#222222;'
        . '--color-text-dark:#E8E4DC;'
        . '--color-muted-light:#555555;'
        . '--color-muted-dark:#B9B4AA;'
        . '--border-light:#D9CEC0;'
        . '--border-dark:#2A2A24;'
        . '--accent-primary-light:#2F5D46;'
        . '--accent-primary-dark:#7BBF97;'
        . '--accent-hover-light:#3F7A5D;'
        . '--accent-hover-dark:#A3D9BB;'
        . '--accent-secondary-light:#B4683C;'
        . '--accent-secondary-dark:#C98553;'
        . '--focus-ring-light:var(--accent-secondary-light);'
        . '--focus-ring-dark:#D4A06A;'
        . '--page-texture-light:' . $paper_texture . ';'
        . '--page-texture-dark:' . $stone_texture . ';'
        . '--pagebg:var(--pagebg-light);'
        . '--panelbg:var(--panelbg-light);'
        . '--headerbg:var(--headerbg-light);'
        . '--footerbg:var(--footerbg-light);'
        . '--color-text:var(--color-text-light);'
        . '--color-muted:var(--color-muted-light);'
        . '--border-color:var(--border-light);'
        . '--accent-primary:var(--accent-primary-light);'
        . '--accent-hover:var(--accent-hover-light);'
        . '--accent-secondary:var(--accent-secondary-light);'
        . '--focus-ring:var(--focus-ring-light);'
        . '--page-texture:var(--page-texture-light);'
        . '--content-surface:var(--panelbg-light);'
        . '}';
    $style .= '[data-theme="light"]{'
        . '--pagebg:var(--pagebg-light);'
        . '--panelbg:var(--panelbg-light);'
        . '--headerbg:var(--headerbg-light);'
        . '--footerbg:var(--footerbg-light);'
        . '--color-text:var(--color-text-light);'
        . '--color-muted:var(--color-muted-light);'
        . '--border-color:var(--border-light);'
        . '--accent-primary:var(--accent-primary-light);'
        . '--accent-hover:var(--accent-hover-light);'
        . '--accent-secondary:var(--accent-secondary-light);'
        . '--focus-ring:var(--focus-ring-light);'
        . '--page-texture:var(--page-texture-light);'
        . '--content-surface:var(--panelbg-light);'
        . '}';
    $style .= '@media(prefers-color-scheme:dark){:root:not([data-theme]){'
        . '--pagebg:var(--pagebg-dark);'
        . '--panelbg:var(--panelbg-dark);'
        . '--headerbg:var(--headerbg-dark);'
        . '--footerbg:var(--footerbg-dark);'
        . '--color-text:var(--color-text-dark);'
        . '--color-muted:var(--color-muted-dark);'
        . '--border-color:var(--border-dark);'
        . '--accent-primary:var(--accent-primary-dark);'
        . '--accent-hover:var(--accent-hover-dark);'
        . '--accent-secondary:var(--accent-secondary-dark);'
        . '--focus-ring:var(--focus-ring-dark);'
        . '--page-texture:var(--page-texture-dark);'
        . '--content-surface:var(--panelbg-dark);'
        . '}}';
    $style .= '.dark,[data-theme="dark"]{'
        . '--pagebg:var(--pagebg-dark);'
        . '--panelbg:var(--panelbg-dark);'
        . '--headerbg:var(--headerbg-dark);'
        . '--footerbg:var(--footerbg-dark);'
        . '--color-text:var(--color-text-dark);'
        . '--color-muted:var(--color-muted-dark);'
        . '--border-color:var(--border-dark);'
        . '--accent-primary:var(--accent-primary-dark);'
        . '--accent-hover:var(--accent-hover-dark);'
        . '--accent-secondary:var(--accent-secondary-dark);'
        . '--focus-ring:var(--focus-ring-dark);'
        . '--page-texture:var(--page-texture-dark);'
        . '--content-surface:var(--panelbg-dark);'
        . '}';
    $style .= '</style>' . "\n";

    echo $style; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'ag_output_root_vars', 0 );

/**
 * Basic navigation fallback when no menu is assigned.
 * Provides a simple list of pages if no custom menu is set in Appearance > Menus.
 * This improves user experience on fresh installs or if a menu is accidentally unassigned.
 */
function ag_fallback_nav() {
    // Using wp_kses to allow specific HTML tags and attributes for the navigation structure.
    // Define allowed HTML for the wrapper.
    $allowed_html_ul = array(
        'ul' => array(
            'class' => true,
        ),
    );
    echo wp_kses( '<ul class="space-x-6 text-base font-medium">', $allowed_html_ul );
    wp_list_pages( array( 'title_li' => '', 'depth' => 1 ) ); // wp_list_pages escapes its output.
    echo wp_kses( '</ul>', $allowed_html_ul );
}

/**
 * Expose an attachment's full-size URL to the lightbox without changing the
 * responsive source WordPress selects for normal page display.
 *
 * WordPress core (and optimization plugins) remain responsible for loading,
 * fetch priority, srcset, and modern image formats.
 *
 * @param array   $attr       Image attributes.
 * @param WP_Post $attachment Attachment post.
 * @return array
 */
function ag_add_full_size_image_source( $attr, $attachment ) {
    $full_src = wp_get_attachment_image_url( $attachment->ID, 'full' );

    if ( $full_src ) {
        $attr['data-full-src'] = $full_src;
    }

    return $attr;
}
add_filter( 'wp_get_attachment_image_attributes', 'ag_add_full_size_image_source', 10, 2 );

/**
 * Add the same full-size source to images generated from post content.
 *
 * @param string $filtered_image Image HTML.
 * @param string $context        The context in which the image is rendered.
 * @param int    $attachment_id  Attachment ID.
 * @return string
 */
function ag_add_full_size_content_image_source( $filtered_image, $context, $attachment_id ) {
    $full_src = $attachment_id ? wp_get_attachment_image_url( $attachment_id, 'full' ) : false;

    if ( ! $full_src || false !== strpos( $filtered_image, 'data-full-src=' ) ) {
        return $filtered_image;
    }

    if ( class_exists( 'WP_HTML_Tag_Processor' ) ) {
        $processor = new WP_HTML_Tag_Processor( $filtered_image );
        if ( $processor->next_tag( 'img' ) ) {
            $processor->set_attribute( 'data-full-src', $full_src );
            return $processor->get_updated_html();
        }
    }

    return preg_replace(
        '/<img\b/i',
        '<img data-full-src="' . esc_attr( $full_src ) . '"',
        $filtered_image,
        1
    );
}
add_filter( 'wp_content_img_tag', 'ag_add_full_size_content_image_source', 10, 3 );

/**
 * Enqueue the lightbox script on singular pages so all images can open in a lightbox.
 */
function ag_enqueue_lightbox() {
    if ( is_singular() && ! is_front_page() ) {
        $lightbox_js_path = '/assets/js/lightbox.min.js';
        $lightbox_js_full_path = get_template_directory() . $lightbox_js_path;
        $lightbox_js_uri = get_template_directory_uri() . $lightbox_js_path;

        if ( file_exists( $lightbox_js_full_path ) ) {
            wp_enqueue_script( 'ag-lightbox', $lightbox_js_uri, array(), filemtime( $lightbox_js_full_path ), true );
        } else {
            // Fallback to non-minified version if .min.js is not found.
            $lightbox_js_fallback_path = str_replace( '.min.js', '.js', $lightbox_js_path );
            $lightbox_js_fallback_full_path = get_template_directory() . $lightbox_js_fallback_path;
            $lightbox_js_fallback_uri = get_template_directory_uri() . $lightbox_js_fallback_path;
            if ( file_exists( $lightbox_js_fallback_full_path ) ) {
                wp_enqueue_script( 'ag-lightbox', $lightbox_js_fallback_uri, array(), filemtime( $lightbox_js_fallback_full_path ), true );
            }
        }
    }
}
add_action( 'wp_enqueue_scripts', 'ag_enqueue_lightbox' );

/**
 * Remove unused WordPress assets to improve performance and reduce clutter.
 */
function ag_cleanup_wp() {
    // Remove WordPress emoji detection script and styles.
    // Useful if emojis are not extensively used or are handled differently, reducing HTTP requests.
    remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
    remove_action( 'wp_print_styles', 'print_emoji_styles' );
    // Deregister the wp-embed script if oEmbed functionality for embedding other WordPress posts
    // (or this site's posts on other WordPress sites) is not needed. Reduces a script load.
    wp_deregister_script( 'wp-embed' );
}
add_action( 'init', 'ag_cleanup_wp' );

/**
 * Defer theme script loading.
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @return string
 */
function ag_defer_scripts( $tag, $handle ) {
    // Check if the current script handle is 'ag-theme' or 'ag-lightbox'.
    if ( 'ag-theme' === $handle || 'ag-lightbox' === $handle ) {
        // Add the 'defer' attribute to the script tag.
        // The defer attribute tells the browser to download the script in parallel with parsing the HTML,
        // and then execute it after the HTML parsing is complete, but before the DOMContentLoaded event.
        // This improves perceived page load time as script loading/execution doesn't block HTML rendering.
        // Deferred scripts are executed in the order they appear in the document.
        return str_replace( ' src', ' defer src', $tag );
    }
    // Return the original tag if the handle doesn't match.
    return $tag;
}
add_filter( 'script_loader_tag', 'ag_defer_scripts', 10, 2 );

/**
 * Adds meta description to the head.
 */
function ag_add_meta_description() {
    if ( ag_has_seo_plugin() ) {
        return;
    }

    $description = '';

    if ( is_front_page() ) {
        $description = get_bloginfo( 'description' );
    }

    if ( ! $description && is_singular() ) {
        $post = get_queried_object();
        if ( $post && has_excerpt( $post ) ) {
            $description = get_the_excerpt( $post );
        } elseif ( $post ) {
            $description = wp_trim_words( strip_shortcodes( $post->post_content ), 55, '...' );
        }
    } elseif ( ! $description && ( is_category() || is_tag() ) ) {
        $description = term_description();
    } elseif ( ! $description ) {
        // Generic fallback
        $description = sprintf(
            // Translators: %1$s: Site name, %2$s: Site tagline
            esc_html__( 'Explore content from %1$s: %2$s', 'andersgoliversen' ),
            get_bloginfo( 'name' ),
            get_bloginfo( 'description' )
        );
    }

    // Term descriptions are rendered HTML, so reduce every source to plain text.
    $description = trim( wp_strip_all_tags( $description ) );

    if ( $description ) {
        echo '<meta name="description" content="' . esc_attr( $description ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'ag_add_meta_description' );

/**
 * Detect common SEO plugins so the theme does not duplicate their canonical or schema output.
 *
 * @return bool
 */
function ag_has_seo_plugin() {
    return defined( 'WPSEO_VERSION' )
        || defined( 'RANK_MATH_VERSION' )
        || defined( 'AIOSEO_VERSION' )
        || defined( 'SEOPRESS_VERSION' );
}

/**
 * Return the blog index crumb used for post breadcrumbs.
 *
 * @return array
 */
function ag_get_blog_crumb() {
    $posts_page_id = (int) get_option( 'page_for_posts' );

    if ( $posts_page_id ) {
        return array(
            'label' => get_the_title( $posts_page_id ),
            'url'   => get_permalink( $posts_page_id ),
        );
    }

    return array(
        'label' => __( 'Blog', 'andersgoliversen' ),
        'url'   => home_url( '/blog/' ),
    );
}

/**
 * Return the assigned category that should represent this post in breadcrumbs.
 *
 * For posts with multiple categories, prefer a primary category set by common
 * SEO plugins. Otherwise use the deepest assigned category for a stable trail.
 *
 * @param int|WP_Post $post Post object or ID.
 * @return WP_Term|null
 */
function ag_get_post_breadcrumb_category( $post = 0 ) {
    $post = get_post( $post );

    if ( ! $post instanceof WP_Post ) {
        return null;
    }

    $categories = get_the_category( $post->ID );
    if ( empty( $categories ) ) {
        return null;
    }

    $category_ids = wp_list_pluck( $categories, 'term_id' );
    $primary_ids  = array(
        (int) get_post_meta( $post->ID, '_yoast_wpseo_primary_category', true ),
        (int) get_post_meta( $post->ID, 'rank_math_primary_category', true ),
        (int) get_post_meta( $post->ID, '_aioseo_primary_category', true ),
    );

    foreach ( $primary_ids as $primary_id ) {
        if ( $primary_id && in_array( $primary_id, $category_ids, true ) ) {
            $primary = get_category( $primary_id );

            if ( $primary instanceof WP_Term && ! is_wp_error( $primary ) ) {
                return $primary;
            }
        }
    }

    usort(
        $categories,
        function ( $a, $b ) {
            $a_depth = count( get_ancestors( $a->term_id, 'category' ) );
            $b_depth = count( get_ancestors( $b->term_id, 'category' ) );

            if ( $a_depth !== $b_depth ) {
                return $b_depth <=> $a_depth;
            }

            return strcasecmp( $a->name, $b->name );
        }
    );

    return $categories[0];
}

/**
 * Build breadcrumb items for the current singular post.
 *
 * @param int|WP_Post $post Post object or ID.
 * @return array[]
 */
function ag_get_post_breadcrumb_items( $post = 0 ) {
    $post = get_post( $post );

    if ( ! $post instanceof WP_Post || 'post' !== $post->post_type ) {
        return array();
    }

    $items = array(
        array(
            'label' => __( 'Home', 'andersgoliversen' ),
            'url'   => home_url( '/' ),
        ),
        ag_get_blog_crumb(),
    );

    $category = ag_get_post_breadcrumb_category( $post );
    if ( $category ) {
        $ancestors = array_reverse( get_ancestors( $category->term_id, 'category' ) );

        foreach ( $ancestors as $ancestor_id ) {
            $ancestor = get_category( $ancestor_id );

            if ( $ancestor instanceof WP_Term && ! is_wp_error( $ancestor ) ) {
                $items[] = array(
                    'label' => $ancestor->name,
                    'url'   => get_category_link( $ancestor ),
                );
            }
        }

        $items[] = array(
            'label' => $category->name,
            'url'   => get_category_link( $category ),
        );
    }

    $items[] = array(
        'label' => get_the_title( $post ),
        'url'   => get_permalink( $post ),
    );

    return array_values(
        array_filter(
            $items,
            function ( $item ) {
                return ! empty( $item['label'] ) && ! empty( $item['url'] );
            }
        )
    );
}

/**
 * Render breadcrumbs for single posts.
 *
 * @param int|WP_Post $post Post object or ID.
 */
function ag_render_post_breadcrumbs( $post = 0 ) {
    $items = ag_get_post_breadcrumb_items( $post );

    if ( count( $items ) < 2 ) {
        return;
    }

    echo '<nav class="ag-breadcrumb mb-8 text-sm meta-text" aria-label="' . esc_attr__( 'Breadcrumb', 'andersgoliversen' ) . '">';
    echo '<ol class="flex flex-wrap items-center gap-2">';

    $last_index = count( $items ) - 1;

    foreach ( $items as $index => $item ) {
        echo '<li class="inline-flex items-center gap-2">';

        if ( $index === $last_index ) {
            echo '<span aria-current="page">' . esc_html( $item['label'] ) . '</span>';
        } else {
            echo '<a href="' . esc_url( $item['url'] ) . '">' . esc_html( $item['label'] ) . '</a>';
        }

        if ( $index < $last_index ) {
            echo '<span aria-hidden="true">/</span>';
        }

        echo '</li>';
    }

    echo '</ol>';
    echo '</nav>';
}

/**
 * Prevent empty listing pages from being indexed as thin archive/search results.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function ag_noindex_empty_listings( $robots ) {
    if ( ! is_archive() && ! is_search() ) {
        return $robots;
    }

    global $wp_query;

    if ( $wp_query instanceof WP_Query && 0 === (int) $wp_query->post_count ) {
        $robots['noindex'] = true;
        $robots['follow']  = true;
    }

    return $robots;
}
add_filter( 'wp_robots', 'ag_noindex_empty_listings' );

/**
 * Add canonical tags for archive-style listing pages when no SEO plugin owns them.
 */
function ag_add_archive_canonical() {
    if ( ag_has_seo_plugin() || is_singular() || is_404() || is_search() ) {
        return;
    }

    if ( ! is_home() && ! is_archive() ) {
        return;
    }

    $url = get_pagenum_link( max( 1, get_query_var( 'paged' ) ) );

    if ( $url ) {
        echo '<link rel="canonical" href="' . esc_url( $url ) . '">' . "\n";
    }
}
add_action( 'wp_head', 'ag_add_archive_canonical', 9 );

/**
 * Output minimal JSON-LD for singular content when no SEO plugin owns structured data.
 */
function ag_add_singular_structured_data() {
    if ( ag_has_seo_plugin() || ! is_singular() ) {
        return;
    }

    $post = get_queried_object();
    if ( ! $post instanceof WP_Post ) {
        return;
    }

    $schema_type = is_single() ? 'Article' : 'WebPage';
    $data        = array(
        '@context'      => 'https://schema.org',
        '@type'         => $schema_type,
        'headline'      => get_the_title( $post ),
        'url'           => get_permalink( $post ),
        'datePublished' => get_the_date( DATE_W3C, $post ),
        'dateModified'  => get_the_modified_date( DATE_W3C, $post ),
        'author'        => array(
            '@type' => 'Person',
            'name'  => get_the_author_meta( 'display_name', $post->post_author ),
        ),
        'publisher'     => array(
            '@type' => 'Organization',
            'name'  => get_bloginfo( 'name' ),
        ),
    );

    $description = get_the_excerpt( $post );
    if ( $description ) {
        $data['description'] = wp_strip_all_tags( $description );
    }

    $image = get_the_post_thumbnail_url( $post, 'full' );
    if ( $image ) {
        $data['image'] = $image;
    }

    if ( is_single() ) {
        $category = ag_get_post_breadcrumb_category( $post );
        if ( $category ) {
            $data['articleSection'] = $category->name;
        }

        $tags = get_the_tags( $post->ID );
        if ( $tags ) {
            $data['keywords'] = implode( ', ', wp_list_pluck( $tags, 'name' ) );
        }
    }

    echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
}
add_action( 'wp_head', 'ag_add_singular_structured_data' );

/**
 * Output BreadcrumbList JSON-LD for single posts when no SEO plugin owns schema.
 */
function ag_add_breadcrumb_structured_data() {
    if ( ag_has_seo_plugin() || ! is_single() ) {
        return;
    }

    $items = ag_get_post_breadcrumb_items( get_queried_object() );

    if ( count( $items ) < 2 ) {
        return;
    }

    $data = array(
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => array(),
    );

    foreach ( $items as $index => $item ) {
        $data['itemListElement'][] = array(
            '@type'    => 'ListItem',
            'position' => $index + 1,
            'name'     => wp_strip_all_tags( $item['label'] ),
            'item'     => $item['url'],
        );
    }

    echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG ) . '</script>' . "\n";
}
add_action( 'wp_head', 'ag_add_breadcrumb_structured_data' );

/**
 * Custom posts pagination layout.
 * Outputs Previous/Next links at the edges with page numbers aligned
 * depending on current position.
 */
function ag_custom_posts_pagination() {
    global $wp_query;
    $paged = max( 1, get_query_var( 'paged' ) );
    $max   = intval( $wp_query->max_num_pages );

    if ( $max <= 1 ) {
        return;
    }

    $links = paginate_links( [
        'current'   => $paged,
        'total'     => $max,
        'mid_size'  => 2,
        'end_size'  => 1,
        'type'      => 'array',
        'prev_next' => false,
    ] );

    $prev = get_previous_posts_link( __( '&larr; Previous Page', 'andersgoliversen' ) );
    $next = get_next_posts_link( __( 'Next Page &rarr;', 'andersgoliversen' ), $max );

    $justify = 'justify-center';
    if ( 1 === $paged ) {
        $justify = 'justify-start';
    } elseif ( $paged === $max ) {
        $justify = 'justify-end';
    }

    echo '<nav class="my-12" role="navigation">';
    echo '<div class="flex items-center justify-between gap-4">';
    echo '<div class="flex-none">' . ( $prev ? $prev : '' ) . '</div>';
    echo '<div class="flex-1 flex flex-wrap gap-2 ' . esc_attr( $justify ) . '">';
    if ( $links ) {
        foreach ( $links as $link ) {
            echo $link;
        }
    }
    echo '</div>';
    echo '<div class="flex-none text-right">' . ( $next ? $next : '' ) . '</div>';
    echo '</div>';
    echo '</nav>';
}

/**
 * Append the post date to single post content before Jetpack additions.
 *
 * @param string $content The post content.
 * @return string Modified content with publication date appended.
 */
function ag_append_post_date( $content ) {
    if ( is_single() && in_the_loop() && is_main_query() ) {
        $date = '<time datetime="' . esc_attr( get_the_date( 'c' ) ) . '" class="block text-sm italic text-neutral-500">' . esc_html( get_the_date( 'F j, Y' ) ) . '</time>';
        $content .= $date;
    }
    return $content;
}
add_filter( 'the_content', 'ag_append_post_date', 18 );


/**
 * Minimum number of posts a term archive needs before search engines may index it.
 *
 * Most tags on this site hold one or two posts, so their archives duplicate the
 * post itself and Google reports them as "Crawled/Discovered - currently not
 * indexed". Every new post adds more of them, which is why that report keeps
 * growing. Thin term archives are noindexed and left out of the sitemap; they
 * become indexable on their own once they reach the threshold.
 *
 * @param string $taxonomy Taxonomy name.
 * @return int Threshold, or 0 when the taxonomy is not handled.
 */
function ag_thin_term_threshold( $taxonomy ) {
    $thresholds = apply_filters(
        'ag_thin_term_thresholds',
        array(
            'post_tag' => 5,
            'category' => 3,
        )
    );

    return isset( $thresholds[ $taxonomy ] ) ? (int) $thresholds[ $taxonomy ] : 0;
}

/**
 * Whether a term archive has too few posts to be worth indexing.
 *
 * @param WP_Term|mixed $term Term object.
 * @return bool
 */
function ag_is_thin_term( $term ) {
    if ( ! $term instanceof WP_Term ) {
        return false;
    }

    $threshold = ag_thin_term_threshold( $term->taxonomy );

    return $threshold > 0 && (int) $term->count < $threshold;
}

/**
 * Whether the current request is a thin tag or category archive.
 *
 * @return bool
 */
function ag_is_thin_term_archive() {
    return ( is_tag() || is_category() ) && ag_is_thin_term( get_queried_object() );
}

/**
 * Noindex thin term archives when WordPress core outputs the robots meta tag.
 *
 * @param array $robots Robots directives.
 * @return array
 */
function ag_noindex_thin_term_archives( $robots ) {
    if ( ag_is_thin_term_archive() ) {
        unset( $robots['index'], $robots['max-image-preview'], $robots['max-snippet'], $robots['max-video-preview'] );
        $robots['noindex'] = true;
        $robots['follow']  = true;
    }

    return $robots;
}
add_filter( 'wp_robots', 'ag_noindex_thin_term_archives' );

/**
 * Noindex thin term archives when Yoast SEO outputs the robots meta tag.
 *
 * @param string $robots Robots meta content.
 * @return string
 */
function ag_yoast_noindex_thin_term_archives( $robots ) {
    return ag_is_thin_term_archive() ? 'noindex, follow' : $robots;
}
add_filter( 'wpseo_robots', 'ag_yoast_noindex_thin_term_archives' );

/**
 * List the IDs of thin terms for sitemap exclusion.
 *
 * @param string[] $taxonomies Taxonomies to check.
 * @return int[]
 */
function ag_get_thin_term_ids( $taxonomies = array( 'post_tag', 'category' ) ) {
    $ids = array();

    foreach ( $taxonomies as $taxonomy ) {
        $threshold = ag_thin_term_threshold( $taxonomy );
        if ( $threshold < 1 ) {
            continue;
        }

        $terms = get_terms(
            array(
                'taxonomy'   => $taxonomy,
                'hide_empty' => false,
            )
        );

        if ( is_wp_error( $terms ) ) {
            continue;
        }

        foreach ( $terms as $term ) {
            if ( (int) $term->count < $threshold ) {
                $ids[] = (int) $term->term_id;
            }
        }
    }

    return $ids;
}

/**
 * Keep thin term archives out of the Yoast SEO sitemap.
 *
 * @param int[] $excluded Term IDs already excluded.
 * @return int[]
 */
function ag_yoast_exclude_thin_terms_from_sitemap( $excluded ) {
    return array_values( array_unique( array_merge( (array) $excluded, ag_get_thin_term_ids() ) ) );
}
add_filter( 'wpseo_exclude_from_sitemap_by_term_ids', 'ag_yoast_exclude_thin_terms_from_sitemap' );

/**
 * Keep thin term archives out of the WordPress core sitemap (used without Yoast).
 *
 * @param array  $args     Term query arguments.
 * @param string $taxonomy Taxonomy name.
 * @return array
 */
function ag_core_sitemap_exclude_thin_terms( $args, $taxonomy ) {
    $thin = ag_get_thin_term_ids( array( $taxonomy ) );

    if ( $thin ) {
        $args['exclude'] = array_merge( isset( $args['exclude'] ) ? (array) $args['exclude'] : array(), $thin );
    }

    return $args;
}
add_filter( 'wp_sitemaps_taxonomies_query_args', 'ag_core_sitemap_exclude_thin_terms', 10, 2 );

/**
 * Number of posts per page on the blog index and archives.
 *
 * Ten per page put the oldest posts 40+ pages deep, too far for Google to
 * reach them reliably. Archives show images, so a larger page stays useful.
 */
function ag_listing_posts_per_page( $query ) {
    if ( is_admin() || ! $query->is_main_query() ) {
        return;
    }

    if ( $query->is_home() || $query->is_category() || $query->is_tag() ) {
        $query->set( 'posts_per_page', (int) apply_filters( 'ag_listing_posts_per_page', 24 ) );
    }
}
add_action( 'pre_get_posts', 'ag_listing_posts_per_page' );

/**
 * Send page numbers that no longer exist (after raising posts per page) to the
 * first page of the same listing instead of returning a 404.
 */
function ag_redirect_out_of_range_pages() {
    if ( ! is_404() || (int) get_query_var( 'paged' ) < 2 ) {
        return;
    }

    $path = wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? wp_unslash( $_SERVER['REQUEST_URI'] ) : '', PHP_URL_PATH );
    if ( ! $path || ! preg_match( '#^(.*?/)page/\d+/?$#', $path, $matches ) ) {
        return;
    }

    wp_safe_redirect( home_url( $matches[1] ), 301 );
    exit;
}
add_action( 'template_redirect', 'ag_redirect_out_of_range_pages' );

/**
 * Stop advertising a feed for every tag, category, author and post comment
 * thread. Search engines crawl those links, and each one turns up in Search
 * Console as "Crawled - currently not indexed". The main /feed/ stays.
 */
function ag_remove_extra_feed_links() {
    remove_action( 'wp_head', 'feed_links_extra', 3 );
}
add_action( 'after_setup_theme', 'ag_remove_extra_feed_links' );

/**
 * Tell search engines not to index the secondary feeds that are already known,
 * so they move out of the crawl queue. Feed readers are not affected.
 */
function ag_noindex_secondary_feeds() {
    if ( ! is_feed() || headers_sent() ) {
        return;
    }

    if ( is_archive() || is_singular() || is_search() || is_comment_feed() ) {
        header( 'X-Robots-Tag: noindex, follow', true );
    }
}
add_action( 'template_redirect', 'ag_noindex_secondary_feeds' );

/**
 * Add profiles Yoast's user profile has no field for to the site's Person schema.
 *
 * @param array $data Person schema piece.
 * @return array
 */
function ag_yoast_person_same_as( $data ) {
    $extra = array(
        'https://github.com/Andersgoliversen',
    );

    $data['sameAs'] = array_values( array_unique( array_merge( isset( $data['sameAs'] ) ? (array) $data['sameAs'] : array(), $extra ) ) );

    return $data;
}
add_filter( 'wpseo_schema_person', 'ag_yoast_person_same_as' );

require_once get_template_directory() . '/inc/related-posts.php';
