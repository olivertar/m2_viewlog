<?php
namespace Orangecat\ViewLog\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class GraphqlLog extends AbstractDb
{
    /**
     * @return void
     */
    protected function _construct()
    {
        $this->_init('orangecat_graphql_log', 'log_id');
    }
}
