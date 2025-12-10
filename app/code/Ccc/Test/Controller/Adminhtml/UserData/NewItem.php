<?php

namespace Ccc\Test\Controller\Adminhtml\UserData;

use Ccc\Test\Controller\Adminhtml\UserData\Index;

class NewAction extends Index
{
    public function execute()
    {
        $resultRedirect = $this->resultRedirectFactory->create();
        return $resultRedirect->setPath('*/*/edit');
    }
}
 