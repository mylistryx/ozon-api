<?php

namespace mylistryx\OzonApi\Category;

use mylistryx\OzonApi\OzonApiClient;

abstract class AbstractCategory implements CategoryInterface
{
    /**
     * @param OzonApiClient $client
     */
    public function __construct(protected OzonApiClient $client)
    {
    }
}
