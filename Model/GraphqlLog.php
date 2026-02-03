<?php

namespace Orangecat\ViewLog\Model;

use Orangecat\ViewLog\Api\Data\GraphqlLogInterface;
use Orangecat\ViewLog\Model\ResourceModel\GraphqlLog as LogResource;
use Magento\Framework\Model\AbstractModel;

class GraphqlLog extends AbstractModel implements GraphqlLogInterface
{
    /**
     * @return void
     */
    protected function _construct()
    {
        $this->_init(LogResource::class);
    }

    /**
     * @param int $logId
     * @return GraphqlLogInterface
     */
    public function setLogId(int $logId): GraphqlLogInterface
    {
        $this->setData(self::LOG_ID, $logId);
        return $this;
    }

    /**
     * @return int|null
     */
    public function getLogId(): ?int
    {
        $logId = $this->getData(self::LOG_ID);
        return $logId !== null ? (int) $logId : null;
    }


    /**
     * @param string $method
     * @return GraphqlLogInterface
     */
    public function setMethod(string $method): GraphqlLogInterface
    {
        $this->setData(self::METHOD, $method);
        return $this;
    }

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return (string)$this->getData(self::METHOD);
    }

    /**
     * @param string $query
     * @return GraphqlLogInterface
     */
    public function setQuery(string $query): GraphqlLogInterface
    {
        $this->setData(self::QUERY, $query);
        return $this;
    }

    /**
     * @return string
     */
    public function getQuery(): string
    {
        return (string)$this->getData(self::QUERY);
    }

    /**
     * @param string|null $variables
     * @return GraphqlLogInterface
     */
    public function setVariables(?string $variables): GraphqlLogInterface
    {
        $this->setData(self::VARIABLES, $variables);
        return $this;
    }

    /**
     * @return string|null
     */
    public function getVariables(): ?string
    {
        return $this->getData(self::VARIABLES);
    }

    /**
     * @param string|null $response
     * @return GraphqlLogInterface
     */
    public function setResponse(?string $response): GraphqlLogInterface
    {
        $this->setData(self::RESPONSE, $response);
        return $this;
    }

    /**
     * @return string|null
     */
    public function getResponse(): ?string
    {
        return $this->getData(self::RESPONSE);
    }

    /**
     * @param int|null $statusCode
     * @return GraphqlLogInterface
     */
    public function setStatusCode(?int $statusCode): GraphqlLogInterface
    {
        $this->setData(self::STATUS_CODE, $statusCode);
        return $this;
    }

    /**
     * @return int|null
     */
    public function getStatusCode(): ?int
    {
        return $this->getData(self::STATUS_CODE) ? (int)$this->getData(self::STATUS_CODE) : null;
    }

    /**
     * @param string $updated
     * @return GraphqlLogInterface
     */
    public function setUpdated(string $updated): GraphqlLogInterface
    {
        $this->setData(self::UPDATED, $updated);
        return $this;
    }

    /**
     * @return string
     */
    public function getUpdated(): string
    {
        return (string)$this->getData(self::UPDATED);
    }
}
