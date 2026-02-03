<?php

namespace Orangecat\ViewLog\Model\ResourceModel\RestLog;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    /**
     * @var string
     */
    protected $_idFieldName = 'log_id';

    /**
     * @return void
     */
    protected function _construct()
    {
        $this->_init(
            \Orangecat\ViewLog\Model\RestLog::class,
            \Orangecat\ViewLog\Model\ResourceModel\RestLog::class
        );
    }
}
