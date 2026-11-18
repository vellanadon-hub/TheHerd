<?php

// about theme info
add_action( 'admin_menu', 'mono_portfolio_gettingstarted_page' );
function mono_portfolio_gettingstarted_page() {      
    add_theme_page( esc_html__('Mono Portfolio', 'mono-portfolio'), esc_html__('All About Mono Portfolio', 'mono-portfolio'), 'edit_theme_options', 'mono_portfolio_mainpage', 'mono_portfolio_main_content');   
}

// Add a Custom CSS file to WP Admin Area
function mono_portfolio_admin_page_theme_style() {
   wp_enqueue_style('mono-portfolio-custom-admin-style', esc_url(get_template_directory_uri()) . '/inc/getstarted/getstarted.css');
}
add_action('admin_enqueue_scripts', 'mono_portfolio_admin_page_theme_style');


function mono_portfolio_discount_notice() {
    global $pagenow;
    if ( is_admin() && ('themes.php' == $pagenow) && isset( $_GET['activated'] ) ) { ?>
        <div class="notice getting_started">
            <div class="notice-content">
                <p><?php esc_html_e( '🎉 Thank You For Choosing CA WP Themes!', 'mono-portfolio' ); ?></p>
                
                <h2><?php esc_html_e( '🚀 Get Started with Your Free Theme!', 'mono-portfolio' ); ?></h2>
                
                <p><?php esc_html_e( "Here are some useful links to help you set up your theme quickly:", 'mono-portfolio' ); ?></p>
                
                <div class="info-link">
                    <a href="<?php echo esc_url( 'https://cawpthemes.com/mono-portfolio-free-wordpress-theme/' ); ?>" target="_blank">
                        <?php esc_html_e( '🎨 View Free Theme Details', 'mono-portfolio' ); ?>
                    </a>
                </div>
                
                <div class="info-link">
                    <a href="<?php echo esc_url( 'https://cawpthemes.com/docs/mono-portfolio-free-theme-documentation/' ); ?>" target="_blank">
                        <?php esc_html_e( '📖 Read Theme Documentation', 'mono-portfolio' ); ?>
                    </a>
                </div>

                <h2><?php esc_html_e( '🔥 Upgrade to Pro for More Amazing Features!', 'mono-portfolio' ); ?></h2>
                
                <p><?php esc_html_e( "Unlock the full potential of your website with our premium version! 🚀", 'mono-portfolio' ); ?></p>
                
                <div class="info-link">
                   <a href="<?php echo esc_url( 'https://cawpthemes.com/docs/premium-theme-and-plugin-download/' ); ?>" target="_blank">
                        <?php esc_html_e( '📖 Pro Documentation', 'mono-portfolio' ); ?>
                    </a>
                </div>

                <div class="info-link">
                    <a href="<?php echo esc_url( MONO_PORTFOLIO_PRO_URL ); ?>" target="_blank">
                        <?php esc_html_e( '🚀 Upgrade to Pro', 'mono-portfolio' ); ?>
                    </a>
                </div>

                <div class="info-link">
                    <a href="<?php echo esc_url( MONO_PORTFOLIO_PRO_DEMO ); ?>" target="_blank">
                        <?php esc_html_e( '✨ Premium Demo', 'mono-portfolio' ); ?>
                    </a>
                </div>

                <h2><?php esc_html_e( '🔥 Limited Time Offer – Flat 15% OFF on Pro Themes!', 'mono-portfolio' ); ?></h2>
                
                <p><?php esc_html_e( "Upgrade today and get 15% off! Don't miss this exclusive deal! 💰", 'mono-portfolio' ); ?></p>
                
                <ul class="discount-benefits">
                    <li>✅ <?php esc_html_e('SEO Optimized & Speed Fast 🚀', 'mono-portfolio'); ?></li>
                    <li>✅ <?php esc_html_e('Fully Responsive & Mobile-Friendly 📱', 'mono-portfolio'); ?></li>
                    <li>✅ <?php esc_html_e('Customizer Support for Easy Customization 🎨', 'mono-portfolio'); ?></li>
                    <li>✅ <?php esc_html_e('Premium Features & Regular Updates 🔥', 'mono-portfolio'); ?></li>
                </ul>
                
                <p class="discount-code">
                    <?php esc_html_e('👉 Use Code:', 'mono-portfolio'); ?> 
                    <span>SAVE15</span> 
                    <?php esc_html_e(' at Checkout', 'mono-portfolio'); ?>
                </p>
                
                <div class="info-link">
                    <a href="<?php echo esc_url( MONO_PORTFOLIO_PRO_URL ); ?>" target="_blank">
                        <?php esc_html_e( '🛒 Shop Now', 'mono-portfolio' ); ?>
                    </a>
                </div>

                <p class="offer-expiry"><?php esc_html_e('📅 Hurry! Offer ends soon.', 'mono-portfolio' ); ?></p>
            </div>
        </div>
    <?php }
}

add_action( 'admin_notices', 'mono_portfolio_discount_notice' );


