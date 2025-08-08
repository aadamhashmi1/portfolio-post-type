<?php
/**
 * Single template for Portfolio items (plugin fallback).
 * Copy this file to your theme as single-portfolio.php to customize.
 */
get_header();

while (have_posts()) : the_post();
    $project_url = get_post_meta(get_the_ID(), '_ppt_project_url', true);
    $client_name = get_post_meta(get_the_ID(), '_ppt_client_name', true);
    $completion  = get_post_meta(get_the_ID(), '_ppt_completion_date', true);

    // Format date using site settings if available
    $formatted_date = '';
    if ($completion) {
        $timestamp = strtotime($completion);
        if ($timestamp) {
            $formatted_date = date_i18n(get_option('date_format'), $timestamp);
        }
    }
    ?>
    <main id="primary" class="site-main portfolio-single">
        <article id="post-<?php the_ID(); ?>" <?php post_class('ppt-portfolio'); ?>>
            <header class="entry-header">
                <h1 class="entry-title"><?php echo esc_html(get_the_title()); ?></h1>
            </header>

            <?php if (has_post_thumbnail()) : ?>
                <div class="ppt-featured-image">
                    <?php the_post_thumbnail('large'); ?>
                </div>
            <?php endif; ?>

            <div class="ppt-entry-content">
                <?php the_content(); ?>
            </div>

            <section class="ppt-project-meta">
                <h2><?php esc_html_e('Project Details', 'portfolio-post-type'); ?></h2>
                <ul class="ppt-project-info">
                    <?php if (!empty($client_name)) : ?>
                        <li><strong><?php esc_html_e('Client:', 'portfolio-post-type'); ?></strong> <?php echo esc_html($client_name); ?></li>
                    <?php endif; ?>

                    <?php if (!empty($formatted_date)) : ?>
                        <li><strong><?php esc_html_e('Completion Date:', 'portfolio-post-type'); ?></strong> <?php echo esc_html($formatted_date); ?></li>
                    <?php endif; ?>

                    <?php if (!empty($project_url)) : ?>
                        <li><strong><?php esc_html_e('Project URL:', 'portfolio-post-type'); ?></strong>
                            <a href="<?php echo esc_url($project_url); ?>" target="_blank" rel="noopener nofollow">
                                <?php echo esc_html($project_url); ?>
                            </a>
                        </li>
                    <?php endif; ?>
                </ul>
            </section>

            <section class="ppt-taxonomies">
                <h2><?php esc_html_e('Technologies & Types', 'portfolio-post-type'); ?></h2>

                <?php
                $types = get_the_term_list(get_the_ID(), 'project_type', '', ', ', '');
                $techs = get_the_term_list(get_the_ID(), 'technology_used', '', ', ', '');
                ?>

                <?php if ($types) : ?>
                    <p><strong><?php esc_html_e('Project Type:', 'portfolio-post-type'); ?></strong> <?php echo wp_kses_post($types); ?></p>
                <?php endif; ?>

                <?php if ($techs) : ?>
                    <p><strong><?php esc_html_e('Technology Used:', 'portfolio-post-type'); ?></strong> <?php echo wp_kses_post($techs); ?></p>
                <?php endif; ?>
            </section>
        </article>
    </main>
<?php
endwhile;

get_footer();
