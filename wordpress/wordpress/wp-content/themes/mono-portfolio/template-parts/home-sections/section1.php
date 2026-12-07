<?php
/**
 * Home Section 1 Template (Featured Posts)
 *
 * @package Mono Portfolio
 */

// Enable/Disable section control
$mono_portfolio_section_one = get_theme_mod('mono_portfolio_section1_enable', 'Enable');
if ('Disable' === $mono_portfolio_section_one) {
    return;
}

// Get Customizer settings
$section_title = get_theme_mod('mono_portfolio_section1_title', 'Featured Works');
$category_name = get_theme_mod('mono_portfolio_section1_category', '');
$posts_per_page = get_theme_mod('mono_portfolio_section1_category_number_of_posts_setting', 6);
$show_meta = get_theme_mod('mono_portfolio_post_meta_toggle_switch_control', true);

// Query latest posts from the selected category
$args = array(
    'category_name'  => $category_name,
    'posts_per_page' => $posts_per_page,
    'order'          => 'DESC'
);
$query = new WP_Query($args);
?>

<section id="featured-posts" class="featured-posts">
    <div class="container">
        <!-- Section Heading -->
        <div class="section-heading text-center">
            <?php if (!empty($section_title)) : ?>
                <h2><?php echo esc_html($section_title); ?></h2>
            <?php endif; ?>
        </div>

        <div class="row">
            <?php while ($query->have_posts()) : $query->the_post(); ?>
                <div class="col-lg-4 col-md-6 col-sm-12">
                    <div class="post-box">
                        <?php if (has_post_thumbnail()) : ?>
                            <div class="post-thumbnail">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_post_thumbnail('large'); ?>
                                    <div class="overlay">
                                        <span class="icon">
                                            <i class="fas fa-arrow-right"></i>
                                        </span>
                                    </div>
                                </a>
                            </div>
                        <?php endif; ?>

                        <div class="post-content">
                            <?php if ($show_meta) : ?>
                                <div class="post-meta">
                                    <span><?php echo esc_html(get_the_date()); ?></span> | 
                                    <span><?php echo esc_html(get_the_author()); ?></span>
                                </div>
                            <?php endif; ?>

                            <h3 class="post-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h3>
                        </div>
                    </div>
                </div>
            <?php endwhile; wp_reset_postdata(); ?>
        </div>
    </div>
</section>
