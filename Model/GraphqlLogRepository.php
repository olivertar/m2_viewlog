<?php

namespace Orangecat\ViewLog\Model;

use Orangecat\ViewLog\Api\Data\GraphqlLogInterface;
use Orangecat\ViewLog\Api\Data\GraphqlLogInterfaceFactory;
use Orangecat\ViewLog\Api\GraphqlLogRepositoryInterface;
use Orangecat\ViewLog\Model\ResourceModel\GraphqlLog as LogResource;
use Magento\Framework\Exception\NoSuchEntityException;
use Psr\Log\LoggerInterface;

class GraphqlLogRepository implements GraphqlLogRepositoryInterface
{
    /** @var GraphqlLogInterfaceFactory */
    private $graphqlLogFactory;

    /** @var LogResource */
    private $graphqlLogResource;

    /** @var LoggerInterface */
    private $logger;

    /**
     * @param GraphqlLogInterfaceFactory $graphqlLogFactory
     * @param LogResource $graphqlLogResource
     * @param LoggerInterface $logger
     */
    public function __construct(
        GraphqlLogInterfaceFactory $graphqlLogFactory,
        LogResource $graphqlLogResource,
        LoggerInterface $logger
    ) {
        $this->graphqlLogFactory = $graphqlLogFactory;
        $this->graphqlLogResource = $graphqlLogResource;
        $this->logger = $logger;
    }

    /**
     * @param GraphqlLogInterface $log
     * @return GraphqlLogInterface
     */
    public function save(GraphqlLogInterface $log): GraphqlLogInterface
    {
        try {
            $this->graphqlLogResource->save($log);
        } catch (\Exception $e) {
            $this->logger->warning('Unable to log query.', ['message' => $e->getMessage()]);
        }
        return $log;
    }

}
