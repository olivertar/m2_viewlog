<?php
namespace Orangecat\ViewLog\Model;

use Magento\Framework\App\Config\ScopeConfigInterface;

class Config
{
    private const CONFIG_PATH_GRAPHQL_LOGGER_ENABLED = 'graphql/logger/enabled';
    private const CONFIG_PATH_GRAPHQL_LOGGER_RETENTION_DAYS = 'graphql/logger/retention_days';
    
    private const CONFIG_PATH_REST_LOGGER_ENABLED = 'rest/logger/enabled';
    private const CONFIG_PATH_REST_LOGGER_RETENTION_DAYS = 'rest/logger/retention_days';

    /** @var ScopeConfigInterface */
    private $scopeConfig;

    /**
     * @param ScopeConfigInterface $scopeConfig
     */
    public function __construct(ScopeConfigInterface $scopeConfig)
    {
        $this->scopeConfig = $scopeConfig;
    }

    /**
     * @return bool
     */
    public function isGraphqlEnabled(): bool
    {
        return (bool) $this->scopeConfig->getValue(self::CONFIG_PATH_GRAPHQL_LOGGER_ENABLED);
    }

    /**
     * @return int
     */
    public function getGraphqlRetentionDays(): int
    {
        return (int) $this->scopeConfig->getValue(self::CONFIG_PATH_GRAPHQL_LOGGER_RETENTION_DAYS) ?: 30;
    }

    /**
     * @return bool
     */
    public function isRestEnabled(): bool
    {
        return (bool) $this->scopeConfig->getValue(self::CONFIG_PATH_REST_LOGGER_ENABLED);
    }

    /**
     * @return int
     */
    public function getRestRetentionDays(): int
    {
        return (int) $this->scopeConfig->getValue(self::CONFIG_PATH_REST_LOGGER_RETENTION_DAYS) ?: 30;
    }
}
