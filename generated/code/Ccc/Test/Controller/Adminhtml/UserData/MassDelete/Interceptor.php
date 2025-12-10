<?php
namespace Ccc\Test\Controller\Adminhtml\UserData\MassDelete;

/**
 * Interceptor class for @see \Ccc\Test\Controller\Adminhtml\UserData\MassDelete
 */
class Interceptor extends \Ccc\Test\Controller\Adminhtml\UserData\MassDelete implements \Magento\Framework\Interception\InterceptorInterface
{
    use \Magento\Framework\Interception\Interceptor;

    public function __construct(\Magento\Backend\App\Action\Context $context, \Ccc\Test\Model\UserDataFactory $userDataFactory)
    {
        $this->___init();
        parent::__construct($context, $userDataFactory);
    }

    /**
     * {@inheritdoc}
     */
    public function execute()
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'execute');
        return $pluginInfo ? $this->___callPlugins('execute', func_get_args(), $pluginInfo) : parent::execute();
    }

    /**
     * {@inheritdoc}
     */
    public function dispatch(\Magento\Framework\App\RequestInterface $request)
    {
        $pluginInfo = $this->pluginList->getNext($this->subjectType, 'dispatch');
        return $pluginInfo ? $this->___callPlugins('dispatch', func_get_args(), $pluginInfo) : parent::dispatch($request);
    }
}
