<?php

namespace ErnestDefoe\Sonic\Search\Post;

use ErnestDefoe\Sonic\Search\SonicFulltextFilter;
use Flarum\Post\Filter\FulltextFilter as DatabaseFulltextFilter;

class FulltextFilter extends SonicFulltextFilter
{
    protected function index(): string
    {
        return 'posts';
    }

    protected function fallback(): string
    {
        return DatabaseFulltextFilter::class;
    }
}
