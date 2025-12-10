<?php
namespace Ccc\Test\Controller\Adminhtml\UserData;

use Magento\Backend\App\Action;
use Magento\Framework\Controller\ResultFactory;
use Magento\Framework\App\ResourceConnection;
use Magento\Backend\App\Action\Context;
use Ccc\Test\Model\UserDataFactory;

class MassDelete extends Action
{
    protected $userDataFactory;

    public function __construct(
        Context $context,
        UserDataFactory $userDataFactory
    ) {
        $this->userDataFactory = $userDataFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $selectedIds = $this->getRequest()->getParam('selected');
        $resultRedirect = $this->resultRedirectFactory->create();

        if (!is_array($selectedIds) || empty($selectedIds)) {
            $this->messageManager->addErrorMessage(__('Please select records to delete.'));
            return $resultRedirect->setPath('*/*/index');
        }

        try {
            foreach ($selectedIds as $id) {
                $model = $this->userDataFactory->create()->load($id);
                if ($model->getId()) {
                    $model->delete();
                }
            }

            $this->messageManager->addSuccessMessage(
                __('A total of %1 record(s) were deleted.', count($selectedIds))
            );

        } catch (\Exception $e) {
            $this->messageManager->addErrorMessage(__('Error: %1', $e->getMessage()));
        }

        return $resultRedirect->setPath('*/*/index');
    }
}