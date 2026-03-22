<?php get_header(); ?>

<h1><?php the_title(); ?></h1>

<p><?php echo get_post_meta(get_the_ID(), '_event_date', true); ?></p>
<p><?php echo get_post_meta(get_the_ID(), '_event_location', true); ?></p>
 <form method="post">
    <?php wp_nonce_field('rsvp_action', 'rsvp_nonce'); ?>
    <input type="hidden" name="event_id" value="<?php the_ID(); ?>">
    <button name="rsvp_event">RSVP</button>
</form>

<p>
    RSVP Count: 
    <?php echo (int) get_post_meta(get_the_ID(), '_rsvp_count', true); ?>
</p>

 

<?php the_content(); ?>

<?php get_footer(); ?>