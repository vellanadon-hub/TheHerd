<?php
/**
 * The template for displaying archive pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package mono-portfolio
 */

get_header();

$archive_description = get_the_archive_description();
?>

<main id="content" class="article-listing-page">

    <!-- Archive Header -->
    <section class="article-listing-header">
        <div class="container">
            <div class="article-listing-header-inner">

                <span class="article-listing-eyebrow">
                    <?php esc_html_e( 'EXPLORE THE JOURNAL', 'mono-portfolio' ); ?>
                </span>

               
                    <h1 class="article-listing-title">
                        <?php
                        if ( is_month() ) {
                            echo esc_html( get_the_date( 'F Y' ) );
                        } else {
                            echo esc_html( get_the_archive_title() );
                        }
                        ?>
                    </h1>


                <span class="article-listing-heading-line" aria-hidden="true"></span>

                <?php if ( $archive_description ) : ?>

                    <div class="article-listing-description">
                        <?php echo wp_kses_post( $archive_description ); ?>
                    </div>

                <?php else : ?>

                    <p class="article-listing-description">
                        <?php
                        esc_html_e(
                            'Explore stories, ideas, and inspiration from our collection.',
                            'mono-portfolio'
                        );
                        ?>
                    </p>

                <?php endif; ?>

            </div>
        </div>
    </section>

    <!-- Archive Content -->
    <section class="article-listing-content">
        <div class="container">
            <div class="row">

                <!-- Posts Column -->
                <div class="col-lg-8 col-md-8 col-12 article-listing-main">

                    <?php if ( have_posts() ) : ?>

                        <div class="article-listing-grid">

                            <?php
                            while ( have_posts() ) :
                                the_post();

                                $categories = get_the_category();
                                ?>

                                <article
                                    id="post-<?php the_ID(); ?>"
                                    <?php post_class( 'article-card' ); ?>
                                >

                                    <!-- Featured Image -->
                                    <?php if ( has_post_thumbnail() ) : ?>

                                        <div class="article-card-media">

                                            <a
                                                href="<?php echo esc_url( get_permalink() ); ?>"
                                                aria-label="<?php
                                                    echo esc_attr(
                                                        sprintf(
                                                            /* translators: %s: Post title. */
                                                            __( 'Read article: %s', 'mono-portfolio' ),
                                                            wp_strip_all_tags( get_the_title() )
                                                        )
                                                    );
                                                ?>"
                                            >
                                                <?php
                                                the_post_thumbnail(
                                                    'large',
                                                    array(
                                                        'class'   => 'article-card-image',
                                                        'loading' => 'lazy',
                                                    )
                                                );
                                                ?>
                                            </a>

                                        </div>

                                    <?php endif; ?>

                                    <!-- Post Content -->
                                    <div class="article-card-body">

                                        <!-- Categories -->
                                        <?php if ( ! empty( $categories ) ) : ?>

                                            <div class="article-card-categories">

                                                <?php
                                                foreach ( array_slice( $categories, 0, 2 ) as $category ) :

                                                    $category_link = get_category_link( $category->term_id );

                                                    if ( ! is_wp_error( $category_link ) ) :
                                                        ?>

                                                        <a href="<?php echo esc_url( $category_link ); ?>">
                                                            <?php echo esc_html( $category->name ); ?>
                                                        </a>

                                                        <?php
                                                    endif;

                                                endforeach;
                                                ?>

                                            </div>

                                        <?php endif; ?>

                                        <!-- Post Metadata -->
                                        <?php
                                        if (
                                            get_theme_mod(
                                                'ca_simplex_blog_post_meta_toggle_switch_control',
                                                true
                                            )
                                        ) :
                                            ?>

                                            <div class="article-meta">

                                                <span class="article-date">
                                                    <time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>">
                                                        <?php echo esc_html( get_the_date() ); ?>
                                                    </time>
                                                </span>

                                                <span class="article-meta-divider" aria-hidden="true">
                                                    /
                                                </span>

                                                <span class="article-author">
                                                    <?php esc_html_e( 'By', 'mono-portfolio' ); ?>

                                                    <?php the_author_posts_link(); ?>
                                                </span>

                                            </div>

                                        <?php endif; ?>

                                        <!-- Post Title -->
                                        <h2 class="article-card-title">
                                            <a href="<?php echo esc_url( get_permalink() ); ?>">
                                                <?php echo esc_html( get_the_title() ); ?>
                                            </a>
                                        </h2>

                                        <!-- Excerpt -->
                                        <div class="article-excerpt">
                                            <?php the_excerpt(); ?>
                                        </div>

                                        <!-- Read More -->
                                        <a
                                            class="article-read-more"
                                            href="<?php echo esc_url( get_permalink() ); ?>"
                                            aria-label="<?php
                                                echo esc_attr(
                                                    sprintf(
                                                        /* translators: %s: Post title. */
                                                        __( 'Continue reading: %s', 'mono-portfolio' ),
                                                        wp_strip_all_tags( get_the_title() )
                                                    )
                                                );
                                            ?>"
                                        >
                                            <?php esc_html_e( 'Continue Reading', 'mono-portfolio' ); ?>

                                            <span aria-hidden="true">&rarr;</span>
                                        </a>

                                        <!-- Post Tags -->
                                        <?php if ( has_tag() ) : ?>

                                            <div class="article-tags">

                                                <span class="article-footer-label">
                                                    <?php esc_html_e( 'Tags:', 'mono-portfolio' ); ?>
                                                </span>

                                                <?php
                                                the_tags(
                                                    '<span class="article-tag-list">',
                                                    ', ',
                                                    '</span>'
                                                );
                                                ?>

                                            </div>

                                        <?php endif; ?>

                                    </div>

                                </article>

                            <?php endwhile; ?>

                        </div>

                        <!-- Pagination -->
                        <div class="article-pagination">

                            <?php
                            the_posts_pagination(
                                array(
                                    'mid_size'           => 2,
                                    'prev_text'          => esc_html__( '« Previous', 'mono-portfolio' ),
                                    'next_text'          => esc_html__( 'Next »', 'mono-portfolio' ),
                                    'screen_reader_text' => esc_html__( 'Archive pagination', 'mono-portfolio' ),
                                )
                            );
                            ?>

                        </div>

                    <?php else : ?>

                        <!-- Empty State -->
                        <div class="article-empty-state">

                            <h2>
                                <?php esc_html_e( 'No articles found', 'mono-portfolio' ); ?>
                            </h2>

                            <p>
                                <?php
                                esc_html_e(
                                    'Sorry, no posts matched your criteria. Try exploring another category or check back later.',
                                    'mono-portfolio'
                                );
                                ?>
                            </p>

                            <a
                                class="article-read-more"
                                href="<?php echo esc_url( home_url( '/' ) ); ?>"
                            >
                                <?php esc_html_e( 'Back to Home', 'mono-portfolio' ); ?>

                                <span aria-hidden="true">&rarr;</span>
                            </a>

                        </div>

                    <?php endif; ?>

                </div>

                <!-- Sidebar -->
                <aside
                    class="col-lg-4 col-md-4 col-12 article-sidebar-column"
                    aria-label="<?php esc_attr_e( 'Sidebar', 'mono-portfolio' ); ?>"
                >
                    <?php get_sidebar(); ?>
                </aside>

            </div>
        </div>
    </section>

</main>

<?php
get_footer();
