<?php
/**
 * Add custom settings and controls to the WordPress Customizer
 */


//----------- Code to add the Upgrade to Pro button in the Customizer ----------

function mono_portfolio_customize_register_btn( $wp_customize ) {
    $wp_customize->get_setting( 'blogname' )->transport         = 'postMessage';
    $wp_customize->get_setting( 'blogdescription' )->transport  = 'postMessage';
    $wp_customize->get_setting( 'header_textcolor' )->transport = 'postMessage';

    include get_template_directory() . '/inc/customizer-button/upsell-section.php';

    if ( isset( $wp_customize->selective_refresh ) ) {
        $wp_customize->selective_refresh->add_partial( 'blogname', array(
            'selector'        => '.site-title a',
            'render_callback' => 'mono_portfolio_customize_partial_blogname',
        ) );
        $wp_customize->selective_refresh->add_partial( 'blogdescription', array(
            'selector'        => '.site-description',
            'render_callback' => 'mono_portfolio_customize_partial_blogdescription',
        ) );
    }

    $wp_customize->register_section_type( 'mono_portfolio_Customize_Upsell_Section' );

    // Register section.
    $wp_customize->add_section(
        new mono_portfolio_Customize_Upsell_Section(
            $wp_customize,
            'theme_upsell',
            array(
                'title'    => esc_html__( 'Mono Portfolio Pro', 'mono-portfolio' ),
                'pro_text' => esc_html__( 'Upgrade To Pro', 'mono-portfolio' ),
                'pro_url'  => 'https://cawpthemes.com/mono-portfolio-premium-wordpress-theme/',
                'priority' => 1,
            )
        )
    );
}
add_action( 'customize_register', 'mono_portfolio_customize_register_btn' );

/**
 * Render the site title for the selective refresh partial.
 *
 * @return void
 */
function mono_portfolio_customize_partial_blogname() {
    bloginfo( 'name' );
}

/**
 * Render the site tagline for the selective refresh partial.
 *
 * @return void
 */
function mono_portfolio_customize_partial_blogdescription() {
    bloginfo( 'description' );
}

/**
 * Binds JS handlers to make Theme Customizer preview reload changes asynchronously.
 */
function mono_portfolio_customize_preview_js() {
    wp_enqueue_script( 'mono-portfolio-customizer', get_template_directory_uri() . '/inc/customizer-button/customizer.js', array( 'customize-preview' ), '20151215', true );
}
add_action( 'customize_preview_init', 'mono_portfolio_customize_preview_js' );

/**
 * Customizer control scripts and styles.
 *
 * @since 1.0.0
 */
function mono_portfolio_customizer_control_scripts() {

    wp_enqueue_style( 'mono-portfolio-customize-controls', get_template_directory_uri() . '/inc/customizer-button/customize-controls.css', '', '1.0.0' );

    wp_enqueue_script( 'mono-portfolio-customize-controls', get_template_directory_uri() . '/inc/customizer-button/customize-controls.js', array( 'customize-controls' ), '1.0.0', true );
}
add_action( 'customize_controls_enqueue_scripts', 'mono_portfolio_customizer_control_scripts', 0 );


//------Code to add the Upgrade to Pro button in the Customizer End----------


//------------------Theme Information--------------------

function mono_portfolio_customize_register( $wp_customize ) {



      // Add a custom setting for the Site Identity color
  $wp_customize->add_setting( 'mono_portfolio_site_identity_color', array(
    'default' => '#000',
    'sanitize_callback' => 'sanitize_hex_color',
  ) );

  // Add a custom control for the primary color
  $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'mono_portfolio_site_identity_color', array(
    'label' => __( 'Site Identity Color', 'mono-portfolio' ),
    'section' => 'title_tagline',
    'settings' => 'mono_portfolio_site_identity_color',
  ) ) );


  // Add a custom setting for the Site Identity color
  $wp_customize->add_setting( 'mono_portfolio_site_identity_tagline_color', array(
    'default' => '#000',
    'sanitize_callback' => 'sanitize_hex_color',
  ) );

  // Add a custom control for the primary color
  $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'mono_portfolio_site_identity_tagline_color', array(
    'label' => __( 'Tagline Color', 'mono-portfolio' ),
    'section' => 'title_tagline',
    'settings' => 'mono_portfolio_site_identity_tagline_color',
  ) ) );

