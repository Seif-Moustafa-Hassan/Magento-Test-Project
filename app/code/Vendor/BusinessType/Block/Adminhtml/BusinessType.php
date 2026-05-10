<?php

namespace Vendor\BusinessType\Block\Adminhtml;

use Magento\Backend\Block\Template;
use Magento\Framework\App\ResourceConnection;

class BusinessType extends Template
{
    private $resourceConnection;

    public function __construct(
        Template\Context $context,
        ResourceConnection $resourceConnection,
        array $data = []
    ) {
        parent::__construct($context, $data);
        $this->resourceConnection = $resourceConnection;
    }

    public function getBusinessTypes()
    {
        //die('BLOCK IS WORKING');

        $connection = $this->resourceConnection->getConnection();

        //$tableName = $connection->getTableName('business_types');

        $sql = "SELECT * FROM business_types";

        return $connection->fetchAll($sql);
    }
}