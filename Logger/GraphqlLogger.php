<?php

namespace Orangecat\ViewLog\Logger;

use Orangecat\ViewLog\Model\Config;
use Magento\GraphQl\Model\Query\Logger\LoggerInterface;
use Orangecat\ViewLog\Api\GraphqlLogRepositoryInterface;
use Orangecat\ViewLog\Api\Data\GraphqlLogInterfaceFactory;
use Magento\Framework\Exception\NoSuchEntityException;
use Magento\Framework\Stdlib\DateTime\TimezoneInterface;

class GraphqlLogger implements LoggerInterface
{
    /** @var GraphqlLogRepositoryInterface */
    private $graphqlLogRepository;

    /** @var GraphqlLogInterfaceFactory */
    private $graphqlLogFactory;

    /** @var TimezoneInterface */
    private $date;

    /** @var Config */
    private $config;

    /**
     * @param GraphqlLogRepositoryInterface $graphqlLogRepository
     * @param GraphqlLogInterfaceFactory $graphqlLogFactory
     * @param TimezoneInterface $date
     * @param Config $config
     */
    public function __construct(
        GraphqlLogRepositoryInterface $graphqlLogRepository,
        GraphqlLogInterfaceFactory $graphqlLogFactory,
        TimezoneInterface $date,
        Config $config
    ) {
        $this->graphqlLogRepository = $graphqlLogRepository;
        $this->graphqlLogFactory = $graphqlLogFactory;
        $this->date = $date;
        $this->config = $config;
    }

    /**
     * @inheritdoc
     */
    public function execute(array $queryDetails)
    {
        if (!$this->config->isGraphqlEnabled()) {
            return;
        }

        $log = $this->graphqlLogFactory->create();

        $log->setMethod($queryDetails[LoggerInterface::HTTP_METHOD])
            ->setQuery($queryDetails['query'])
            ->setVariables($queryDetails['variables'] ?? null)
            ->setResponse($queryDetails['response'] ?? null)
            ->setStatusCode($queryDetails['status_code'] ?? null)
            ->setUpdated($this->date->date()->format('Y-m-d H:i:s'));
        $this->graphqlLogRepository->save($log);
    }
}
