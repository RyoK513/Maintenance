<?php
declare(strict_types=1);

namespace Maintenance\View\Helper;

use Cake\ORM\TableRegistry;
use Cake\View\Helper;

/**
 * Maintenance Baser Helper
 */
class MaintenanceHelper extends Helper
{

    /**
     * Helper
     * @var array
     */

    /**
     * isMaintenance
     * @return bool
     */
    public function isMaintenance($id)
    {
        $MaintenancePages = TableRegistry::getTableLocator()->get('Maintenance.MaintenancePages');
        $maintenancePage = $MaintenancePages->find()
            ->where(['MaintenancePages.page_id' => $id])
            ->first();

        if ($maintenancePage) {
            return true;
        } else {
            return false;
        }
    }

}
