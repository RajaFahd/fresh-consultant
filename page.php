<?php get_header(); ?>
<main><section class="fc-page-hero"><div class="fc-container"><div class="fc-breadcrumbs"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Beranda</a> / <?php the_title(); ?></div><h1 class="fc-title"><?php the_title(); ?></h1></div></section><section class="fc-section"><div class="fc-container fc-detail-content"><?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?></div></section></main>
<?php get_footer(); ?>
