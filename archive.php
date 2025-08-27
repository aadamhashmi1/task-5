<?php if (have_posts()) : ?>
  <div class="custom-post-grid">
    <?php while (have_posts()) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>

        <h2 class="post-title">
          <a href="<?php the_permalink(); ?>"><?php echo esc_html(get_the_title()); ?></a>
        </h2>

        <?php if (has_post_thumbnail()) : ?>
          <div class="post-thumbnail">
            <a href="<?php the_permalink(); ?>">
              <?php the_post_thumbnail('medium'); ?>
            </a>
          </div>
        <?php endif; ?>

        <div class="post-meta">
          <span>By <?php echo esc_html(get_the_author()); ?></span> |
          <span><?php echo esc_html(get_the_date()); ?></span> |
          <span><?php echo esc_html(get_the_category_list(', ')); ?></span>
        </div>

        <div class="post-excerpt">
          <?php the_excerpt(); ?>
        </div>

        <a class="read-more" href="<?php the_permalink(); ?>">Read More »</a>

      </article>
    <?php endwhile; ?>
  </div>

  <?php the_posts_pagination(array(
    'mid_size'  => 2,
    'prev_text' => __('« Previous', 'textdomain'),
    'next_text' => __('Next »', 'textdomain'),
  )); ?>

<?php else : ?>
  <p>No posts found.</p>
<?php endif; ?>
