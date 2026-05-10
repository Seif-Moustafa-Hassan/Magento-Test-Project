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
        $this->session = $session;
    }

    public function execute()
    {
        $connection = $this->resource->getConnection();

        $businessIds = $this->getRequest()->getParam('business_type_id');
        $emails      = $this->getRequest()->getParam('customer_email');
        $salesList   = $this->getRequest()->getParam('sales');

        $customerTable = $this->resource->getTableName('customer_entity');
        $businessTable = $this->resource->getTableName('business_types');

        $results = [];

        if (!is_array($businessIds)) {
            return $this->_redirect('businesstype/link/index');
        }

        foreach ($businessIds as $index => $businessId) {

            $email = strtolower(trim($emails[$index] ?? ''));
            $sales = $salesList[$index] ?? null;

            // 🔎 get business name (for report)
            $businessName = $connection->fetchOne(
                $connection->select()
                    ->from($businessTable, 'name')
                    ->where('id = ?', $businessId)
            );

            // ❌ validation
            if (!$email || !$sales) {
                $results[] = [
                    'business' => $businessName,
                    'email' => $email,
                    'sales' => $sales,
                    'status' => 'Missing data'
                ];
                continue;
            }

            // 🔎 find customer
            $customerId = $connection->fetchOne(
                $connection->select()
                    ->from($customerTable, 'entity_id')
                    ->where('LOWER(email) = ?', $email)
                    ->limit(1)
            );

            if (!$customerId) {
                $results[] = [
                    'business' => $businessName,
                    'email' => $email,
                    'sales' => $sales,
                    'status' => 'Email not found'
                ];
                continue;
            }

            // 🔎 current assignment
            $currentCustomer = $connection->fetchOne(
                $connection->select()
                    ->from($businessTable, 'customer_id')
                    ->where('id = ?', $businessId)
            );

            if ((int)$currentCustomer === (int)$customerId) {
                $results[] = [
                    'business' => $businessName,
                    'email' => $email,
                    'sales' => $sales,
                    'status' => 'Already linked'
                ];
                continue;
            }

            // ✅ update
            $connection->update(
                $businessTable,
                [
                    'customer_id' => $customerId,
                    'sales'       => $sales
                ],
                ['id = ?' => $businessId]
            );

            $results[] = [
                'business' => $businessName,
                'email' => $email,
                'sales' => $sales,
                'status' => 'Linked successfully'
            ];
        }

        // 💾 store results in session
        $this->session->setLinkResults($results);

        return $this->_redirect('businesstype/link/index');
    }
}