<?php

namespace Orangecat\ViewLog\Api;

use Orangecat\ViewLog\Api\Data\GraphqlLogInterface;

interface GraphqlLogRepositoryInterface
{
    /**
     * @param GraphqlLogInterface $log
     * @return GraphqlLogInterface
     */
    public function save(GraphqlLogInterface $log): GraphqlLogInterface;

}
