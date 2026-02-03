<?php

namespace Orangecat\ViewLog\Api\Data;

interface RestLogInterface
{
    public const LOG_ID        = 'log_id';
    public const METHOD        = 'method';
    public const ENDPOINT      = 'endpoint';
    public const REQUEST_DATA  = 'request_data';
    public const RESPONSE_DATA = 'response_data';
    public const STATUS_CODE   = 'status_code';
    public const UPDATED       = 'updated';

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
     * @param string $endpoint
     * @return self
     */
    public function setEndpoint(string $endpoint): self;

    /**
     * @return string
     */
    public function getEndpoint(): string;

    /**
     * @param string|null $requestData
     * @return self
     */
    public function setRequestData(?string $requestData): self;

    /**
     * @return string|null
     */
    public function getRequestData(): ?string;

    /**
     * @param string|null $responseData
     * @return self
     */
    public function setResponseData(?string $responseData): self;

    /**
     * @return string|null
     */
    public function getResponseData(): ?string;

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
