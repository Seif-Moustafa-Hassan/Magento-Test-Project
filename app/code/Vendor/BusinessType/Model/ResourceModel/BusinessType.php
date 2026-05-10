<?php

namespace Vendor\BusinessType\Model\ResourceModel;

use Magento\Framework\Model\ResourceModel\Db\AbstractDb;

class BusinessType extends AbstractDb
{
    protected function _construct()
    {
        $this->_init('business_types', 'id');
    }
}