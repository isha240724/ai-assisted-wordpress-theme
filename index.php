<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <h1><?php bloginfo('name'); ?></h1>
</header>

<main class="hero">
    <h2>
        <?php
        $hero = get_option('ai_theme_hero');
        echo esc_html($hero ? $hero : 'Welcome to our website');
        ?>
    </h2>

    <p>
        <?php
        $paragraph = get_option('ai_theme_paragraph');
        echo esc_html($paragraph ? $paragraph : 'Add keywords in the AI Theme Settings page and generate homepage content.');
        ?>
    </p>
</main>

<footer class="site-footer">
    <p>&copy; <?php echo esc_html(date('Y')); ?> <?php bloginfo('name'); ?></p>
</footer>

<?php wp_footer(); ?>
</body>
</html>
