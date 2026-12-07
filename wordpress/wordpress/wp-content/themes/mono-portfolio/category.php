<?php
/**
 * The template for displaying category archive pages.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package mono-portfolio
 */

get_header();

$category_description = category_description();
?>

<main id="content" class="site-content">

    <div class="container article-layout">

        <div class="row">

            <!-- Main Category Content -->
            <div class="col-lg-8 col-md-8 col-12 article-main-column">

                <!-- Category Header -->
                <header class="article-header mb-5">

                    <h1 class="article-title">
                        <?php echo esc_html( single_cat_title( '', false ) ); ?>
                    </h1>

                    <?php if ( $category_description ) : ?>

                        <div class="article-content entry-content">
                            <?php echo wp_kses_post( $category_description ); ?>
                        </div>

                    <?php else : ?>

                        <div class="article-content entry-content">
                            <p>
                                <?php
                                esc_html_e(
                                    'Discover stories, ideas, and inspiration from this collection.',
                                    'mono-portfolio'
                                );
                                ?>
                            </p>
                        </div>

                    <?php endif; ?>

                    <div class="article-meta">
                        <?php
                        $category_object = get_queried_object();

                        if ( isset( $category_object->count ) ) {
                            $category_post_count = absint( $category_object->count );

                            printf(
                                /* translators: %s: Number of posts in the category. */
                                esc_html(
                                    _n(
                                        '%s article',
                                        '%s articles',
                                        $category_post_count,
                                        'mono-portfolio'
                                    )
                                ),
                                esc_html( number_format_i18n( $category_post_count ) )
                            );
                        }
                        ?>
                    </div>

                </header>

                <!-- Category Posts -->
                <?php if ( have_posts() ) : ?>

                    <div class="category-posts">

                        <?php
                        while ( have_posts() ) :
                            the_post();

                            $categories = get_the_category();
                            ?>

                            <article
                                id="post-<?php the_ID(); ?>"
                                <?php post_class( 'article-card mb-4' ); ?>
                            >

                                <!-- Featured Image -->
                                <?php if ( has_post_thumbnail() ) : ?>

                                    <figure class="article-featured-media">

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
                                                    'class'   => 'article-featured-image',
                                                    'loading' => 'lazy',
                                                )
                                            );
                                            ?>
                                        </a>

                                    </figure>

                                <?php endif; ?>

                                <!-- Article Header -->
                                <header class="article-header">

                                    <!-- Article Metadata -->
                                    <div class="article-meta">

                                        <span class="article-date">

                                            <i class="far fa-calendar-alt" aria-hidden="true"></i>

                                            <time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>">
                                                <?php echo esc_html( get_the_date() ); ?>
                                            </time>

                                        </span>

                                        <span class="article-meta-divider" aria-hidden="true">/</span>

                                        <span class="article-author">

                                            <i class="far fa-user" aria-hidden="true"></i>

                                            <?php
                                            printf(
                                                /* translators: %s: Author name. */
                                                esc_html__( 'By %s', 'mono-portfolio' ),
                                                esc_html( get_the_author() )
                                            );
                                            ?>

                                        </span>

                                        <?php if ( ! empty( $categories ) ) : ?>

                                            <span class="article-meta-divider" aria-hidden="true">/</span>

                                            <span class="article-category">

                                                <i class="far fa-folder-open" aria-hidden="true"></i>

                                                <?php
                                                $category_names = array();

                                                foreach ( $categories as $category ) {
                                                    $category_link = get_category_link( $category->term_id );

                                                    if ( ! is_wp_error( $category_link ) ) {
                                                        $category_names[] = sprintf(
                                                            '<a href="%1$s">%2$s</a>',
                                                            esc_url( $category_link ),
                                                            esc_html( $category->name )
                                                        );
                                                    }
                                                }

                                                echo wp_kses(
                                                    implode( ', ', $category_names ),
                                                    array(
                                                        'a' => array(
                                                            'href' => array(),
                                                        ),
                                                    )
                                                );
                                                ?>

                                            </span>

                                        <?php endif; ?>

                                    </div>

                                    <!-- Article Title -->
                                    <h2 class="article-title">

                                        <a href="<?php echo esc_url( get_permalink() ); ?>">
                                            <?php the_title(); ?>
                                        </a>

                                    </h2>

                                </header>

                                <!-- Article Content -->
                                <div class="article-content entry-content">

                                    <?php the_excerpt(); ?>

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
                                        <?php esc_html_e( 'Read More', 'mono-portfolio' ); ?>
                                        <span aria-hidden="true">&rarr;</span>
                                    </a>

                                </div>

                                <!-- Article Footer -->
                                <footer class="article-footer">

                                    <?php if ( has_tag() ) : ?>

                                        <div class="article-tags">

                                            <span class="article-footer-label">
                                                <?php esc_html_e( 'Filed under:', 'mono-portfolio' ); ?>
                                            </span>

                                            <?php the_tags( '<span class="article-tag-list">', '', '</span>' ); ?>

                                        </div>

                                    <?php endif; ?>

                                </footer>

                            </article>

                        <?php endwhile; ?>

                    </div>

                    <!-- Pagination -->
                    <div class="pagination">

                        <?php
                        the_posts_pagination(
                            array(
                                'mid_size'           => 2,
                                'prev_text'          => esc_html__( '« Previous', 'mono-portfolio' ),
                                'next_text'          => esc_html__( 'Next »', 'mono-portfolio' ),
                                'screen_reader_text' => esc_html__( 'Category pagination', 'mono-portfolio' ),
                            )
                        );
                        ?>

                    </div>

                <?php else : ?>

                    <!-- Empty State -->
                    <article class="article-card">

                        <header class="article-header">
                            <h2 class="article-title">
                                <?php esc_html_e( 'No posts found', 'mono-portfolio' ); ?>
                            </h2>
                        </header>

                        <div class="article-content entry-content">

                            <p>
                                <?php
                                esc_html_e(
                                    'There are no posts in this category yet. Please explore another category or check back later.',
                                    'mono-portfolio'
                                );
                                ?>
                            </p>

                            <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                                <?php esc_html_e( 'Back to Home', 'mono-portfolio' ); ?>
                                <span aria-hidden="true">&rarr;</span>
                            </a>

                        </div>

                    </article>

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

</main>

<?php get_footer(); ?>