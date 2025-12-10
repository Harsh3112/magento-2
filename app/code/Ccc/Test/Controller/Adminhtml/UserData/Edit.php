<?php
namespace Ccc\Test\Controller\Adminhtml\UserData;

use Magento\Backend\App\Action;
use Magento\Backend\App\Action\Context;
use Magento\Framework\View\Result\PageFactory;

class Edit extends Action
{
    protected $resultPageFactory;

    public function __construct(
        Context $context,
        PageFactory $resultPageFactory
    ) {
        $this->resultPageFactory = $resultPageFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        $id = $this->getRequest()->getParam('id');
        $resultPage = $this->resultPageFactory->create();
        $resultPage->setActiveMenu('Ccc_Test::userdata');
        $resultPage->getConfig()->getTitle()->prepend(__('Edit User Data'));
        
        // For now, just show a message
        $this->messageManager->addNoticeMessage(__('Edit functionality coming soon! ID: ' . $id));
        
        return $this->resultRedirectFactory->create()->setPath('*/*/');
    }

    protected function _isAllowed()
    {
        return $this->_authorization->isAllowed('Ccc_Test::userdata');
    }
}