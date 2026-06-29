<?php
/**
 * Index Template - Fallback
 *
 * @package TemuShop
 */

get_header();
?>

<div class="container" style="padding: 32px 16px;">
    <div style="max-width: 800px; margin: 0 auto;">

        <?php if ( have_posts() ) : ?>

            <h1 class="section-title" style="font-size:24px; margin-bottom:24px;">
                <?php
                if ( is_search() ) {
                    printf( esc_html__( 'Search Results for: %s', 'temushop' ), '<span>' . get_search_query() . '</span>' );
                } elseif ( is_archive() ) {
                    the_archive_title();
                } else {
                    esc_html_e( 'Latest Posts', 'temushop' );
                }
                ?>
            </h1>

            <div style="display: grid; gap: 20px;">
                <?php while ( have_posts() ) : the_post(); ?>
                    <article id="post-<?php the_ID(); ?>" <?php post_class( 'card' ); ?>
                             style="background:#fff; border-radius:8px; padding:24px; box-shadow: 0 1px 3px rgba(0,0,0,0.08);">
                        <header>
                            <?php if ( is_singular() ) : ?>
                                <h1 style="font-size:22px; font-weight:700; margin-bottom:12px;">
                                    <?php the_title(); ?>
                                </h1>
                            <?php else : ?>
                                <h2 style="font-size:18px; font-weight:700; margin-bottom:8px;">
                                    <a href="<?php the_permalink(); ?>" style="color:var(--dark);">
                                        <?php the_title(); ?>
                                    </a>
                                </h2>
                                <p style="font-size:12px; color:var(--gray-500); margin-bottom:12px;">
                                    <?php the_date(); ?> &middot; <?php the_author(); ?>
                                </p>
                            <?php endif; ?>
                        </header>

                        <div class="entry-content" style="color:var(--gray-700); line-height:1.7;">
                            <?php
                            if ( is_singular() ) {
                                the_content();
                            } else {
                                the_excerpt();
                            }
                            ?>
                        </div>

                        <?php if ( ! is_singular() ) : ?>
                            <footer style="margin-top:16px;">
                                <a href="<?php the_permalink(); ?>"
                                   style="display:inline-flex; align-items:center; gap:4px; color:var(--primary); font-weight:600; font-size:13px;">
                                    <?php esc_html_e( 'Read More', 'temushop' ); ?> →
                                </a>
                            </footer>
                        <?php endif; ?>
                    </article>
                <?php endwhile; ?>
            </div>

            <?php the_posts_navigation( array(
                'prev_text' => esc_html__( '← Previous', 'temushop' ),
                'next_text' => esc_html__( 'Next →', 'temushop' ),
            ) ); ?>

        <?php else : ?>

            <div style="text-align:center; padding:60px 20px;">
                <div style="font-size:64px; margin-bottom:16px;">😕</div>
                <h2 style="font-size:24px; font-weight:700; color:var(--dark); margin-bottom:8px;">
                    <?php esc_html_e( 'Nothing Found', 'temushop' ); ?>
                </h2>
                <p style="color:var(--gray-600); margin-bottom:24px;">
                    <?php esc_html_e( 'Sorry, no content matched your criteria.', 'temushop' ); ?>
                </p>
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>"
                   class="btn btn-primary"><?php esc_html_e( 'Go Home', 'temushop' ); ?></a>
            </div>

        <?php endif; ?>

    </div>
</div>

<?php get_footer(); ?>
