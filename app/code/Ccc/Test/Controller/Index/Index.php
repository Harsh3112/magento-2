<?php

namespace Ccc\Test\Controller\Index;

use Magento\Framework\App\Action\HttpGetActionInterface;

class Index implements HttpGetActionInterface
{
    public function execute()
    {
        echo 'harsh Parmar';die; 
    }
}