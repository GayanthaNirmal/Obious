<?php
/**
 * Title: BringChange Landing Page
 * Slug: bringchange/landing-page
 * Categories: bringchange, featured
 * Viewport Width: 1400
 * Description: Full one-page foundation landing page: video hero, mission, stories, center, programs, donate CTA and footer.
 *
 * @package BringChange
 */

$bc_img   = get_theme_file_uri( 'assets/images' );
$bc_video = get_theme_file_uri( 'assets/video/hero.mp4' );
?>
<!-- wp:group {"align":"full","className":"bc-header","layout":{"type":"default"}} -->
<div class="wp-block-group alignfull bc-header"><!-- wp:group {"className":"bc-header__inner","layout":{"type":"flex","flexWrap":"wrap","justifyContent":"space-between"}} -->
<div class="wp-block-group bc-header__inner"><!-- wp:paragraph {"className":"bc-brand"} -->
<p class="bc-brand">Bring Change Home</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-nav"} -->
<p class="bc-nav"><a href="#center">The Center</a> &nbsp;&nbsp; <a href="#programs">Programs</a> &nbsp;&nbsp; <a href="#stories">Stories</a> &nbsp;&nbsp; <a href="#about">About</a> &nbsp;&nbsp; <a href="#donate">Support Us</a></p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"bc-btn-yellow"} -->
<div class="wp-block-button bc-btn-yellow"><a class="wp-block-button__link wp-element-button" href="#donate">Donate</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></div>
<!-- /wp:group --></div>
<!-- /wp:group -->

<!-- wp:cover {"url":"<?php echo esc_url( $bc_video ); ?>","useFeaturedImage":false,"dimRatio":60,"customOverlayColor":"#0b0f1a","isUserOverlayColor":true,"backgroundType":"video","minHeight":100,"minHeightUnit":"vh","align":"full","className":"bc-hero","layout":{"type":"constrained"}} -->
<div class="wp-block-cover alignfull bc-hero" style="min-height:100vh"><span aria-hidden="true" class="wp-block-cover__background has-background-dim-60 has-background-dim" style="background-color:#0b0f1a"></span><video class="wp-block-cover__video-background intrinsic-ignore" autoplay muted loop playsinline src="<?php echo esc_url( $bc_video ); ?>"></video><div class="wp-block-cover__inner-container"><!-- wp:heading {"level":1,"className":"bc-display bc-hero__title"} -->
<h1 class="wp-block-heading bc-display bc-hero__title">Bring change home</h1>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bc-hero__tagline"} -->
<p class="bc-hero__tagline">Let our stories of hope inspire you.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link bc-arrow-link--light"} -->
<p class="bc-arrow-link bc-arrow-link--light"><a href="#stories">Take me there</a></p>
<!-- /wp:paragraph -->

<!-- wp:html -->
<span class="bc-scroll-arrow" aria-hidden="true"><svg width="20" height="20" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="-5 -5 30 30"><path d="M 0 10 H 20 L 10 0 M 20 10 L 10 20" stroke-width="4" stroke-linecap="square" stroke-linejoin="round"></path></svg></span>
<!-- /wp:html --></div></div>
<!-- /wp:cover -->

