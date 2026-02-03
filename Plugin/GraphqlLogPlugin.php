<?php

namespace Orangecat\ViewLog\Plugin;

use Orangecat\ViewLog\Model\Config;
use Magento\Framework\App\RequestInterface;
use Magento\Framework\App\Response\Http as HttpResponse;
use Magento\GraphQl\Helper\Query\Logger\LogData;
use Magento\Framework\Serialize\SerializerInterface;
use Magento\Framework\App\Request\Http as HttpRequest;

class GraphqlLogPlugin
{
    /** @var Config */
    private $config;

    /** @var SerializerInterface */
    private $serializer;

    /**
     * @param Config $config
     * @param SerializerInterface $serializer
     */
    public function __construct(
        Config $config,
        SerializerInterface $serializer
    ) {
        $this->config = $config;
        $this->serializer = $serializer;
    }

    /**
     * @param LogData $logdata
     * @param array $result
     * @param RequestInterface $request
     * @param array $data
     * @param mixed $schema
     * @param HttpResponse|null $response
     * @return array
     */
    public function afterGetLogData(
        LogData $logdata,
        array $result,
        RequestInterface $request,
        array $data,
        $schema = null,
        ?HttpResponse $response = null
    ): array {
        if (!$this->config->isGraphqlEnabled()) {
            return $result;
        }

        /**
         * The original $data passed by Magento might already contain 'query' and 'variables'
         * but we can also extract them safely from the request if needed.
         */
        $result['query'] = $data['query'] ?? '';
        
        $variables = $data['variables'] ?? null;
        if ($variables === null && $request instanceof HttpRequest) {
            $variables = $this->getVariablesFromRequest($request);
        }

        $result['variables'] = $variables ? $this->serializer->serialize($variables) : null;

        /**
         * Capture the response content and status code if available
         */
        if ($response) {
            $result['response'] = $response->getContent();
            $result['status_code'] = $response->getStatusCode();
        }

        return $result;
    }

    /**
     * @param HttpRequest $request
     * @return array|null
     */
    private function getVariablesFromRequest(HttpRequest $request): ?array
    {
        try {
            if ($request->isPost()) {
                $content = $request->getContent();
                if ($content) {
                    $json = $this->serializer->unserialize($content);
                    return $json['variables'] ?? null;
                }
            } elseif ($request->isGet()) {
                $params = $request->getParams();
                if (isset($params['variables'])) {
                    return $this->serializer->unserialize($params['variables']);
                }
            }
        } catch (\Exception $e) {
            // Silence serialization errors
        }
        return null;
    }
}
