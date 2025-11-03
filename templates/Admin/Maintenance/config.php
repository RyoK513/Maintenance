<?php
$tree = $this->BcContents->getTree();
foreach ($tree as $content) {
  $options[$content->id] = str_repeat('－', $content->level) . $content->title;
}
?>
<p>メンテナンス表示したいページを選択してください</p>
<?php echo $this->BcAdminForm->create($maintenance) ?>
<div class="bca-section maintenance" data-bca-section-type="form-group">
  <table>
    <tr>
      <th>
        <?php echo $this->BcAdminForm->label('page_id', __d('baser_core', '公開中のコンテンツ')) ?>&nbsp;
      </th>
      <td>
        <?php echo $this->BcAdminForm->control('page_id', ['type' => 'multiCheckbox', 'options' => $options]) ?>
      </td>
    <tr>

    <tr>
      <th>
        <?php echo $this->BcAdminForm->label('message', __d('baser_core', 'メンテナンスメッセージ')) ?>&nbsp;
      </th>
      <td>
        <?php echo $this->BcAdminForm->control('message', ['type' => 'textarea', 'options' => $options]) ?>
      </td>
    <tr>

    <tr>
      <th>
        <?php echo $this->BcAdminForm->label('endtime', __d('baser_core', '終了予定時刻')) ?>&nbsp;
      </th>
      <td>
        <?php
        $value = '';
        if (!empty($maintenance->endtime)) {
          $value = $maintenance->endtime->format('Y-m-d\TH:i');
        }

        echo $this->BcAdminForm->control('endtime', [
          'type' => 'datetime-local',
          'value' => $value,
          'required' => true,
          'templates' => ['inputContainer' => '<div class="input {{required}}">{{content}}</div>']
        ]);
        ?>
      </td>
    <tr>
  </table>

  <div class="bca-actions">
    <?php echo $this->BcAdminForm->submit(__d('baser_core', '保存'), ['class' => 'bca-btn', 'data-bca-btn-type' => 'save']) ?>
  </div>
</div>
<?php echo $this->BcAdminForm->end() ?>