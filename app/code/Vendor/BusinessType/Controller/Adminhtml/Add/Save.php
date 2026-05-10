<?php

namespace Vendor\BusinessType\Controller\Adminhtml\Add;

use Magento\Backend\App\Action;
use Vendor\BusinessType\Model\BusinessTypeFactory;
use Magento\Framework\App\ResourceConnection;

class Save extends Action
{
    protected $businessTypeFactory;
    protected $resource;

    public function __construct(
        Action\Context $context,
        BusinessTypeFactory $businessTypeFactory,
        ResourceConnection $resource
    ) {
        parent::__construct($context);
        $this->businessTypeFactory = $businessTypeFactory;
        $this->resource = $resource;
    }

    public function execute()
    {
        $name = trim($this->getRequest()->getParam('name'));

        // 🔴 REQUIRED VALIDATION
        if (!$name) {
            $this->messageManager->addErrorMessage(__('Name is required'));
            return $this->_redirect('businesstype/add/index');
        }

        // 🔴 LENGTH VALIDATION
        if (strlen($name) > 50) {
            $this->messageManager->addErrorMessage(__('Name cannot exceed 50 characters'));
            return $this->_redirect('businesstype/add/index');
        }

        // 🔴 DUPLICATE CHECK
        $connection = $this->resource->getConnection();
        $table = $this->resource->getTableName('business_types');

        $exists = $connection->fetchOne(
            $connection->select()
                ->from($table, 'id')
                ->where('LOWER(name) = ?', strtolower($name))
                ->limit(1)
        );

        if ($exists) {
            $this->messageManager->addErrorMessage(__('This Business Type already exists'));
            return $this->_redirect('businesstype/add/index');
        }

        try {
            // 🔵 SAVE
            $model = $this->businessTypeFactory->create();
            $model->setData('name', $name);
            $model->save();

            $this->messageManager->addSuccessMessage(__('Business Type added successfully'));

            return $this->_redirect('businesstype/index/index');

        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Something went wrong'));
            return $this->_redirect('businesstype/add/index');
        }
    }
}