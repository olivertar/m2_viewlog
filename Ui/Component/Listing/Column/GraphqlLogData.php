<?php
namespace Orangecat\ViewLog\Ui\Component\Listing\Column;

use Magento\Framework\View\Element\UiComponent\ContextInterface;
use Magento\Framework\View\Element\UiComponentFactory;
use Magento\Ui\Component\Listing\Columns\Column;

class GraphqlLogData extends Column
{
    /**
     * @param ContextInterface $context
     * @param UiComponentFactory $uiComponentFactory
     * @param array $components
     * @param array $data
     */
    public function __construct(
        ContextInterface $context,
        UiComponentFactory $uiComponentFactory,
        array $components = [],
        array $data = []
    ) {
        parent::__construct($context, $uiComponentFactory, $components, $data);
    }

    /**
     * Prepare Data Source
     *
     * @param array $dataSource
     * @return array
     */
    public function prepareDataSource(array $dataSource)
    {
        if (isset($dataSource['data']['items'])) {
            $fieldName = $this->getData('name');
            foreach ($dataSource['data']['items'] as & $item) {
                if (isset($item[$fieldName])) {
                    // Raw data for the popup
                    $item[$fieldName . '_raw'] = $item[$fieldName];
                    
                    if ($fieldName === 'response' || $fieldName === 'response_data') {
                        // Show a static "View" link specifically for response/large data
                        $item[$fieldName] = (string)__( 'View' );
                    } else {
                        // Truncated data for the grid (e.g., query, variables, endpoint)
                        if (strlen((string)$item[$fieldName]) > 255) {
                            $item[$fieldName] = substr((string)$item[$fieldName], 0, 255) . '...';
                        }
                    }
                }
            }
        }

        return $dataSource;
    }
}
