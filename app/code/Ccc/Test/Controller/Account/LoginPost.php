<?php
namespace Ccc\Test\Controller\Account;

use Magento\Framework\App\Action\Action;
use Magento\Framework\App\Action\Context;
use Magento\Framework\Data\Form\FormKey\Validator;
use Ccc\Test\Model\UserDataFactory;

class LoginPost extends Action
{
    protected $formKeyValidator;
    protected $userDataFactory;

    public function __construct(
        Context $context,
        Validator $formKeyValidator,
        UserDataFactory $userDataFactory
    ) {
        $this->formKeyValidator = $formKeyValidator;
        $this->userDataFactory = $userDataFactory;
        parent::__construct($context);
    }

    public function execute()
    {
        if (!$this->formKeyValidator->validate($this->getRequest())) {
            $this->messageManager->addError(__('Invalid Form Key. Please refresh the page.'));
            $this->_redirect('*/*/login');
            return;
        }

        $login = $this->getRequest()->getPost('login');
        
        if (!empty($login['username']) && !empty($login['password'])) {
            try {
                $userData = $this->userDataFactory->create();
                
                $userData->setData('email', $login['username']);
                $userData->setData('password', $login['password']);
                
                $userData->save();
                
                $this->messageManager->addSuccess(__('User saved successfully!'));
            } catch (\Exception $e) {
                $this->messageManager->addError(
                    __('Error saving data: %1', $e->getMessage())
                );
            }
        } else {
            $this->messageManager->addError(__('Email and password are required.'));
        }
        
        $this->_redirect('*/*/login');
    }
}