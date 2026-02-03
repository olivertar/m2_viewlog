<?php

namespace Orangecat\ViewLog\Plugin;

use Magento\Webapi\Controller\Rest;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\ResponseInterface;
use Orangecat\ViewLog\Logger\RestLogger;

class RestLogPlugin
{
    /** @var RestLogger */
    private $restLogger;

    /**
     * @param RestLogger $restLogger
     */
    public function __construct(RestLogger $restLogger)
    {
        $this->restLogger = $restLogger;
    }

    /**
     * @param Rest $subject
     * @param ResponseInterface $result
     * @param RequestInterface $request
     * @return ResponseInterface
     */
    public function afterDispatch(Rest $subject, $result, RequestInterface $request)
    {
        $data = [
            'method' => $request->getMethod(),
            'endpoint' => $request->getRequestUri(),
            'status_code' => $result->getStatusCode(),
            'request_data' => $this->getRequestData($request),
            'response_data' => $result->getContent()
        ];

        $this->restLogger->execute($data);

        return $result;
    }

    /**
     * @param RequestInterface $request
     * @return string|null
     */
    private function getRequestData(RequestInterface $request)
    {
        $params = $request->getParams();
        if (empty($params)) {
            $content = $request->getContent();
            return $content ?: null;
        }
        return json_encode($params);
    }
}
