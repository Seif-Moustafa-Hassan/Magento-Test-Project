<?php

namespace Vendor\BusinessType\Model;

use Magento\Framework\Model\AbstractModel;

class BusinessType extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\Vendor\BusinessType\Model\ResourceModel\BusinessType::class);
    }
}