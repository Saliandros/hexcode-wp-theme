<!DOCTYPE html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <?php // WordPress og plugins indsætter blandt andet stylesheets her. 
    ?>
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php // Giv plugins mulighed for at indsætte indhold lige efter body-start. 
    ?>
    <?php wp_body_open(); ?>
    <?php // Indlæs headeren fra temaets komponentmappe. 
    ?>
    <?php get_template_part('components/navigation/header'); ?>

    <?php // Placer sidemenu og indhold sammen i sidens hovedområde. 
    ?>
    <main class="site-main">
        <?php get_template_part('components/navigation/secondary'); ?>
        <div class="main-content">
            <?php while (have_posts()) : the_post(); ?>
                <?php the_content(); ?>
            <?php endwhile; ?>
        </div>
    </main>
    <?php get_template_part('components/navigation/footer'); ?>

    <?php // WordPress og plugins indsætter blandt andet scripts her. 
    ?>
    <?php wp_footer(); ?>
</body>

</html>