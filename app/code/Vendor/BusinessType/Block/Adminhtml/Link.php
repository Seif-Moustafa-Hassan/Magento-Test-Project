<?php

namespace Vendor\BusinessType\Block\Adminhtml;

use Magento\Backend\Block\Template;
use Magento\Backend\Model\Session as BackendSession;
use Magento\Framework\App\ResourceConnection;

class Link extends Template
{
    protected $resource;
    protected $session;

    public function __construct(
        Template\Context $context,
        ResourceConnection $resource,
        BackendSession $session,
        array $data = []
    ) {
        $this->resource = $resource;
        $this->session = $session;
        parent::__construct($context, $data);
    }

    public function getBusinessTypes()
    {
        return $this->resource->getConnection()
            ->fetchAll("SELECT * FROM business_types");
    }

    public function getResults()
    {
        $results = $this->session->getLinkResults();
        $this->session->unsLinkResults();
        return $results ?? [];
    }

    public function getCustomers()
    {
        return $this->resource->getConnection()
        ->fetchAll("
            SELECT entity_id, email
            FROM customer_entity
            ORDER BY email ASC
        ");
    }
}