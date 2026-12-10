<?php
/**
 * Title: Hero / Home
 * Slug: tt5-corporate-base/hero-home
 * Categories: banner, featured
 * Keywords: hero, home
 * Viewport Width: 1400
 *
 * SPDX-FileCopyrightText: 2026 kawakamisekkei Inc.
 * SPDX-License-Identifier: GPL-2.0-or-later
 */
?>

<!-- wp:cover {"overlayColor":"surface","textColor":"contrast","align":"full","style":{"spacing":{"padding":{"top":"var:preset|spacing|xxl","bottom":"var:preset|spacing|xxl"}}}} -->
<div
  class="wp-block-cover alignfull has-contrast-color has-text-color"
  style="
    padding-top: var(--wp--preset--spacing--xxl);
    padding-bottom: var(--wp--preset--spacing--xxl);
  "
>
  <span
    aria-hidden="true"
    class="wp-block-cover__background has-surface-background-color has-background-dim-100 has-background-dim"
  ></span>

  <div class="wp-block-cover__inner-container">
    <!-- wp:group {"align":"wide","style":{"spacing":{"blockGap":"var:preset|spacing|md"}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group alignwide">

      <!-- wp:heading {"level":1} -->
      <h1 class="wp-block-heading">見出し</h1>
      <!-- /wp:heading -->

      <!-- wp:paragraph {"fontSize":"large"} -->
      <p class="has-large-font-size">補足テキスト</p>
      <!-- /wp:paragraph -->

    </div>
    <!-- /wp:group -->
  </div>
</div>
<!-- /wp:cover -->