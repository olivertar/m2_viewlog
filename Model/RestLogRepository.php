<?php

namespace Orangecat\ViewLog\Model;

use Orangecat\ViewLog\Api\RestLogRepositoryInterface;
use Orangecat\ViewLog\Api\Data\RestLogInterface;
use Orangecat\ViewLog\Model\ResourceModel\RestLog as RestLogResource;

class RestLogRepository implements RestLogRepositoryInterface
{
    /** @var RestLogResource */
    private $resource;

    /**
     * @param RestLogResource $resource
     */
    public function __construct(RestLogResource $resource)
    {
        $this->resource = $resource;
    }

    /**
     * @param RestLogInterface $log
     * @return RestLogInterface
     */
    public function save(RestLogInterface $log): RestLogInterface
    {
        $this->resource->save($log);
        return $log;
    }
}
