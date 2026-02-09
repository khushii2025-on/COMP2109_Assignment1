<?php get_header(); ?>

<main>
  <h2>Welcome</h2>
  <p>This homepage is about me and my goals after graduation.</p>

  <h2>Latest Posts</h2>

  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article>
      <h3><?php the_title(); ?></h3>
      <?php the_post_thumbnail(); ?>
      <?php the_excerpt(); ?>
    </article>
  <?php endwhile; endif; ?>
</main>

<?php get_footer(); ?>
