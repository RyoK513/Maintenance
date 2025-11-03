<?php

namespace Maintenance\Controller\Admin;

use Cake\Chronos\Chronos;
use Cake\ORM\TableRegistry;

/**
 * MaintenanceController
 *
 * @property  MaintenancePages $MaintenancePages
 */
class MaintenanceController extends \BaserCore\Controller\Admin\BcAdminAppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->MaintenancePages = TableRegistry::getTableLocator()->get('Maintenance.MaintenancePages');
    }

    public function config()
    {
        if ($this->request->getData()) {
            $data = $this->request->getData();

            $this->MaintenancePages->deleteAll([]);

            $pageIds = '';
            foreach ($data['page_id'] as $key => $pageId) {
                $pageIds .= $pageId;
                if ($key !== array_key_last($data['page_id'])) {
                    $pageIds .= ',';
                }
            }

            if (!empty($data['endtime'])) {
                $dt = Chronos::createFromFormat('Y-m-d\TH:i', $data['endtime']);
                $data['endtime'] = $dt;
            }


            $maintenance = $this->MaintenancePages->newEntity([
                'page_id' => $pageIds,
                'message' => $data['message'],
                'endtime' => $data['endtime']
            ]);

            if ($this->MaintenancePages->save($maintenance)) {
                $this->Flash->success('保存しました');
            } else {
                $this->Flash->error('保存に失敗しました');
            }
        } else {
            $maintenance = $this->MaintenancePages->find()->first();
        }

        $maintenance->page_id = explode(',', $maintenance->page_id ?? '');

        $this->set(compact('maintenance'));
    }
}
