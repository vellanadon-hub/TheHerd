<?php
/**
 * Home Section 1 Template
 *
 * @package Mono Portfolio
 */

$hero_welcome = get_theme_mod('mono_portfolio_hero_welcome', "WELCOME TO MY WORLD");
$hero_title = get_theme_mod('mono_portfolio_hero_title', "Hey, I'm A UX/UI Product Designer.");
$hero_subtitle = get_theme_mod('mono_portfolio_hero_subtitle', "I create stunning and functional designs for your business.");
$hire_me_text = get_theme_mod('mono_portfolio_hire_me_text', "Hire Me Now");
$hire_me_url = get_theme_mod('mono_portfolio_hire_me_url', "#");
$chat_text = get_theme_mod('mono_portfolio_chat_text', "Let's Chat");
$chat_url = get_theme_mod('mono_portfolio_chat_url', "#");
$hero_image = get_theme_mod('mono_portfolio_hero_image');

?>

<section id="hero-section" class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Hero Content -->
            <div class="col-md-8 col-lg-7 text-center text-md-start">
                <span class="hero-subheading d-block"><?php echo esc_html($hero_welcome); ?></span>
                <h1 class="hero-title"><?php echo esc_html($hero_title); ?></h1>
                <p class="hero-subtitle"><?php echo esc_html($hero_subtitle); ?></p>
                <div class="d-flex gap-3 justify-content-center justify-content-md-start mt-4">
                    <a href="<?php echo esc_url($hire_me_url); ?>" class="btn btn-primary"><?php echo esc_html($hire_me_text); ?></a>
                    <a href="<?php echo esc_url($chat_url); ?>" class="btn btn-outline-light"><i class="fas fa-comments"></i> <?php echo esc_html($chat_text); ?></a>
                </div>
            </div>
            <!-- Hero Image -->
            <div class="col-md-4 col-lg-5 text-center">
                <img src="<?php echo esc_url($hero_image); ?>" class="img-fluid rounded" alt="Profile Image">
            </div>
        </div>
    </div>
</section>
