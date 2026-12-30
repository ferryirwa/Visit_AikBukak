<?php foreach (['id'=>'Bahasa Indonesia', 'en'=>'English (opsional)'] as $editorLang=>$editorLabel): ?>
  <fieldset class="editor-fields">
    <legend><?= e($editorLabel) ?></legend>
    <div class="form-grid">
      <?php foreach (editor_fields($entity) as $field=>$label): ?>
        <div class="full">
          <label for="detail-<?= e($editorLang . '-' . $field) ?>"><?= e($label) ?></label>
          <textarea id="detail-<?= e($editorLang . '-' . $field) ?>" class="form-control" rows="<?= $field === 'itinerary' ? 6 : 3 ?>" name="details[<?= e($editorLang) ?>][<?= e($field) ?>]"><?= e((string)($details[$editorLang][$field] ?? '')) ?></textarea>
        </div>
      <?php endforeach; ?>
    </div>
  </fieldset>
<?php endforeach; ?>
