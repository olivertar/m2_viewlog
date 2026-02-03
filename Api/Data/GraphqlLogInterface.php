<?php

namespace Orangecat\ViewLog\Api\Data;

interface GraphqlLogInterface
{
    public const LOG_ID  = 'log_id';
    public const METHOD    = 'method';
    public const QUERY     = 'query';
    public const VARIABLES   = 'variables';
    public const RESPONSE    = 'response';
    public const STATUS_CODE = 'status_code';
    public const UPDATED     = 'updated';

    /**
     * @param int $logId
     * @return self
     */
    public function setLogId(int $logId): self;

    /**
     * @return int|null
     */
    public function getLogId(): ?int;


    /**
     * @param string $method
     * @return self
     */
    public function setMethod(string $method): self;

    /**
     * @return string
     */
    public function getMethod(): string;

    /**
     * @param string $query
     * @return self
     */
    public function setQuery(string $query): self;

    /**
     * @return string
     */
    public function getQuery(): string;

    /**
     * @param string|null $variables
     * @return self
     */
    public function setVariables(?string $variables): self;

    /**
     * @return string|null
     */
    public function getVariables(): ?string;

    /**
     * @param string|null $response
     * @return self
     */
    public function setResponse(?string $response): self;

    /**
     * @return string|null
     */
    public function getResponse(): ?string;

    /**
     * @param int|null $statusCode
     * @return self
     */
    public function setStatusCode(?int $statusCode): self;

    /**
     * @return int|null
     */
    public function getStatusCode(): ?int;

    /**
     * @param string $updated
     * @return self
     */
    public function setUpdated(string $updated): self;

    /**
     * @return string
     */
    public function getUpdated(): string;
}
