<?php

namespace MVC\Http;

function header(string $header, bool $replace = true, int $response_code = 0): void
{
    $GLOBALS['httpHeaderBehaviorRecorded'][] = [$header, $replace, $response_code];
}