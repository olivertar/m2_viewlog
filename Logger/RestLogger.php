<?php

namespace Orangecat\ViewLog\Logger;

use Orangecat\ViewLog\Api\Data\RestLogInterfaceFactory;
use Orangecat\ViewLog\Model\RestLogRepository;
use Orangecat\ViewLog\Model\Config;

class RestLogger
{
    /** @var RestLogInterfaceFactory */
    private $logFactory;

    /** @var RestLogRepository */
    private $logRepository;

    /** @var Config */
    private $config;

    /**
     * @param RestLogInterfaceFactory $logFactory
     * @param RestLogRepository $logRepository
     * @param Config $config
     */
    public function __construct(
        RestLogInterfaceFactory $logFactory,
        RestLogRepository $logRepository,
        Config $config
    ) {
        $this->logFactory = $logFactory;
        $this->logRepository = $logRepository;
        $this->config = $config;
    }

    /**
     * @param array $data
     * @return void
     */
    public function execute(array $data)
    {
        if (!$this->config->isRestEnabled()) {
            return;
        }

        $log = $this->logFactory->create();
        $log->setMethod($data['method'] ?? '');
        $log->setEndpoint($data['endpoint'] ?? '');
        $log->setStatusCode($data['status_code'] ?? null);
        $log->setRequestData($data['request_data'] ?? null);
        $log->setResponseData($data['response_data'] ?? null);

        try {
            $this->logRepository->save($log);
        } catch (\Exception $e) {
            // Silently fail to not break the API response
        }
    }
}
