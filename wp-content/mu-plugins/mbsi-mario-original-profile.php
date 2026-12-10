<?php
/** Restore the original unblurred Mario profile portrait on his profile only. */
add_filter('the_content', function ($content) {
    if (!is_singular('mbsi_team') || (int) get_queried_object_id() !== 64) { return $content; }
    return str_replace('/wp-content/uploads/2026/OurTeam_Full/MTM_Fulll.optimized.webp', get_template_directory_uri() . '/assets/img/team-mario-new.jpg', $content);
}, 30);
