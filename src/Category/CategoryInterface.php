<?php

namespace mylistryx\OzonApi\Category;

use mylistryx\OzonApi\OzonApiClient;

interface CategoryInterface
{
    /**
     * @param OzonApiClient $client
     */
    public function __construct(OzonApiClient $client);
}
