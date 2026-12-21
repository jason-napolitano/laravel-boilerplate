<?php

namespace App\Http\Middleware\Attributes {

    use Attribute;

    #[Attribute(Attribute::TARGET_METHOD)]
    class AbortIfDisabled
    {
        public function __construct(public string $key, public int $status = 403) {}
    }
}
