<?php

namespace Vendor\BusinessType\Controller\Adminhtml\Link;

use Magento\Backend\App\Action;
use Magento\Framework\App\ResourceConnection;
use Magento\Backend\Model\Session as BackendSession;

class Save extends Action
{
    protected $resource;
    protected $session;

    public function __construct(
        Action\Context $context,
        ResourceConnection $resource,
        BackendSession $session
    ) {
        parent::__construct($context);

        $this->resource = $resource;
        $this->session  = $session;
    }

    public function execute()
    {
        $connection = $this->resource->getConnection();

        $businessIds = $this->getRequest()->getParam('business_type_id');
        $customerIds = $this->getRequest()->getParam('customer_id');
        $salesList   = $this->getRequest()->getParam('sales');

        $customerTable = $this->resource->getTableName('customer_entity');
        $businessTable = $this->resource->getTableName('business_types');

        if (!is_array($businessIds)) {
            return $this->_redirect('businesstype/link/index');
        }

        $hasError = false;
        $errorMessages = [];

        foreach ($businessIds as $index => $businessId) {

            $customerId = $customerIds[$index] ?? null;
            $sales      = $salesList[$index] ?? null;

            $customerId = ($customerId === '' ? null : $customerId);
            $sales      = ($sales === '' ? null : $sales);

            // -----------------------------
            // CASE 1: BOTH NULL → UPDATE NULL (NOT SKIP)
            // -----------------------------
            if ($customerId === null && ($sales === null || $sales == 0)) {

                $connection->update(
                    $businessTable,
                    [
                        'customer_id' => null,
                        'sales'       => null
                    ],
                    ['id = ?' => $businessId]
                );

                continue;
            }

            // -----------------------------
            // CASE 2: sales without customer → ERROR
            // -----------------------------
            if ($customerId === null && $sales !== null && $sales != 0) {
                $hasError = true;
                $errorMessages[] = 'Please select a client.';
                continue;
            }

            // -----------------------------
            // CASE 3: invalid sales
            // -----------------------------
            if ($sales !== null && (!is_numeric($sales) || $sales < 0)) {
                $hasError = true;
                $errorMessages[] = 'Sales must be a number greater than zero.';
                continue;
            }

            // -----------------------------
            // CASE 4: validate customer exists
            // -----------------------------
            if ($customerId !== null) {

                $exists = $connection->fetchOne(
                    $connection->select()
                        ->from($customerTable, 'entity_id')
                        ->where('entity_id = ?', $customerId)
                        ->limit(1)
                );

                if (!$exists) {
                    $hasError = true;
                    $errorMessages[] = 'Invalid customer selected.';
                    continue;
                }
            }

            // -----------------------------
            // CASE 5: UPDATE
            // -----------------------------
            if ($customerId !== null) {
                $connection->update(
                    $businessTable,
                    [
                        'customer_id' => $customerId,
                        'sales'       => $sales
                    ],
                    ['id = ?' => $businessId]
                );
            }
        }

        // -----------------------------
        // ERROR HANDLING
        // -----------------------------
        if ($hasError) {

            foreach (array_unique($errorMessages) as $msg) {
                $this->messageManager->addErrorMessage(__($msg));
            }

            return $this->_redirect('businesstype/link/index');
        }

        // -----------------------------
        // SUCCESS
        // -----------------------------
        $this->messageManager->addSuccessMessage(__('Submitted successfully'));

        return $this->_redirect('businesstype/link/index');
    }
}