// About Theme Info
function mono_portfolio_main_content() { 

    // Custom function about theme customizer

    $return = add_query_arg( array()) ;
    $theme = wp_get_theme( 'mono-portfolio' );
?>

<div class="theme-discount-banner">
    <h2><?php esc_html_e('🚀 Limited Time Offer – Flat 15% OFF on All Premium WordPress Themes! 🎉', 'mono-portfolio'); ?></h2>
    <p><?php esc_html_e('Upgrade your website with our stunning, high-performance WordPress themes at an exclusive 15% discount! 💰✨', 'mono-portfolio'); ?></p>
    
    <ul class="discount-benefits">
        <li>✅ <?php esc_html_e('SEO Optimized & Speed Fast 🚀', 'mono-portfolio'); ?></li>
        <li>✅ <?php esc_html_e('Fully Responsive & Mobile-Friendly 📱', 'mono-portfolio'); ?></li>
        <li>✅ <?php esc_html_e('Customizer Support for Easy Customization 🎨', 'mono-portfolio'); ?></li>
        <li>✅ <?php esc_html_e('Premium Features & Regular Updates 🔥', 'mono-portfolio'); ?></li>
    </ul>
    
    <p class="discount-code"><?php esc_html_e('👉 Use Code: ', 'mono-portfolio'); ?> <span>SAVE15</span> <?php esc_html_e(' at Checkout', 'mono-portfolio'); ?></p>
    
    <a href="https://cawpthemes.com/mono-portfolio-premium-wordpress-theme/" class="cta-button"><?php esc_html_e('Shop Now 🚀', 'mono-portfolio'); ?></a>
    
    <p class="offer-expiry"><?php esc_html_e('📅 Hurry! Offer ends soon.', 'mono-portfolio'); ?></p>
</div>

<div class="admin-main-box">
    <div class="admin-left-box">
        <h2><?php esc_html_e('Welcome to Mono Portfolio Theme', 'mono-portfolio'); ?> <span class="version"><?php $theme_info = wp_get_theme();
echo $theme_info->get( 'Version' );?></span></h2>
        <p><?php esc_html_e('CA WP Themes is a premium WordPress theme development company that provides high-quality themes for various types of websites. They specialize in creating themes for businesses, eCommerce, portfolios, blogs, and many more. Their themes are easy to use and customize, making them perfect for those who want to create a professional-looking website without any coding skills.', 'mono-portfolio'); ?></p>
        <p><?php esc_html_e('CA WP Themes offers a wide range of themes that are designed to be responsive and compatible with the latest versions of WordPress. Our themes are also SEO optimized, ensuring that your website will rank well on search engines. They come with a variety of features such as customizable widgets, social media integration, and custom page templates.', 'mono-portfolio'); ?></p>
        <p><?php esc_html_e('One of the unique things about CA WP Themes is their focus on providing excellent customer support. They have a dedicated team of support staff who are available 24/7 to help customers with any issues they may encounter. Their support team is knowledgeable and friendly, ensuring that customers receive the best possible experience.', 'mono-portfolio'); ?></p>
    </div>
    <div class="admin-right-box">
        <div class="admin_text-btn">
            <h4><?php esc_html_e('Buy Mono Portfolio Premium Theme', 'mono-portfolio'); ?></h4>
            <p><?php esc_html_e('Now the Premium Version is only at $39.99 with Lifetime Access!Grab the deal now!', 'mono-portfolio'); ?></p>
            <div class="info-link">
                <a href="<?php echo esc_url( MONO_PORTFOLIO_PRO_URL ); ?>" target="_blank" class="button button-primary"> <?php esc_html_e('Upgrade to Pro', 'mono-portfolio'); ?></a>
            </div>
        </div>
        <hr>
        <div class="admin_text-btn">
            <h4><?php esc_html_e('Premium Theme Demo', 'mono-portfolio'); ?></h4>
            <div class="info-link">
                <a href="<?php echo esc_url( MONO_PORTFOLIO_PRO_DEMO ); ?>" target="_blank" class="button button-primary"> <?php esc_html_e('Demo', 'mono-portfolio'); ?></a>
            </div>
        </div>
        <hr>
        <div class="admin_text-btn">
            <h4><?php esc_html_e('Need Support? / Contact Us', 'mono-portfolio'); ?></h4>
            <div class="info-link">
                <a href="<?php echo esc_url( MONO_PORTFOLIO_PRO_SUPPORT ); ?>" target="_blank" class="button button-primary"> <?php esc_html_e('Contact Us', 'mono-portfolio'); ?></a>
            </div>
        </div>
        <hr>
        <div class="admin_text-btn">
            <h4><?php esc_html_e('Documentation', 'mono-portfolio'); ?></h4>
            <div class="info-link">
                <a href="<?php echo esc_url( MONO_PORTFOLIO_PRO_DOCUMENTATION ); ?>" target="_blank" class="button button-primary"> <?php esc_html_e('Docs', 'mono-portfolio'); ?></a>
            </div>
        </div>
        <hr>
        <div class="admin_text-btn">
            <h4><?php esc_html_e('Free Theme', 'mono-portfolio'); ?></h4>
            <div class="info-link">
                <a href="<?php echo esc_url( MONO_PORTFOLIO_FREE_URL ); ?>" target="_blank" class="button button-primary"> <?php esc_html_e('Demo', 'mono-portfolio'); ?></a>
            </div>
        </div>

    </div>
</div>

<?php } ?>