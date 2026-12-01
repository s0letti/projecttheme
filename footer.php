
  </div><!-- #content -->

  <?php
  $page_id = get_queried_object_id();
  $footer_component_context = $GLOBALS['projecttheme_footer_component_context'] ?? null;
  $footer_component_data = is_array($footer_component_context)
    && (int) ($footer_component_context['page_id'] ?? 0) === (int) $page_id
    ? ($footer_component_context['data'] ?? null)
    : null;

  if (!is_array($footer_component_data)) {
    $page_modules = function_exists('get_field') && $page_id
      ? get_field('page_modules', $page_id)
      : [];

    if (is_array($page_modules)) {
      foreach ($page_modules as $page_module) {
        if (is_array($page_module) && ($page_module['acf_fc_layout'] ?? '') === 'footer') {
          $footer_component_data = $page_module;
        }
      }
    }
  }
  ?>
  <footer id="colophon" class="site-footer footer-component">
    <?php
    get_template_part(
      'template-parts/flex/layout',
      'footer',
      [
        'site_footer' => true,
        'footer_data' => $footer_component_data,
      ]
    );
    ?>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
