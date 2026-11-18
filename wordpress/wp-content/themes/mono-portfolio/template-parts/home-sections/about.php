<?php
/**
 * Home About Us Section Template
 *
 * @package Mono Portfolio
 */


$mono_portfolio_about_enable = get_theme_mod('mono_portfolio_about_enable', 'Enable');
if ('Disable' == $mono_portfolio_about_enable) {
    return;
}

$about_title = get_theme_mod('mono_portfolio_about_title', "About Me");
$about_description = get_theme_mod('mono_portfolio_about_description', "I'm a UX/UI Designer passionate about crafting seamless digital experiences.");
$about_image = get_theme_mod('mono_portfolio_about_image', get_template_directory_uri() . '/assets/img/about-profile.jpg');
$about_experience = get_theme_mod('mono_portfolio_about_experience', "10+ Years of Experience");
$about_clients = get_theme_mod('mono_portfolio_about_clients', "Worked with 200+ Clients");
$about_skills = get_theme_mod('mono_portfolio_about_skills', "UI/UX Design, Branding, Web Development");
?>

<section id="about-me" class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <!-- Profile Image -->
            <div class="col-md-4 text-center">
                <img src="<?php echo esc_url($about_image); ?>" class="img-fluid" alt="Profile Image">
            </div>
            <!-- About Content -->
            <div class="col-md-8 text-center text-md-start">
                <h2 class="about-title"><?php echo esc_html($about_title); ?></h2>
                <p class="about-description"><?php echo esc_html($about_description); ?></p>
                <div class="about-info">
                    <div class="about-item">
                        <i class="fas fa-briefcase"></i>
                        <span><?php echo esc_html($about_experience); ?></span>
                    </div>
                    <div class="about-item">
                        <i class="fas fa-user-tie"></i>
                        <span><?php echo esc_html($about_clients); ?></span>
                    </div>
                    <div class="about-item">
                        <i class="fas fa-code"></i>
                        <span><?php echo esc_html($about_skills); ?></span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

