<?php

$highlighter = new \Tempest\Highlight\Highlighter;

return [
    'production' => false,
    'baseUrl' => '',
    'title' => 'Turbo Laravel',
    'description' => 'Build web and hybrid native apps with Laravel and Hotwire today.',

    'github_url' => 'https://github.com/hotwired-laravel/turbo-laravel',
    'rust_github_url' => 'https://github.com/hotwired-laravel/turbo-laravel-rust',
    'hotwire_site_url' => 'https://hotwired.dev/',
    'tony_site_url' => 'https://tonysm.com',

    // Social card. The hash busts the caches of platforms that already scraped an older card.
    'og_image' => '/assets/images/turbo-laravel-meta.png?v='.substr(md5_file(__DIR__.'/source/assets/images/turbo-laravel-meta.png'), 0, 8),

    'current_version' => '2.2.0',
    'latest_v1' => '1.12.2',
    'rust_version' => '0.1.0',

    'current_docs_index' => '/docs/installation',
    'v1_docs_index' => '/1.x/docs/installation',
    'rust_docs_index' => '/rust/docs/installation',
    'bootcamp_index' => '/bootcamp/introduction',

    'collections' => [
        'docs' => ['path' => 'docs/{filename}', 'sort' => 'order', 'searchable' => fn ($page) => $page->search ?? true],
        'v1' => ['path' => '1.x/docs/{filename}', 'sort' => 'order', 'searchable' => fn ($page) => $page->search ?? true],
        'rust' => ['path' => 'rust/docs/{filename}', 'sort' => 'order', 'searchable' => fn ($page) => $page->search ?? true],
        'bootcamp' => ['path' => 'bootcamp/{filename}', 'sort' => 'order', 'searchable' => fn ($page) => $page->search ?? true],
    ],

    'navigation' => [
        'v1' => require ('v1-navigation.php'),
        'v2' => require ('navigation.php'),
        'rust' => require ('rust-navigation.php'),
        'bootcamp' => require ('bootcamp.php'),
    ],

    'selected' => fn ($page, $section) => str_contains($page->getPath(), $section),

    // Homepage code samples, in both ports: [php, rust] => [file in source/_snippets, highlighter language].
    'snippets' => array_map(fn ($languages) => array_map(fn ($snippet) => sprintf(
        '<pre class="overflow-x-auto"><code class="language-%s">%s</code></pre>',
        $snippet[1],
        $highlighter->parse(file_get_contents(__DIR__.'/source/_snippets/'.$snippet[0]), $snippet[1]),
    ), $languages), [
        'frames' => ['php' => ['frames.blade.txt', 'blade'], 'rust' => ['frames.jinja.txt', 'twig']],
        'streams' => ['php' => ['streams.php.txt', 'php'], 'rust' => ['streams.rust.txt', 'rust']],
        'native' => ['php' => ['native.php.txt', 'php'], 'rust' => ['native.rust.txt', 'rust']],
        'tests' => ['php' => ['tests.php.txt', 'php'], 'rust' => ['tests.rust.txt', 'rust']],
    ]),
];
