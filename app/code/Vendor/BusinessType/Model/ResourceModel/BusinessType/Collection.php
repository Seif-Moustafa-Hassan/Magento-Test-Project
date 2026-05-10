<?php

namespace Vendor\BusinessType\Model\ResourceModel\BusinessType;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;

class Collection extends AbstractCollection
{
    protected function _construct()
    {
        $this->_init(
            \Vendor\BusinessType\Model\BusinessType::class,
            \Vendor\BusinessType\Model\ResourceModel\BusinessType::class
        );
    }
}