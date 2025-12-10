<?php
namespace Ccc\Test\Model\ResourceModel\UserData;

use Magento\Framework\Model\ResourceModel\Db\Collection\AbstractCollection;
use Ccc\Test\Model\UserData as Model;
use Ccc\Test\Model\ResourceModel\UserData as ResourceModel;

class Collection extends AbstractCollection
{
    protected $_idFieldName = 'entity_id';

    protected function _construct()
    {
        $this->_init(
            Model::class,
            ResourceModel::class
        );
    }
}