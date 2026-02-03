<?php

namespace Orangecat\ViewLog\Api;

use Orangecat\ViewLog\Api\Data\RestLogInterface;

interface RestLogRepositoryInterface
{
    /**
     * @param RestLogInterface $log
     * @return RestLogInterface
     */
    public function save(RestLogInterface $log): RestLogInterface;
}
