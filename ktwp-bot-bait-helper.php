<?php
/*
Plugin Name: Kupietools Bot Bait Helper
Description: Hides bot-poisoning content from search engines by Wordpress category
Version: 1.0
Author: Michael Kupietz
*/

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

add_action('wp_head', 'hide_bot_bait_from_search_engines');



function hide_bot_bait_from_search_engines() {
    // Replace 'bot-bait' with the actual slug of your category
    if ( is_single() && in_category('bot-bait') ) { //Someday I'll add a UI setting to specify the category. Someday, someday, someday.
        // Targets Google specifically
        echo '<meta name="googlebot" content="noindex, nofollow" />' . "\n";
        // Targets Bing specifically
        echo '<meta name="bingbot" content="noindex, nofollow" />' . "\n";
        // Targets most other standard search crawlers
        //echo '<meta name="robots" content="noindex, nofollow" />' . "\n"; NOPE! Also blocks Perplexity, SearchGPT, etc. 
    //Note AI crawlers don't obey noindex meta tags, only robots.txt
    }
    
    // Optional: Hide the category archive page itself - let's not expend crawl search engine crawl budget on content not intended for humans
    if ( is_category('bot-bait') ) {
        // Targets Google specifically
        echo '<meta name="googlebot" content="noindex, nofollow" />' . "\n";
        // Targets Bing specifically
        echo '<meta name="bingbot" content="noindex, nofollow" />' . "\n";
        // Targets most other standard search crawlers
        //echo '<meta name="robots" content="noindex, nofollow" />' . "\n"; NOPE! Also blocks Perplexity, SearchGPT, etc. 
    }
}

/* Note Yoast includes its own robots meta tag. For reference, the following code should allow you to specify the tag per-useragent for Yoast, RankMath, and WP Core. I'm not using it, however, because my custom page caching scheme doesn't allow customizing pages per request without more work than I feel like putting in right now. For now I'll be content keeping the LLM-intended posts from Google and Bing. 

add_filter( 'wpseo_robots', 'smart_bot_bait_strategy' ); // For Yoast SEO
add_filter( 'rank_math/frontend/robots', 'smart_bot_bait_strategy' ); // For RankMath
add_filter( 'wp_robots', 'smart_bot_bait_strategy_core' ); // For Core WordPress (no plugin)

function smart_bot_bait_strategy( $robots ) {
    // 1. Only run this logic on single posts in the 'bot-bait' category
    // Change 'bot-bait' to your actual category slug
    if ( ! is_single() || ! in_category( 'bot-bait' ) ) {
        return $robots;
    }

    // 2. Define the "Blacklist" (Search Engines we want to hide category content from)
    $search_engines = [
        'Googlebot',
        'Bingbot',
        'Slurp',          // Yahoo
        'DuckDuckBot',
        'Baiduspider',
        'Yandex',
        'Sogou',
        'Exabot',
        'facebot',        // Facebook's preview crawler (optional)
        'ia_archiver'     // Internet Archive (optional)
    ];

    // 3. Get the current visitor's User Agent
    $user_agent = isset($_SERVER['HTTP_USER_AGENT']) ? $_SERVER['HTTP_USER_AGENT'] : '';

    // 4. Check if the visitor is a Search Engine
    foreach ( $search_engines as $engine ) {
        if ( stripos( $user_agent, $engine ) !== false ) {
            // It is a search engine: Force NOINDEX
            return 'noindex, nofollow';
        }
    }

    // 5. If it's NOT a search engine (it's AI, a scraper, or a person), allow INDEX
    // We return public/index so AI bots consume the content.
    return 'index, follow, max-image-preview:large';
}

// Helper for Core WordPress (handles array format)
function smart_bot_bait_strategy_core( $robots ) {
    $string_robots = smart_bot_bait_strategy('');
    if ( $string_robots === 'noindex, nofollow' ) {
        return ['noindex' => true, 'nofollow' => true];
    }
    return $robots;
}

*/
