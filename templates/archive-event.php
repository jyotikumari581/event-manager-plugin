<?php get_header(); ?>

<h1>Events</h1>

<?php while (have_posts()) : the_post(); ?>

    <div>
        <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
        <p><?php echo get_post_meta(get_the_ID(), '_event_date', true); ?></p>
    </div>

<?php endwhile; ?>

<?php get_footer(); ?>