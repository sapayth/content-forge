<?php
// DESCRIPTION: Reads the how-to video links from our public repo, cached in a transient.
// Only plain YouTube URLs are accepted; any failure means no "Watch how" links.

namespace ContentForge;

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class Help_Videos {

    const SOURCE_URL = 'https://raw.githubusercontent.com/sapayth/plugin-videos/main/videos.json';
    const TRANSIENT  = 'cforge_help_videos';

    /**
     * Video, playlist and short links only. Anything else, including YouTube redirect URLs, is dropped.
     */
    const URL_PATTERN = '#^https://(?:(?:www\.)?youtube\.com/(?:watch\?v=|playlist\?list=)|youtu\.be/)[A-Za-z0-9_-]+(?:[?&][A-Za-z0-9_=&-]*)?\z#';

    /**
     * Get the video links, keyed by screen.
     *
     * A failed fetch is cached for a shorter time, so an unreachable host is not retried on every page load.
     *
     * @since CFORGE_SINCE
     *
     * @return array<string, string>
     */
    public static function get() {
        $videos = get_transient( self::TRANSIENT );

        if ( is_array( $videos ) ) {
            return $videos;
        }

        $response = wp_safe_remote_get(
            self::SOURCE_URL,
            [
                'timeout'             => 3,
                'limit_response_size' => 65536,
                // The default user agent carries the site URL.
                'user-agent'          => 'content-forge',
            ]
        );

        if ( is_wp_error( $response ) || 200 !== (int) wp_remote_retrieve_response_code( $response ) ) {
            set_transient( self::TRANSIENT, [], HOUR_IN_SECONDS );

            return [];
        }

        $videos = self::parse( wp_remote_retrieve_body( $response ) );

        set_transient( self::TRANSIENT, $videos, 12 * HOUR_IN_SECONDS );

        return $videos;
    }

    /**
     * Extract this plugin's valid links from the JSON file.
     *
     * @since CFORGE_SINCE
     *
     * @param string $json Raw file contents.
     *
     * @return array<string, string>
     */
    public static function parse( $json ) {
        $data = json_decode( $json, true );

        if ( ! isset( $data['version'], $data['content-forge'] ) || 1 !== $data['version'] || ! is_array( $data['content-forge'] ) ) {
            return [];
        }

        return array_filter(
            $data['content-forge'],
            static function ( $url ) {
                return is_string( $url ) && 1 === preg_match( self::URL_PATTERN, $url );
            }
        );
    }
}
