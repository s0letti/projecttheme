<?php
$args = $args ?? [];
$is_site_footer = !empty($args['site_footer']);
$footer_data = $is_site_footer ? ($args['footer_data'] ?? null) : null;

if ($is_site_footer) {
  $logo = is_array($footer_data) ? ($footer_data['logo'] ?? null) : null;
  $decoration_images = [
    'left' => is_array($footer_data) ? ($footer_data['decoration_left'] ?? null) : null,
    'center' => is_array($footer_data) ? ($footer_data['decoration_center'] ?? null) : null,
    'right' => is_array($footer_data) ? ($footer_data['decoration_right'] ?? null) : null,
  ];
} else {
  $logo = get_sub_field('logo');
  $decoration_images = [
    'left' => get_sub_field('decoration_left'),
    'center' => get_sub_field('decoration_center'),
    'right' => get_sub_field('decoration_right'),
  ];
}

$links = [];

if (is_array($footer_data)) {
  $footer_links = $footer_data['footer_links'] ?? [];

  if (is_array($footer_links)) {
    foreach ($footer_links as $row) {
      $link = is_array($row) ? ($row['link'] ?? null) : null;

      if (is_array($link) && !empty($link['url']) && !empty($link['title'])) {
        $links[] = $link;
      }
    }
  }
} elseif (!$is_site_footer && have_rows('footer_links')) {
  while (have_rows('footer_links')) {
    the_row();
    $link = get_sub_field('link');

    if (is_array($link) && !empty($link['url']) && !empty($link['title'])) {
      $links[] = $link;
    }
  }
}

if (!$is_site_footer) {
  $footer_link_rows = [];

  foreach ($links as $link) {
    $footer_link_rows[] = ['link' => $link];
  }

  $GLOBALS['projecttheme_footer_component_context'] = [
    'page_id' => get_queried_object_id(),
    'data' => [
      'logo' => $logo,
      'decoration_left' => $decoration_images['left'],
      'decoration_center' => $decoration_images['center'],
      'decoration_right' => $decoration_images['right'],
      'footer_links' => $footer_link_rows,
    ],
  ];
}
?>
<?php if (!$is_site_footer) : ?>
<div class="footer-component">
<?php endif; ?>
  <div class="footer-component__decoration" aria-hidden="true">
    <?php foreach ($decoration_images as $position => $image) : ?>
      <?php if (is_array($image) && !empty($image['ID'])) : ?>
        <?php
        echo wp_get_attachment_image(
          $image['ID'],
          'full',
          false,
          [
            'class' => 'footer-component__decoration-image footer-component__decoration-image--' . $position,
            'alt' => '',
            'loading' => 'lazy',
            'decoding' => 'async',
          ]
        );
        ?>
      <?php endif; ?>
    <?php endforeach; ?>
  </div>
  <div class="footer-content container-lg">
    <div class="footer-panel">
      <a class="footer-logo" href="<?php echo esc_url(home_url('/')); ?>" aria-label="<?php esc_attr_e('Flowwing home', 'projecttheme'); ?>">
        <?php if (is_array($logo) && !empty($logo['ID'])) : ?>
          <?php echo wp_get_attachment_image($logo['ID'], 'full', false, ['alt' => $logo['alt'] ?? '', 'decoding' => 'async']); ?>
        <?php else : ?>
          <img
            src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/flowwing.svg'); ?>"
            alt=""
            width="385"
            height="61"
            decoding="async"
          >
        <?php endif; ?>
      </a>
      <?php if ($links || ($is_site_footer && !is_array($footer_data))) : ?>
        <nav class="footer-navigation" aria-label="<?php esc_attr_e('Footer', 'projecttheme'); ?>">
          <?php if (is_array($footer_data)) : ?>
            <ul class="footer-navigation__list">
              <?php foreach ($links as $link) : ?>
                <?php
                $target = !empty($link['target']) ? $link['target'] : '_self';
                $rel = $target === '_blank' ? 'noopener noreferrer' : '';
                ?>
                <li>
                  <a href="<?php echo esc_url($link['url']); ?>" target="<?php echo esc_attr($target); ?>" rel="<?php echo esc_attr($rel); ?>">
                    <?php echo esc_html($link['title']); ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          <?php else : ?>
            <?php wp_nav_menu(['theme_location' => 'menu-footer', 'menu_id' => 'menu-footer', 'menu_class' => 'footer-navigation__list', 'container' => false]); ?>
          <?php endif; ?>
        </nav>
      <?php endif; ?>
    </div>
  </div>
<?php if (!$is_site_footer) : ?>
</div>
<?php endif; ?>
