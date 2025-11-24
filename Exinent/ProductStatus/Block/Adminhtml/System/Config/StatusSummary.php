<?php
namespace Exinent\ProductStatus\Block\Adminhtml\System\Config;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\App\ResourceConnection;

class StatusSummary extends Field
{
    protected $resource;

    public function __construct(
        \Magento\Backend\Block\Template\Context $context,
        ResourceConnection $resource,
        array $data = []
    ) {
        $this->resource = $resource;
        parent::__construct($context, $data);
    }

    protected function _getElementHtml(AbstractElement $element)
    {
        $connection = $this->resource->getConnection();
        $table = $this->resource->getTableName('exinent_product_status_summary');

        $logs = $connection->fetchAll(
            "SELECT * FROM {$table} ORDER BY cron_run_at DESC LIMIT 10"
        );

        if (!$logs) {
            return '<b>No product status summary found.</b>';
        }

        $html = "<table style='border-collapse: collapse; width:100%;'>
                    <tr>
                        <th style='border:1px solid #ccc;padding:6px;'>Cron Run Time</th>
                        <th style='border:1px solid #ccc;padding:6px;'>Total Enabled</th>
                        <th style='border:1px solid #ccc;padding:6px;'>Total Disabled</th>
                    </tr>";

        foreach ($logs as $log) {
            $html .= "<tr>
                        <td style='border:1px solid #ccc;padding:6px;'>{$log['cron_run_at']}</td>
                        <td style='border:1px solid #ccc;padding:6px;color:green;'>{$log['total_enabled']}</td>
                        <td style='border:1px solid #ccc;padding:6px;color:red;'>{$log['total_disabled']}</td>
                      </tr>";
        }

        $html .= "</table>";

        return $html;
    }
}
