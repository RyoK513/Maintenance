<?php

declare(strict_types=1);

namespace Maintenance\Event;

use BaserCore\Event\BcViewEventListener;
use Cake\Event\Event;
use Cake\ORM\TableRegistry;

/**
 * Maintenance View Event Listener
 */
class MaintenanceViewEventListener extends BcViewEventListener
{

    /**
     * events
     * @var string[]
     */
    public $events = [
        'beforeRender'
    ];

    /**
     * 処理対象とするコントローラー
     *
     * @var array
     */
    private $targetController = [
        'Pages',
        'Blog',
        'ContentFolders',
        'Mail',
        'CustomContent'
    ];

    /**
     * users before render
     * @param Event $event
     */
    public function beforeRender(Event $event): void
    {
        $view = $event->getSubject();

        // ヘルパーがロードされていなければロード
        if (!$view->helpers()->has('Maintenance.Maintenance')) {
            $view->loadHelper('Maintenance.Maintenance');
        }

        $entityId = $view->getRequest()->getParam('entityId');
        if (!$entityId) {
            return;
        }

        $controller = $view->getRequest()->getParam('controller');
        if (!in_array($controller, $this->targetController)) {
            return;
        }

        $contentTypes = [
            'Pages' => 'Page',
            'Blog' => 'BlogContent',
            'ContentFolders' => 'ContentFolder',
            'Mail' => 'MailContent',
            'CustomContent' => 'CustomContent'
        ];

        $content = $view->BcBaser->getContentByEntityId($entityId, $contentTypes[$controller]);

        $maintenance = $view->Maintenance->isMaintenance($content->id);

        if ($maintenance) {
            $maintenancePageTable = TableRegistry::getTableLocator()->get('Maintenance.MaintenancePages');
            $maintenancePage = $maintenancePageTable->find()
                ->first();

            $maintenanceEndtime = $maintenancePage->endtime ? $maintenancePage->endtime->i18nFormat('yyyy年MM月dd日 HH:mm') : '';

            $view->set('maintenanceMessage', $maintenancePage->message);
            $view->set('maintenanceEndtime', $maintenanceEndtime);

            $view->setLayout('Maintenance.maintenance');
        }
        return;
    }
}