//------------------Site Identity Ends---------------------

  
  // Add a custom setting for the primary color
  $wp_customize->add_setting( 'mono_portfolio_primary_color', array(
    'default' => '#1f3044',
    'sanitize_callback' => 'sanitize_hex_color',
  ) );

  // Add a custom control for the primary color
  $wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'mono_portfolio_primary_color', array(
    'label' => __( 'Primary Color', 'mono-portfolio' ),
    'section' => 'colors',
    'settings' => 'mono_portfolio_primary_color',
  ) ) );

  //-----------------------------------Home Front Page-------------------------------

  $wp_customize->add_panel( 'mono_portfolio_panel', array(
    'title'    => __( 'Front Page Settings', 'mono-portfolio' ),
    'priority' => 6,
  ) );


  //-------------------------------------Banner Image Section--------------

 // Hero Section
    $wp_customize->add_section('mono_portfolio_hero_section', array(
        'title'       => __('Hero Section', 'mono-portfolio'),
        'panel'       => 'mono_portfolio_panel', 
    ));

    // Hero Title
    $wp_customize->add_setting('mono_portfolio_hero_title', array(
        'default'           => "Hey, I'm A UX/UI Product Designer.",
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('mono_portfolio_hero_title', array(
        'label'    => __('Hero Title', 'mono-portfolio'),
        'section'  => 'mono_portfolio_hero_section',
        'type'     => 'text',
    ));

    // Hero Subtitle
    $wp_customize->add_setting('mono_portfolio_hero_subtitle', array(
        'default'           => "I create stunning and functional designs for your business.",
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('mono_portfolio_hero_subtitle', array(
        'label'    => __('Hero Subtitle', 'mono-portfolio'),
        'section'  => 'mono_portfolio_hero_section',
        'type'     => 'text',
    ));

    // Welcome Text
    $wp_customize->add_setting('mono_portfolio_hero_welcome', array(
        'default'           => "WELCOME TO MY WORLD",
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('mono_portfolio_hero_welcome', array(
        'label'    => __('Hero Welcome Text', 'mono-portfolio'),
        'section'  => 'mono_portfolio_hero_section',
        'type'     => 'text',
    ));

    // Hire Me Button Text
    $wp_customize->add_setting('mono_portfolio_hire_me_text', array(
        'default'           => "Hire Me Now",
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('mono_portfolio_hire_me_text', array(
        'label'    => __('Hire Me Button Text', 'mono-portfolio'),
        'section'  => 'mono_portfolio_hero_section',
        'type'     => 'text',
    ));

    // Hire Me Button URL
    $wp_customize->add_setting('mono_portfolio_hire_me_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('mono_portfolio_hire_me_url', array(
        'label'    => __('Hire Me Button URL', 'mono-portfolio'),
        'section'  => 'mono_portfolio_hero_section',
        'type'     => 'url',
    ));

    // Chat Button Text
    $wp_customize->add_setting('mono_portfolio_chat_text', array(
        'default'           => "Let's Chat",
        'sanitize_callback' => 'sanitize_text_field',
    ));
    $wp_customize->add_control('mono_portfolio_chat_text', array(
        'label'    => __('Chat Button Text', 'mono-portfolio'),
        'section'  => 'mono_portfolio_hero_section',
        'type'     => 'text',
    ));

    // Chat Button URL
    $wp_customize->add_setting('mono_portfolio_chat_url', array(
        'default'           => '#',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control('mono_portfolio_chat_url', array(
        'label'    => __('Chat Button URL', 'mono-portfolio'),
        'section'  => 'mono_portfolio_hero_section',
        'type'     => 'url',
    ));

    // Hero Image
    $wp_customize->add_setting('mono_portfolio_hero_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));
    $wp_customize->add_control(new WP_Customize_Image_Control($wp_customize, 'mono_portfolio_hero_image', array(
        'label'    => __('Hero Image', 'mono-portfolio'),
        'section'  => 'mono_portfolio_hero_section',
    )));

// -------------------About Us-----------

   // About Me Section
    $wp_customize->add_section('mono_portfolio_about_section', array(
        'title'    => __('About Me', 'mono-portfolio'),
        'panel'    => 'mono_portfolio_panel',
    ));

    // Enable/Disable About Me Section
    $wp_customize->add_setting('mono_portfolio_about_enable', array(
        'default'           => 'Enable',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('mono_portfolio_about_enable', array(
        'label'   => __('Enable About Me Section', 'mono-portfolio'),
        'section' => 'mono_portfolio_about_section',
        'type'    => 'radio',
        'choices' => array(
            'Enable'  => __('Enable', 'mono-portfolio'),
            'Disable' => __('Disable', 'mono-portfolio'),
        ),
    ));

    // About Me Title
    $wp_customize->add_setting('mono_portfolio_about_title', array(
        'default'           => "About Me",
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('mono_portfolio_about_title', array(
        'label'   => __('Section Title', 'mono-portfolio'),
        'section' => 'mono_portfolio_about_section',
        'type'    => 'text',
    ));

    // About Me Description
    $wp_customize->add_setting('mono_portfolio_about_description', array(
        'default'           => "I'm a UX/UI Designer passionate about crafting seamless digital experiences.",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('mono_portfolio_about_description', array(
        'label'   => __('Short Description', 'mono-portfolio'),
        'section' => 'mono_portfolio_about_section',
        'type'    => 'textarea',
    ));

    // About Me Profile Image
    $wp_customize->add_setting('mono_portfolio_about_image', array(
        'default'           => '',
        'sanitize_callback' => 'esc_url_raw',
    ));

    $wp_customize->add_control(
        new WP_Customize_Image_Control(
            $wp_customize,
            'mono_portfolio_about_image',
            array(
                'label'    => __('Profile Image', 'mono-portfolio'),
                'section'  => 'mono_portfolio_about_section',
                'settings' => 'mono_portfolio_about_image',
            )
        )
    );

    // Additional Content Fields
    $wp_customize->add_setting('mono_portfolio_about_experience', array(
        'default'           => "10+ Years of Experience",
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('mono_portfolio_about_experience', array(
        'label'   => __('Experience', 'mono-portfolio'),
        'section' => 'mono_portfolio_about_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('mono_portfolio_about_clients', array(
        'default'           => "Worked with 200+ Clients",
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control('mono_portfolio_about_clients', array(
        'label'   => __('Clients', 'mono-portfolio'),
        'section' => 'mono_portfolio_about_section',
        'type'    => 'text',
    ));

    $wp_customize->add_setting('mono_portfolio_about_skills', array(
        'default'           => "UI/UX Design, Branding, Web Development",
        'sanitize_callback' => 'sanitize_textarea_field',
    ));

    $wp_customize->add_control('mono_portfolio_about_skills', array(
        'label'   => __('Skills', 'mono-portfolio'),
        'section' => 'mono_portfolio_about_section',
        'type'    => 'textarea',
    ));

  //-------------Section One (Featured Post)-------------------

  $wp_customize->add_section( 'mono_portfolio_section1', array(
        'title'    => __( 'Latest Post', 'mono-portfolio' ),
        'panel'    => 'mono_portfolio_panel',
    ) );


  //-----------------Enable Option Section One-------------

  $wp_customize->add_setting('mono_portfolio_section1_enable',array(
      'default' => 'Enable',
      'sanitize_callback' => 'mono_portfolio_sanitize_choices'
  ));
  $wp_customize->add_control('mono_portfolio_section1_enable',array(
        'type' => 'radio',
        'label' => __('Do you want this section', 'mono-portfolio'),
        'section' => 'mono_portfolio_section1',
        'choices' => array(
            'Enable' => __('Enable', 'mono-portfolio'),
            'Disable' => __('Disable', 'mono-portfolio')
  )));

    //--------------Section One Title-----------------------

    $wp_customize->add_setting('mono_portfolio_section1_title',array(
      'default' => '',
      'sanitize_callback' => 'sanitize_text_field'
    )
  );
  $wp_customize->add_control('mono_portfolio_section1_title',array(
      'label' => __('Section Title','mono-portfolio'),
      'section' => 'mono_portfolio_section1',
      'setting' => 'mono_portfolio_section1_title',
      'type'    => 'text'
    )
  ); 

  //-----------Category------------

  $categories = get_categories();
  $cats = array();
  $i = 0;
  foreach($categories as $category){
    if($i==0){
      $default = $category->name;
      $i++;
    }
    $cats[$category->name] = $category->name;
  }

  $wp_customize->add_setting('mono_portfolio_section1_category',array(
  'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('mono_portfolio_section1_category',array(
    'type'    => 'select',
    'choices' => $cats,
    'label' => __('Select Category to Display Post','mono-portfolio'),
    'section' => 'mono_portfolio_section1',
    'sanitize_callback' => 'sanitize_text_field',
  ));



    $wp_customize->add_setting('mono_portfolio_section1_category_number_of_posts_setting',array(
    'default' => '6',
    'sanitize_callback' => 'sanitize_text_field'
  ));
  $wp_customize->add_control('mono_portfolio_section1_category_number_of_posts_setting',array(
    'label' => __('Number of Posts','mono-portfolio'),
    'section' => 'mono_portfolio_section1',
    'setting' => 'mono_portfolio_section1_category_number_of_posts_setting',
    'type'    => 'number'
  ));


  //------------------------Blog Page Settings--------------------------


  $wp_customize->add_section( 'mono_portfolio_blogpage_settings', array(
        'title'    => __( 'Blog Page Settings', 'mono-portfolio' ),
        'panel'    => 'mono_portfolio_panel',
    ) );

    //--------------Section One Title-----------------------

    $wp_customize->add_setting('mono_portfolio_blogpage_title',array(
      'default' => '',
      'sanitize_callback' => 'sanitize_text_field'
    )
  );
  $wp_customize->add_control('mono_portfolio_blogpage_title',array(
      'label' => __('Blog Page Title','mono-portfolio'),
      'section' => 'mono_portfolio_blogpage_settings',
      'setting' => 'mono_portfolio_blogpage_title',
      'type'    => 'text'
    )
  ); 

  //-----------Category------------

  $categories = get_categories();
  $cats = array();
  $i = 0;
  foreach($categories as $category){
    if($i==0){
      $default = $category->name;
      $i++;
    }
    $cats[$category->name] = $category->name;
  }

  $wp_customize->add_setting('mono_portfolio_blogpage_category',array(
  'sanitize_callback' => 'sanitize_text_field',
  ));
  $wp_customize->add_control('mono_portfolio_blogpage_category',array(
    'type'    => 'select',
    'choices' => $cats,
    'label' => __('Select Category to Display Post on Blog Page','mono-portfolio'),
    'section' => 'mono_portfolio_blogpage_settings',
    'sanitize_callback' => 'sanitize_text_field',
  ));

    $wp_customize->add_setting('mono_portfolioblog_page_category_number_of_posts_setting',array(
    'default' => '18',
    'sanitize_callback' => 'sanitize_text_field'
  ));
  $wp_customize->add_control('mono_portfolioblog_page_category_number_of_posts_setting',array(
    'label' => __('Number of Posts','mono-portfolio'),
    'section' => 'mono_portfolio_blogpage_settings',
    'setting' => 'mono_portfolioblog_page_category_number_of_posts_setting',
    'type'    => 'number'
  )); 



  //-------------------------Footer Settings------------------------------


    $wp_customize->add_section( 'mono_portfolio_footer', array(
        'title'    => __( 'Footer Settings', 'mono-portfolio' ),
        'panel'    => 'mono_portfolio_panel',
    ) );


  // Add a custom setting for the footer text
  $wp_customize->add_setting( 'mono_portfolio_footer_text', array(
    'default' => 'Mono Portfolio WordPress Theme',
    'sanitize_callback' => 'sanitize_text_field',
  ) );

  // Add a custom control for the footer text
  $wp_customize->add_control( 'mono_portfolio_footer_text', array(
    'label' => __( 'Footer Text', 'mono-portfolio' ),
    'section' => 'mono_portfolio_footer',
    'type' => 'text',
  ) );


 //-------------------404 Page-----------

  $wp_customize->add_section( 'mono_portfolio_404page', array(
    'title'    => __( '404 Page Settings', 'mono-portfolio' ),
    'panel'    => 'mono_portfolio_panel',
    ) );


  // Add a custom setting for the footer text
  $wp_customize->add_setting( 'mono_portfolio_404page_title', array(
    'default' => '',
    'sanitize_callback' => 'sanitize_text_field',
  ) );

  // Add a custom control for the footer text
  $wp_customize->add_control( 'mono_portfolio_404page_title', array(
    'label' => __( 'Page Not Found Title', 'mono-portfolio' ),
    'section' => 'mono_portfolio_404page',
    'type' => 'text',
  ) );

  // Add a custom setting for the footer text
  $wp_customize->add_setting( 'mono_portfolio_404page_text', array(
    'default' => '',
    'sanitize_callback' => 'sanitize_text_field',
  ) );

  // Add a custom control for the footer text
  $wp_customize->add_control( 'mono_portfolio_404page_text', array(
    'label' => __( 'Page Not Found Text', 'mono-portfolio' ),
    'section' => 'mono_portfolio_404page',
    'type' => 'text',
  ) );

//------------------------General Settings------------------------------------------

  $wp_customize->add_section( 'mono_portfolio_general', array(
        'title'    => __( 'General Settings', 'mono-portfolio' ),
        'panel'    => 'mono_portfolio_panel',
    ) );

    $wp_customize->add_setting( 'mono_portfolio_post_meta_toggle_switch_control', array(
        'default'   => true,
        'sanitize_callback' => 'sanitize_text_field', // Use a suitable sanitization function based on your needs
        'transport' => 'refresh', // or 'postMessage' for instant preview without page refresh
    ) );

    $wp_customize->add_control( new WP_Customize_Control( $wp_customize, 'mono_portfolio_post_meta_toggle_switch_control', array(
        'label'    => __( 'Display Time/Author', 'mono-portfolio' ),
        'section'  => 'mono_portfolio_general',
        'settings' => 'mono_portfolio_post_meta_toggle_switch_control',
        'type'     => 'checkbox',
    ) ) );

    $wp_customize->add_setting( 'mono_portfolio_post_meta_toggle_switch_control', array(
        'default'   => true,
        'sanitize_callback' => 'sanitize_text_field', // Use a suitable sanitization function based on your needs
        'transport' => 'refresh', // or 'postMessage' for instant preview without page refresh
    ) );

    $wp_customize->add_control( new WP_Customize_Control( $wp_customize, 'mono_portfolio_post_meta_toggle_switch_control', array(
        'label'    => __( 'Display Read More Link', 'mono-portfolio' ),
        'section'  => 'mono_portfolio_general',
        'settings' => 'mono_portfolio_post_meta_toggle_switch_control',
        'type'     => 'checkbox',
    ) ) );


}
add_action( 'customize_register', 'mono_portfolio_customize_register' );