<!-- wp:group {"tagName":"section","align":"full","className":"bc-section bc-mission","layout":{"type":"constrained"}} -->
<section id="about" class="wp-block-group alignfull bc-section bc-mission"><!-- wp:paragraph {"className":"bc-reveal"} -->
<p class="bc-reveal">Our mission is to inspire, <img class="wp-image-0" style="width: 80px;" src="<?php echo esc_url( $bc_img . '/mission-1.avif' ); ?>" alt=""> empower, <img class="wp-image-0" style="width: 80px;" src="<?php echo esc_url( $bc_img . '/mission-2.avif' ); ?>" alt=""> and connect people to change their world.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#center">About us</a></p>
<!-- /wp:paragraph --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"bc-section bc-stories","layout":{"type":"constrained"}} -->
<section id="stories" class="wp-block-group alignfull bc-section bc-stories"><!-- wp:paragraph {"className":"bc-label bc-label--blue"} -->
<p class="bc-label bc-label--blue">Latest</p>
<!-- /wp:paragraph -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"bc-panel bc-panel--navy bc-serif bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-panel bc-panel--navy bc-serif bc-reveal"><!-- wp:heading -->
<h2 class="wp-block-heading">Inspiration from leaders and communities around the world.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bc-arrow-link bc-arrow-link--light"} -->
<p class="bc-arrow-link bc-arrow-link--light"><a href="#stories">View all stories</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/story-purpose.jpg' ); ?>" alt="<?php esc_attr_e( 'A compass beside a block that reads Purpose', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"bc-label"} -->
<p class="bc-label">Presidential History • Stories</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Five Obama Alum carrying on the legacy of the Affordable Care Act</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Get to know a few Obama alums changing the landscape of health care across the globe.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#stories">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/story-news.jpg' ); ?>" alt="<?php esc_attr_e( 'A vintage typewriter with a page that reads News', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"bc-label"} -->
<p class="bc-label">Stories • Programs</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">The act that improved mental health service for veterans</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Explore the impact of the Clay Hunt SAV Act, a bill signed to help improve mental health care for those who served.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#stories">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/story-highfive.jpg' ); ?>" alt="<?php esc_attr_e( 'Two colleagues celebrating with a high five', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"bc-label"} -->
<p class="bc-label">Community Engagement • Chicago</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">South Side yoga studio fosters wellness and community</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A Hyde Park studio believes wellness is a practice for all. Here's how they're building community.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#stories">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/story-team.jpg' ); ?>" alt="<?php esc_attr_e( 'Two people reviewing charts at a desk', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"bc-label"} -->
<p class="bc-label">Presidential History • The Obama Administration</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">18 Years of Hope: The Evolution of the Obama Legacy</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>A look back at the beginning of President Obama's candidacy as we celebrate the anniversary of the Obama Presidential Center.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#stories">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/story-goals.jpg' ); ?>" alt="<?php esc_attr_e( 'A hand picking a wooden block with a target icon', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"bc-label"} -->
<p class="bc-label">Stories • Community Engagement</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Turning purpose into progress across our communities</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>How everyday changemakers set goals, found partners, and delivered results in their neighborhoods.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#stories">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"bc-section bc-center","layout":{"type":"constrained"}} -->
<section id="center" class="wp-block-group alignfull bc-section bc-center"><!-- wp:paragraph {"className":"bc-label bc-label--blue"} -->
<p class="bc-label bc-label--blue">The Obama Presidential Center</p>
<!-- /wp:paragraph -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:group {"className":"bc-panel bc-panel--navy bc-serif bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-panel bc-panel--navy bc-serif bc-reveal"><!-- wp:heading -->
<h2 class="wp-block-heading">A global center for change.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bc-arrow-link bc-arrow-link--light"} -->
<p class="bc-arrow-link bc-arrow-link--light"><a href="#center">Get a sneak peek</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:paragraph {"className":"bc-reveal","fontSize":"large"} -->
<p class="bc-reveal has-large-font-size">We're building a world-class museum and public gathering space on the South Side of Chicago, where people from across the street or around the globe can come to get inspired, find common ground, and take action.</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:image {"align":"full","sizeSlug":"full","linkDestination":"none","className":"bc-parallax"} -->
<figure class="wp-block-image alignfull size-full bc-parallax"><img src="<?php echo esc_url( $bc_img . '/center-wide.jpg' ); ?>" alt="<?php esc_attr_e( 'Visitors looking over the city from a tall observation deck', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:group {"tagName":"section","align":"full","className":"bc-section","layout":{"type":"constrained"}} -->
<section class="wp-block-group alignfull bc-section"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/center-campus.jpg' ); ?>" alt="<?php esc_attr_e( 'A team collaborating around a large table', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Campus</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>The Obama Presidential Center will feature a world-class museum, public library branch, and gathering spaces.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#center">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/center-building.jpg' ); ?>" alt="<?php esc_attr_e( 'A team of builders planning at a site', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Building the Center</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>See how we're building it: a welcoming, vibrant campus for people to get inspired, find common ground, and take action.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#center">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/center-museum.jpg' ); ?>" alt="<?php esc_attr_e( 'A modern exhibition space', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Museum &amp; Collection</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Scheduled to open in 2026, the Museum will tell the story of the administration — and inspire visitors to change their world.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#center">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group -->

<!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/center-art.avif' ); ?>" alt="<?php esc_attr_e( 'Creative work displayed in a bright space', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Art at the Obama Presidential Center</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Discover how art and open spaces at the Center will stimulate creativity and inspire people to bring change home.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#center">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"bc-panel bc-panel--blue bc-serif bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-panel bc-panel--blue bc-serif bc-reveal"><!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">The Obama Presidential Center's commitment to environmental sustainability</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Explore the Center's environmentally sustainable design, from building materials to our partners.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link bc-arrow-link--light"} -->
<p class="bc-arrow-link bc-arrow-link--light"><a href="#center">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"bc-section bc-programs","layout":{"type":"constrained"}} -->
<section id="programs" class="wp-block-group alignfull bc-section bc-programs"><!-- wp:paragraph {"className":"bc-label bc-label--blue"} -->
<p class="bc-label bc-label--blue">Programs</p>
<!-- /wp:paragraph -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"45%"} -->
<div class="wp-block-column" style="flex-basis:45%"><!-- wp:group {"className":"bc-panel bc-panel--yellow bc-serif bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-panel bc-panel--yellow bc-serif bc-reveal"><!-- wp:heading -->
<h2 class="wp-block-heading">Empowering the next generation of changemakers.</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bc-arrow-link bc-arrow-link--dark"} -->
<p class="bc-arrow-link bc-arrow-link--dark"><a href="#programs">View all programs</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column {"width":"55%"} -->
<div class="wp-block-column" style="flex-basis:55%"><!-- wp:list {"className":"bc-program-list"} -->
<ul class="wp-block-list bc-program-list"><!-- wp:list-item -->
<li>My Brother's Keeper Alliance</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Girls Opportunity Alliance</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Leaders Program</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Scholars Program</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Voyager Scholarship</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Futures Series</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Obama Youth Jobs Corps</li>
<!-- /wp:list-item -->

<!-- wp:list-item -->
<li>Obama Leadership Network</li>
<!-- /wp:list-item --></ul>
<!-- /wp:list --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/program-1.jpg' ); ?>" alt="<?php esc_attr_e( 'A young professional working at a desk', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"bc-label"} -->
<p class="bc-label">MBK Alliance • Youth</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Young leaders from MBK Alliance gain real-world experience at the Final Four</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>How the MBK Alliance provided an unforgettable NCAA Final Four experience in San Antonio, Texas.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#programs">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/program-3.avif' ); ?>" alt="<?php esc_attr_e( 'Community members learning together', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"bc-label"} -->
<p class="bc-label">Scholars • Education</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Obama Scholar empowers women fishers in Fiji through servant leadership</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Discover how one Scholar mentors women fishers in Fiji to preserve marine culture and become community leaders.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#programs">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:group {"className":"bc-card bc-reveal","layout":{"type":"default"}} -->
<div class="wp-block-group bc-card bc-reveal"><!-- wp:image {"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large"><img src="<?php echo esc_url( $bc_img . '/program-2.jpg' ); ?>" alt="<?php esc_attr_e( 'A mentor guiding a group session', 'bringchange' ); ?>"/></figure>
<!-- /wp:image -->

<!-- wp:paragraph {"className":"bc-label"} -->
<p class="bc-label">Girls Opportunity Alliance • Chicago</p>
<!-- /wp:paragraph -->

<!-- wp:heading {"level":3} -->
<h3 class="wp-block-heading">Meet Erin, founder of Black Girls Dance in Chicago</h3>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p>Discover how dance empowers girls on stage, in leadership, and in life.</p>
<!-- /wp:paragraph -->

<!-- wp:paragraph {"className":"bc-arrow-link"} -->
<p class="bc-arrow-link"><a href="#programs">Learn more</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:group --></div>
<!-- /wp:column --></div>
<!-- /wp:columns --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","align":"full","className":"bc-section bc-donate","layout":{"type":"constrained"}} -->
<section id="donate" class="wp-block-group alignfull bc-section bc-donate"><!-- wp:heading {"className":"bc-display bc-reveal"} -->
<h2 class="wp-block-heading bc-display bc-reveal">Donate <img class="wp-image-0" style="width: 120px;" src="<?php echo esc_url( $bc_img . '/program-4.avif' ); ?>" alt=""> today</h2>
<!-- /wp:heading -->

<!-- wp:paragraph {"className":"bc-donate__blurb bc-reveal"} -->
<p class="bc-donate__blurb bc-reveal">We need your help to turn hope into action—to inspire, empower, and connect people to change their world.</p>
<!-- /wp:paragraph -->

<!-- wp:buttons -->
<div class="wp-block-buttons"><!-- wp:button {"className":"bc-btn-white"} -->
<div class="wp-block-button bc-btn-white"><a class="wp-block-button__link wp-element-button" href="#donate">Donate</a></div>
<!-- /wp:button --></div>
<!-- /wp:buttons --></section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"footer","align":"full","className":"bc-section bc-footer","layout":{"type":"constrained"}} -->
<footer class="wp-block-group alignfull bc-section bc-footer"><!-- wp:columns -->
<div class="wp-block-columns"><!-- wp:column {"width":"30%"} -->
<div class="wp-block-column" style="flex-basis:30%"><!-- wp:paragraph {"className":"bc-footer__brand"} -->
<p class="bc-footer__brand">Bring<br>Change<br>Home</p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">The Foundation</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="#about">About</a><br><a href="#about">Our Mission</a><br><a href="#about">Leadership</a><br><a href="#about">Press &amp; Media</a><br><a href="#about">The Obama Administration</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Get Involved</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="#donate">Ways to Give</a><br><a href="#donate">Careers</a><br><a href="#donate">Vendor Information</a><br><a href="#donate">Host an Event</a><br><a href="#donate">Signup for Newsletters</a><br><a href="#donate">FAQ</a><br><a href="#donate">Contact Us</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column -->

<!-- wp:column -->
<div class="wp-block-column"><!-- wp:heading {"level":4} -->
<h4 class="wp-block-heading">Featured</h4>
<!-- /wp:heading -->

<!-- wp:paragraph -->
<p><a href="#about">Annual Reports</a><br><a href="#about">Financial Information</a></p>
<!-- /wp:paragraph --></div>
<!-- /wp:column --></div>
<!-- /wp:columns -->

<!-- wp:paragraph {"className":"bc-footer__legal"} -->
<p class="bc-footer__legal">© 2026 Bring Change Home. All rights reserved. &nbsp;|&nbsp; <a href="#about">Privacy Policy</a> &nbsp;|&nbsp; <a href="#about">Terms of Use</a></p>
<!-- /wp:paragraph --></footer>
<!-- /wp:group -->
