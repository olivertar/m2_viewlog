<?php

namespace Orangecat\ViewLog\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class RestLog extends AbstractDb
{
    /**
     * @return void
     */
    protected function _construct()
    {
        $this->_init('orangecat_rest_log', 'log_id');
    }
}
