<?php

namespace Orangecat\ViewLog\Cron;

use Orangecat\ViewLog\Model\Config;
use Magento\Framework\App\ResourceConnection;
use Psr\Log\LoggerInterface;

class Cleanup
{
    /** @var Config */
    private $config;

    /** @var ResourceConnection */
    private $resource;

    /** @var LoggerInterface */
    private $logger;

    /**
     * @param Config $config
     * @param ResourceConnection $resource
     * @param LoggerInterface $logger
     */
    public function __construct(
        Config $config,
        ResourceConnection $resource,
        LoggerInterface $logger
    ) {
        $this->config = $config;
        $this->resource = $resource;
        $this->logger = $logger;
    }

    /**
     * Clean up old logs
     *
     * @return void
     */
    public function execute()
    {
        $this->cleanupTable('orangecat_graphql_log', $this->config->getGraphqlRetentionDays());
        $this->cleanupTable('orangecat_rest_log', $this->config->getRestRetentionDays());
    }

    /**
     * @param string $tableName
     * @param int $retentionDays
     * @return void
     */
    private function cleanupTable(string $pureTableName, int $retentionDays)
    {
        if ($retentionDays <= 0) {
            return;
        }

        try {
            $connection = $this->resource->getConnection();
            $tableName = $this->resource->getTableName($pureTableName);

            $date = new \DateTime();
            $date->modify('-' . $retentionDays . ' days');
            $thresholdDate = $date->format('Y-m-d H:i:s');

            $condition = [
                'updated < ?' => $thresholdDate
            ];

            $deletedRows = $connection->delete($tableName, $condition);
            
            if ($deletedRows > 0) {
                $this->logger->info(sprintf('Orangecat_ViewLog: Cleaned up %d old log entries from %s.', $deletedRows, $pureTableName));
            }
        } catch (\Exception $e) {
            $this->logger->error(sprintf('Orangecat_ViewLog: Error during %s cleanup: %s', $pureTableName, $e->getMessage()));
        }
    }
}
