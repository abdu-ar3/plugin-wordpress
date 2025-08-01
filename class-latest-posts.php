<?php
class Latest_Posts {

    public function render_latest_posts() {
        $num_posts = get_option('lpp_post_count', 5);

        $args = [
            'numberposts' => $num_posts,
            'post_status' => 'publish'
        ];

        $recent_posts = wp_get_recent_posts($args);

        if (empty($recent_posts)) {
            return '<p>Tidak ada postingan terbaru.</p>';
        }

        $output = '<div class="latest-posts-grid">';
        foreach ($recent_posts as $post) {
            $title = esc_html($post['post_title']);
            $date = get_the_date('', $post['ID']);
            $permalink = get_permalink($post['ID']);
            $excerpt = esc_html(wp_trim_words($post['post_content'], 20));
            $is_today = (get_the_date('Y-m-d', $post['ID']) === current_time('Y-m-d'));
            $thumb = get_the_post_thumbnail($post['ID'], 'medium', ['class' => 'post-thumb']);

            $output .= "<div class='post-card'>";
            if ($thumb) {
                $output .= "<div class='post-thumb-wrap'>{$thumb}</div>";
            }
            $output .= "<a href='{$permalink}'><h3>{$title}</h3></a>";
            $output .= "<p class='date'>{$date}" . ($is_today ? " <span class='new-label'>🆕 Baru</span>" : "") . "</p>";
            $output .= "<p class='excerpt'>{$excerpt}</p>";
            $output .= "</div>";
        }
        $output .= '</div>';

        return $output;
    }
}
