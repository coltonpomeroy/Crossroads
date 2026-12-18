<?php
/**
 * Title: Footer
 * Slug: crossroads-commons/footer
 * Categories: crossroads
 * Block Types: core/template-part/footer
 */
$logo_white = esc_url( get_theme_file_uri( 'assets/images/logos/cc-logo-horizontal-white.svg' ) );
?>
<!-- wp:html -->
<footer class="site-footer">
  <div class="footer-stripe">
    <span style="background: var(--sky-blue)"></span>
    <span style="background: var(--yellow)"></span>
    <span style="background: var(--magenta)"></span>
    <span style="background: var(--orange)"></span>
    <span style="background: var(--white)"></span>
  </div>
  <div class="footer-grid">
    <div class="footer-brand">
      <img src="<?php echo $logo_white; ?>" alt="Crossroads Commons">
      <p>Reimagining South OKC — a place shaped by the love of God for the flourishing of children and families.</p>
    </div>
    <div class="footer-col">
      <h4>Explore</h4>
      <a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About</a>
      <a href="<?php echo esc_url( home_url( '/media/' ) ); ?>">Media Coverage</a>
      <a href="<?php echo esc_url( home_url( '/blog/' ) ); ?>">Blog</a>
    </div>
    <div class="footer-col">
      <h4>Connect</h4>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Contact / Inquire</a>
      <a href="#">Instagram</a>
      <a href="#">Facebook</a>
    </div>
    <div class="footer-col">
      <h4>Visit</h4>
      <div class="visit-location">
        <span class="material-symbols-outlined">location_on</span>
        <span>Get Directions</span>
      </div>
    </div>
  </div>
  <div class="footer-newsletter">
    <div class="footer-newsletter-intro">
      <h4>Newsletter</h4>
      <p>Get updates from Crossroads Commons.</p>
    </div>
    <form class="footer-newsletter-form" action="https://crossroadscommons.us16.list-manage.com/subscribe/post?u=28469471a5da4b7d5c1347ec2&amp;id=fe58983dc8&amp;f_id=007717e0f0" method="post" target="_blank">
      <div class="footer-newsletter-fields">
        <div class="footer-newsletter-field">
          <label for="cc-newsletter-fname">First name</label>
          <input type="text" name="FNAME" id="cc-newsletter-fname" autocomplete="given-name" value="">
        </div>
        <div class="footer-newsletter-field">
          <label for="cc-newsletter-lname">Last name</label>
          <input type="text" name="LNAME" id="cc-newsletter-lname" autocomplete="family-name" value="">
        </div>
        <div class="footer-newsletter-field footer-newsletter-field-email">
          <label for="cc-newsletter-email">Email address <span class="footer-newsletter-required" aria-hidden="true">*</span></label>
          <input type="email" name="EMAIL" id="cc-newsletter-email" autocomplete="email" required aria-required="true" value="">
        </div>
        <button type="submit" name="subscribe" value="Subscribe" class="footer-newsletter-submit">Subscribe</button>
      </div>
      <div class="footer-newsletter-trap" aria-hidden="true" style="position: absolute; left: -5000px;"><input type="text" name="b_28469471a5da4b7d5c1347ec2_fe58983dc8" tabindex="-1" value="" autocomplete="off"></div>
    </form>
  </div>
  <div class="footer-bottom">
    &copy; <?php echo date( 'Y' ); ?> Crossroads Commons. All rights reserved.
  </div>
</footer>
<!-- /wp:html -->
