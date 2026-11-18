<?php

/**
 * Title: Latest Blog
 * Slug: pixel-personal-portfolio/latest-blog
 */
?>
<!-- wp:group {"metadata":{"name":"blog"},"align":"full","className":"pixel-starter-content-section","style":{"spacing":{"padding":{"top":"50px","bottom":"50px","right":"20px","left":"20px"},"blockGap":"0px","margin":{"top":"0px","bottom":"0px"}},"color":{"background":"#f9f9f9"}},"layout":{"type":"constrained"},"anchor":"blog"} -->
<div class="wp-block-group alignfull pixel-starter-content-section has-background" id="blog" style="background-color:#f9f9f9;margin-top:0px;margin-bottom:0px;padding-top:50px;padding-right:20px;padding-bottom:50px;padding-left:20px"><!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"40","left":"40"}}}} -->
<div class="wp-block-columns alignwide"><!-- wp:column {"verticalAlignment":"center","width":"","style":{"spacing":{"blockGap":"20px","padding":{"bottom":"20px"}}},"layout":{"type":"default"}} -->
<div class="wp-block-column is-vertically-aligned-center" style="padding-bottom:20px"><!-- wp:heading {"style":{"elements":{"link":{"color":{"text":"var:preset|color|pixel-color-6"}}},"typography":{"textAlign":"center","fontSize":"33px"}},"textColor":"pixel-color-6"} -->
<h2 class="wp-block-heading has-text-align-center has-pixel-color-6-color has-text-color has-link-color" style="font-size:33px"><?php esc_html_e('Explore Our Blog','pixel-personal-portfolio'); ?></h2>
<!-- /wp:heading -->

<!-- wp:group {"style":{"spacing":{"padding":{"right":"0","left":"0","top":"0","bottom":"0"},"blockGap":"0","margin":{"top":"var:preset|spacing|40","bottom":"var:preset|spacing|40"}}},"layout":{"type":"flex","flexWrap":"nowrap","justifyContent":"center"}} -->
<div class="wp-block-group" style="margin-top:var(--wp--preset--spacing--40);margin-bottom:var(--wp--preset--spacing--40);padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:separator {"className":"is-style-default","style":{"spacing":{"margin":{"top":"0","bottom":"0"}},"layout":{"selfStretch":"fit","flexSize":null}},"backgroundColor":"primary"} -->
<hr class="wp-block-separator has-text-color has-primary-color has-alpha-channel-opacity has-primary-background-color has-background is-style-default" style="margin-top:0;margin-bottom:0"/>
<!-- /wp:separator --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns {"align":"wide","style":{"spacing":{"blockGap":{"top":"2em","left":"2em"},"margin":{"top":"10px","bottom":"10px"}}}} -->
<div class="wp-block-columns alignwide" style="margin-top:10px;margin-bottom:10px"><!-- wp:column {"layout":{"type":"default"}} -->
<div class="wp-block-column"><!-- wp:query {"queryId":11,"query":{"perPage":6,"pages":0,"offset":0,"postType":"post","order":"desc","orderBy":"date","author":"","search":"","exclude":[],"sticky":"exclude","inherit":false,"excludeCurrent":null},"metadata":{"categories":["posts"],"patternName":"core/query-grid-posts","name":"Grid"}} -->
<div class="wp-block-query"><!-- wp:post-template {"className":"latest-blog-container","style":{"spacing":{"blockGap":"30px"}},"layout":{"type":"grid","columnCount":3}} -->
<!-- wp:group {"style":{"spacing":{"padding":{"top":"0","right":"0","bottom":"0","left":"0"},"blockGap":"var:preset|spacing|20"},"border":{"width":"0px","style":"none","radius":"20px"}},"layout":{"type":"constrained","justifyContent":"left"}} -->
<div class="wp-block-group" style="border-style:none;border-width:0px;border-radius:20px;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:group {"style":{"spacing":{"padding":{"top":"0","bottom":"0","left":"0","right":"0"}},"color":{"background":"#c4c4c4"},"css":"min-height: 300px;"},"layout":{"type":"constrained"}} -->
<div class="wp-block-group has-custom-css has-background" style="background-color:#c4c4c4;padding-top:0;padding-right:0;padding-bottom:0;padding-left:0"><!-- wp:post-featured-image {"isLink":true,"style":{"border":{"radius":{"topLeft":"20px","topRight":"20px"}},"spacing":{"margin":{"right":"0","left":"0","top":"0","bottom":"0"},"padding":{"top":"0","bottom":"0"}},"css":"width:100%"}} /--></div>
<!-- /wp:group -->

<!-- wp:post-title {"isLink":true,"style":{"typography":{"fontSize":"20px","fontStyle":"normal","fontWeight":"400"},"elements":{"link":{"color":{"text":"var:preset|color|primary"},":hover":{"color":{"text":"var:preset|color|pixel-color-1"}}}},"spacing":{"padding":{"right":"var:preset|spacing|50","left":"var:preset|spacing|50","top":"var:preset|spacing|50","bottom":"0"},"margin":{"right":"0","left":"0","top":"0","bottom":"0"}}},"textColor":"primary"} /-->

<!-- wp:post-date {"metadata":{"bindings":{"datetime":{"source":"core/post-data","args":{"field":"date"}}}},"style":{"elements":{"link":{"color":{"text":"#1212145e"}}},"typography":{"fontSize":"14px","fontStyle":"normal","fontWeight":"500"},"color":{"text":"#1212145e"},"spacing":{"padding":{"left":"var:preset|spacing|50","bottom":"var:preset|spacing|20","top":"0"},"margin":{"top":"var:preset|spacing|30"}}}} /-->

<!-- wp:post-excerpt {"moreText":"Read more","excerptLength":17,"style":{"elements":{"link":{"color":{"text":"var:preset|color|pixel-color-1"}}},"spacing":{"padding":{"left":"var:preset|spacing|50","bottom":"var:preset|spacing|50","top":"0"},"margin":{"top":"var:preset|spacing|20","bottom":"var:preset|spacing|20"}}}} /--></div>
<!-- /wp:group -->
<!-- /wp:post-template --></div>
<!-- /wp:query --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></div>
<!-- /wp:group -->