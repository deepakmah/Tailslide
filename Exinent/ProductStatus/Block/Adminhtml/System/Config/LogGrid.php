<?php
namespace Exinent\ProductStatus\Block\Adminhtml\System\Config;

use Magento\Config\Block\System\Config\Form\Field;
use Magento\Framework\Data\Form\Element\AbstractElement;
use Magento\Framework\App\ResourceConnection;

class LogGrid extends Field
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

    public function render(AbstractElement $element)
    {
        $connection = $this->resource->getConnection();
        $table = $this->resource->getTableName('exinent_product_status_log');

        // Get last 10 product status changes
        $rows = $connection->fetchAll("
            SELECT product_id, 
                   old_status, 
                   new_status, 
                   status_changed_at,
                   change_type
            FROM {$table}
            ORDER BY status_changed_at DESC
            LIMIT 10
        ");

        if (!$rows) {
            return "<p>No logs found.</p>";
        }

        $html = '<table style="width:100%;border:1px solid #ccc;border-collapse:collapse;">';
        $html .= '<tr>
                    <th style="border:1px solid #ccc;padding:5px;">Product ID</th>
                    <th style="border:1px solid #ccc;padding:5px;">Old Status</th>
                    <th style="border:1px solid #ccc;padding:5px;">New Status</th>
                    <th style="border:1px solid #ccc;padding:5px;">Change Type</th>
                    <th style="border:1px solid #ccc;padding:5px;">Changed At</th>
                  </tr>';

        foreach ($rows as $row) {
            $oldStatusLabel = ($row['old_status'] === null) ? 'New Product' : ($row['old_status'] == 1 ? 'Enabled' : 'Disabled');
            $newStatusLabel = $row['new_status'] == 1 ? 'Enabled' : 'Disabled';
            $changeTypeLabel = ucwords(str_replace('_', ' ', $row['change_type']));
            
            $html .= '<tr>';
            $html .= '<td style="border:1px solid #ccc;padding:5px;">' . $row['product_id'] . '</td>';
            $html .= '<td style="border:1px solid #ccc;padding:5px;color:' . (($row['old_status'] === null) ? 'blue' : ($row['old_status'] ? 'green' : 'red')) . ';">' . $oldStatusLabel . '</td>';
            $html .= '<td style="border:1px solid #ccc;padding:5px;color:' . ($row['new_status'] ? 'green' : 'red') . ';">' . $newStatusLabel . '</td>';
            $html .= '<td style="border:1px solid #ccc;padding:5px;">' . $changeTypeLabel . '</td>';
            $html .= '<td style="border:1px solid #ccc;padding:5px;">' . $row['status_changed_at'] . '</td>';
            $html .= '</tr>';
        }

        $html .= '</table>';

        return $html;
    }
}
