// DESCRIPTION: "Watch how" link to the tutorial video for a screen.
// Renders nothing when no video is listed under the key.

import { __ } from '@wordpress/i18n';

/**
 * WatchHow component
 *
 * @param {Object} props - Component props
 * @param {string} props.videoKey - Key of the video in the localized `cforge.videos` map
 * @return {JSX.Element|null} The link, or null.
 */
const WatchHow = ({ videoKey }) => {
    const url = window.cforge?.videos?.[videoKey];

    if (!url) {
        return null;
    }

    return (
        <a
            href={url}
            target="_blank"
            rel="noopener noreferrer"
            className="cforge-relative cforge-inline-flex cforge-items-center cforge-gap-1 cforge-bg-white cforge-text-primary hover:cforge-text-primaryHover focus:cforge-text-primaryHover cforge-px-3 cforge-py-1.5 cforge-rounded cforge-text-sm cforge-font-semibold cforge-no-underline cforge-shadow"
        >
            <span className="dashicons dashicons-controls-play" aria-hidden="true" />
            {__('Watch how', 'content-forge')}
            {/* Pulsing dot. The ring stays still for users who prefer reduced motion. */}
            <span className="cforge-absolute -cforge-top-1 -cforge-right-1 cforge-flex cforge-h-3 cforge-w-3" aria-hidden="true">
                <span className="motion-safe:cforge-animate-ping cforge-absolute cforge-inline-flex cforge-h-full cforge-w-full cforge-rounded-full cforge-bg-amber-400 cforge-opacity-75" />
                <span className="cforge-relative cforge-inline-flex cforge-h-3 cforge-w-3 cforge-rounded-full cforge-bg-amber-400" />
            </span>
        </a>
    );
};

export default WatchHow;
