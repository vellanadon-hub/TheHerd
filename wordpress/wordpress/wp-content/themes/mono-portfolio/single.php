<?php
/**
 * The template for displaying all single posts.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package mono-portfolio
 */

get_header();
?>

<main id="content" class="site-content">
    <div class="container article-layout">
        <div class="row">

            <!-- Main Article -->
            <div class="col-lg-8 col-md-8 col-12 article-main-column">

                <?php
                if ( have_posts() ) :
                    while ( have_posts() ) :
                        the_post();
                ?>

                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'article-card' ); ?>>

                        <!-- Article Header -->
                        <header class="article-header">

                            <div class="article-meta">

                                <span class="article-date">
                                    <i class="far fa-calendar-alt" aria-hidden="true"></i>

                                    <time
                                        datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"
                                        itemprop="datePublished"
                                    >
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
                                        '<a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '" rel="author">' .
                                        esc_html( get_the_author() ) .
                                        '</a>'
                                    );
                                    ?>
                                </span>

                                <?php if ( has_category() ) : ?>

                                    <span class="article-meta-divider" aria-hidden="true">/</span>

                                    <span class="article-category">
                                        <i class="far fa-folder-open" aria-hidden="true"></i>
                                        <?php the_category( ', ' ); ?>
                                    </span>

                                <?php endif; ?>

                            </div>

                            <h1 class="article-title">
                                <?php the_title(); ?>
                            </h1>

                        </header>

                        <!-- Featured Image -->
                        <?php if ( has_post_thumbnail() ) : ?>

                            <figure class="article-featured-media">
                                <?php
                                the_post_thumbnail(
                                    'large',
                                    array(
                                        'class'         => 'article-featured-image',
                                        'loading'       => 'eager',
                                        'fetchpriority' => 'high',
                                    )
                                );
                                ?>

                            </figure>

                        <?php endif; ?>

                        <!-- Article Content -->
                        <div class="article-content entry-content">

                            <?php
                            the_content();

                            wp_link_pages(
                                array(
                                    'before'      => '<div class="article-page-links"><span class="article-page-label">' . esc_html__( 'Pages:', 'mono-portfolio' ) . '</span>',
                                    'after'       => '</div>',
                                    'link_before' => '<span class="article-page-number">',
                                    'link_after'  => '</span>',
                                )
                            );
                            ?>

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

                            <!-- Social Sharing -->
                            <div class="article-sharing">

                                <span class="article-sharing-label">
                                    <?php esc_html_e( 'Share this article', 'mono-portfolio' ); ?>
                                </span>

                                <div class="article-sharing-links">

                                    <a
                                        class="article-share-link article-share-facebook"
                                        href="<?php echo esc_url( 'https://www.facebook.com/sharer/sharer.php?u=' . rawurlencode( get_permalink() ) ); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="<?php esc_attr_e( 'Share on Facebook', 'mono-portfolio' ); ?>"
                                    >
                                        <i class="fab fa-facebook-f" aria-hidden="true"></i>
                                        <span>Facebook</span>
                                    </a>

                                    <a
                                        class="article-share-link article-share-x"
                                        href="<?php echo esc_url( 'https://twitter.com/intent/tweet?text=' . rawurlencode( wp_strip_all_tags( get_the_title() ) ) . '&url=' . rawurlencode( get_permalink() ) ); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="<?php esc_attr_e( 'Share on X', 'mono-portfolio' ); ?>"
                                    >
                                        <i class="fab fa-x-twitter" aria-hidden="true"></i>
                                        <span>X</span>
                                    </a>

                                    <a
                                        class="article-share-link article-share-linkedin"
                                        href="<?php echo esc_url( 'https://www.linkedin.com/sharing/share-offsite/?url=' . rawurlencode( get_permalink() ) ); ?>"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        aria-label="<?php esc_attr_e( 'Share on LinkedIn', 'mono-portfolio' ); ?>"
                                    >
                                        <i class="fab fa-linkedin-in" aria-hidden="true"></i>
                                        <span>LinkedIn</span>
                                    </a>

                                </div>

                            </div>

                        </footer>

                        <!-- Previous and Next Articles -->
                        <nav class="article-navigation" aria-label="<?php esc_attr_e( 'Article navigation', 'mono-portfolio' ); ?>">

                            <div class="article-navigation-item article-navigation-previous">

                                <?php
                                $previous_post = get_previous_post();

                                if ( $previous_post ) :
                                ?>

                                    <span class="article-navigation-caption">
                                        <i class="fas fa-arrow-left" aria-hidden="true"></i>
                                        <?php esc_html_e( 'Previous Article', 'mono-portfolio' ); ?>
                                    </span>

                                    <a
                                        class="article-navigation-title"
                                        href="<?php echo esc_url( get_permalink( $previous_post ) ); ?>"
                                    >
                                        <?php echo esc_html( get_the_title( $previous_post ) ); ?>
                                    </a>

                                <?php endif; ?>

                            </div>

                            <div class="article-navigation-item article-navigation-next">

                                <?php
                                $next_post = get_next_post();

                                if ( $next_post ) :
                                ?>

                                    <span class="article-navigation-caption">
                                        <?php esc_html_e( 'Next Article', 'mono-portfolio' ); ?>
                                        <i class="fas fa-arrow-right" aria-hidden="true"></i>
                                    </span>

                                    <a
                                        class="article-navigation-title"
                                        href="<?php echo esc_url( get_permalink( $next_post ) ); ?>"
                                    >
                                        <?php echo esc_html( get_the_title( $next_post ) ); ?>
                                    </a>

                                <?php endif; ?>

                            </div>

                        </nav>

                    </article>

                <?php
                    endwhile;
                endif;
                ?>

            </div>

            <!-- Sidebar -->
            <aside class="col-lg-4 col-md-4 col-12 article-sidebar-column" aria-label="<?php esc_attr_e( 'Sidebar', 'mono-portfolio' ); ?>">
                <?php get_sidebar(); ?>
            </aside>

        </div>

        <!-- Comments -->
        <?php if ( comments_open() || get_comments_number() ) : ?>

            <div class="article-comments">
                <?php comments_template(); ?>
            </div>

        <?php endif; ?>

    </div>
</main>

<?php get_footer(); ?>
