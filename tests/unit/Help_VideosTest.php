<?php
// DESCRIPTION: Tests which remote video links Help_Videos accepts.
// The file is remote input, so anything that is not a plain YouTube link must be dropped.

namespace ContentForge\Tests;

use ContentForge\Help_Videos;
use PHPUnit\Framework\TestCase;

class Help_VideosTest extends TestCase {

    public function test_keeps_only_plain_youtube_links() {
        $good = [
            'watch'    => 'https://www.youtube.com/watch?v=5ITSIaq05Qc',
            'short'    => 'https://youtu.be/5ITSIaq05Qc?t=10',
            'playlist' => 'https://youtube.com/playlist?list=PLGbp43TZuDXI',
        ];
        $bad  = [
            'http'      => 'http://www.youtube.com/watch?v=abc',
            'other'     => 'https://example.com/watch?v=abc',
            'lookalike' => 'https://youtube.com.example.com/watch?v=abc',
            'userinfo'  => 'https://youtube.com@example.com/watch?v=abc',
            'backslash' => 'https://example.com\\@youtube.com/watch?v=abc',
            'redirect'  => 'https://www.youtube.com/redirect?q=https://example.com',
            'script'    => 'javascript:alert(1)',
            'newline'   => "https://youtu.be/abc\n",
            'array'     => [ 'https://youtu.be/abc' ],
        ];

        $json = json_encode(
            [
                'version'       => 1,
                'content-forge' => $good + $bad,
            ]
        );

        $this->assertSame( $good, Help_Videos::parse( $json ) );
    }

    public function test_unreadable_file_gives_no_links() {
        $this->assertSame( [], Help_Videos::parse( 'not json' ) );
        $this->assertSame( [], Help_Videos::parse( '{"version":2,"content-forge":{"a":"https://youtu.be/abc"}}' ) );
        $this->assertSame( [], Help_Videos::parse( '{"version":1}' ) );
    }
}
