<?php

namespace Orangecat\ViewLog\Model;

use Orangecat\ViewLog\Api\Data\RestLogInterface;
use Magento\Framework\Model\AbstractModel;

class RestLog extends AbstractModel implements RestLogInterface
{
    /**
     * @return void
     */
    protected function _construct()
    {
        $this->_init(\Orangecat\ViewLog\Model\ResourceModel\RestLog::class);
    }

    /**
     * @param int $logId
     * @return RestLogInterface
     */
    public function setLogId(int $logId): RestLogInterface
    {
        return $this->setData(self::LOG_ID, $logId);
    }

    /**
     * @return int|null
     */
    public function getLogId(): ?int
    {
        return $this->getData(self::LOG_ID);
    }

    /**
     * @param string $method
     * @return RestLogInterface
     */
    public function setMethod(string $method): RestLogInterface
    {
        return $this->setData(self::METHOD, $method);
    }

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return (string)$this->getData(self::METHOD);
    }

    /**
     * @param string $endpoint
     * @return RestLogInterface
     */
    public function setEndpoint(string $endpoint): RestLogInterface
    {
        return $this->setData(self::ENDPOINT, $endpoint);
    }

    /**
     * @return string
     */
    public function getEndpoint(): string
    {
        return (string)$this->getData(self::ENDPOINT);
    }

    /**
     * @param string|null $requestData
     * @return RestLogInterface
     */
    public function setRequestData(?string $requestData): RestLogInterface
    {
        return $this->setData(self::REQUEST_DATA, $requestData);
    }

    /**
     * @return string|null
     */
    public function getRequestData(): ?string
    {
        return $this->getData(self::REQUEST_DATA);
    }

    /**
     * @param string|null $responseData
     * @return RestLogInterface
     */
    public function setResponseData(?string $responseData): RestLogInterface
    {
        return $this->setData(self::RESPONSE_DATA, $responseData);
    }

    /**
     * @return string|null
     */
    public function getResponseData(): ?string
    {
        return $this->getData(self::RESPONSE_DATA);
    }

    /**
     * @param int|null $statusCode
     * @return RestLogInterface
     */
    public function setStatusCode(?int $statusCode): RestLogInterface
    {
        return $this->setData(self::STATUS_CODE, $statusCode);
    }

    /**
     * @return int|null
     */
    public function getStatusCode(): ?int
    {
        return $this->getData(self::STATUS_CODE);
    }

    /**
     * @param string $updated
     * @return RestLogInterface
     */
    public function setUpdated(string $updated): RestLogInterface
    {
        return $this->setData(self::UPDATED, $updated);
    }

    /**
     * @return string
     */
    public function getUpdated(): string
    {
        return (string)$this->getData(self::UPDATED);
    }
}
