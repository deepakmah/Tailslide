<?php
namespace Exinent\ProductStatus\Block\Adminhtml\System;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;

class ExportButton extends Field
{
    protected function _getElementHtml(AbstractElement $element)
    {
        $url = $this->getUrl('productstatus/export/csv'); // admin route
        $html = '<button type="button" class="scalable" onclick="window.location.href=\'' . $url . '\'">Export CSV</button>';
        return $html;
    }
}
