<?php
namespace Ccc\Test\Model;

use Magento\Framework\Model\AbstractModel;

class UserData extends AbstractModel
{
    protected function _construct()
    {
        $this->_init(\Ccc\Test\Model\ResourceModel\UserData::class);
    }
}