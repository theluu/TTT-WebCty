<?php

return [
    'default' => 'en',

    // Supported set is fixed in code; admin can only enable/disable and relabel.
    'supported' => [
        'en' => ['name' => 'English', 'native' => 'English', 'hreflang' => 'en', 'og' => 'en_US'],
        'vi' => ['name' => 'Vietnamese', 'native' => 'Tiếng Việt', 'hreflang' => 'vi', 'og' => 'vi_VN'],
        'ja' => ['name' => 'Japanese', 'native' => '日本語', 'hreflang' => 'ja', 'og' => 'ja_JP'],
        'ko' => ['name' => 'Korean', 'native' => '한국어', 'hreflang' => 'ko', 'og' => 'ko_KR'],
    ],
];
