<?php
namespace Ccc\Test\Controller\Adminhtml\UserData;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Ccc\Test\Model\UserDataFactory;

class Delete extends Action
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
        $id = $this->getRequest()->getParam('id');
        $resultRedirect = $this->resultRedirectFactory->create();

        if ($id) {
            try {
                $model = $this->userDataFactory->create();
                $model->load($id);
                $model->delete();
                $this->messageManager->addSuccessMessage(__('Record deleted successfully.'));
            } catch (\Exception $e) {
                $this->messageManager->addErrorMessage($e->getMessage());
            }
        }

        return $resultRedirect->setPath('*/*/');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Ccc_Test::userdata');
    }
}