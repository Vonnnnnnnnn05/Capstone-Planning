<?php
declare(strict_types=1);

require_once __DIR__ . '/layout.php';

function count_table(string $table, ?string $where = null): int
{
    try {
        $sql = 'SELECT COUNT(*) FROM ' . $table . ($where ? ' WHERE ' . $where : '');
        return (int) db()->query($sql)->fetchColumn();
    } catch (Throwable) {
        return 0;
    }
}

function fetch_rows(string $table, string $orderBy = 'id DESC', int $limit = 100): array
{
    try {
        $statement = db()->query('SELECT * FROM ' . $table . ' ORDER BY ' . $orderBy . ' LIMIT ' . $limit);
        return $statement->fetchAll();
    } catch (Throwable) {
        return [];
    }
}

function sum_table(string $table, string $column, ?string $where = null): float
{
    try {
        $sql = 'SELECT COALESCE(SUM(' . $column . '), 0) FROM ' . $table . ($where ? ' WHERE ' . $where : '');
        return (float) db()->query($sql)->fetchColumn();
    } catch (Throwable) {
        return 0.0;
    }
}

function insert_row(string $table, array $fields): int
{
    $columns = array_keys($fields);
    $placeholders = array_map(static fn (string $column): string => ':' . $column, $columns);
    $sql = 'INSERT INTO ' . $table . ' (' . implode(', ', $columns) . ') VALUES (' . implode(', ', $placeholders) . ')';
    db()->prepare($sql)->execute($fields);

    return (int) db()->lastInsertId();
}

function update_row(string $table, int $id, array $fields): void
{
    $assignments = array_map(static fn (string $column): string => $column . ' = :' . $column, array_keys($fields));
    $fields['id'] = $id;
    db()->prepare('UPDATE ' . $table . ' SET ' . implode(', ', $assignments) . ' WHERE id = :id')->execute($fields);
}

function delete_row(string $table, int $id): void
{
    db()->prepare('DELETE FROM ' . $table . ' WHERE id = :id')->execute(['id' => $id]);
}

function render_crud_page(array $config): void
{
    require_auth($config['roles']);

    $table = $config['table'];
    $title = $config['title'];
    $active = $config['active'];
    $fields = $config['fields'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        verify_csrf();
        $action = $_POST['action'] ?? 'create';

        try {
            if ($action === 'delete') {
                delete_row($table, (int) ($_POST['id'] ?? 0));
                flash('success', $title . ' record deleted.');
            } else {
                $data = [];
                foreach ($fields as $field) {
                    if (($field['readonly'] ?? false) && $action !== 'create') {
                        continue;
                    }
                    $name = $field['name'];
                    $value = trim((string) ($_POST[$name] ?? ''));
                    if (($field['required'] ?? false) && $value === '') {
                        throw new RuntimeException($field['label'] . ' is required.');
                    }
                    $data[$name] = $value === '' ? null : $value;
                }

                if (isset($config['before_save']) && is_callable($config['before_save'])) {
                    $data = $config['before_save']($data, $action, (int) ($_POST['id'] ?? 0));
                }

                if ($action === 'update') {
                    $recordId = (int) ($_POST['id'] ?? 0);
                    update_row($table, $recordId, $data);
                    flash('success', $title . ' record updated.');
                } else {
                    $recordId = insert_row($table, $data);
                    flash('success', $title . ' record created.');
                }

                if (isset($config['after_save']) && is_callable($config['after_save'])) {
                    $config['after_save']($data, $action, $recordId);
                }
            }
        } catch (Throwable $exception) {
            flash('error', $exception->getMessage());
        }

        redirect($config['self']);
    }

    $rows = fetch_rows($table, $config['order_by'] ?? 'id DESC');

    render_app_shell_start($title, $active);
    ?>
    <section class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div>
            <p class="text-sm font-bold uppercase text-brand"><?= e($config['phase'] ?? 'Module') ?></p>
            <h2 class="text-2xl font-black"><?= e($title) ?></h2>
            <p class="mt-1 text-slate-600"><?= e($config['description'] ?? '') ?></p>
        </div>
        <button class="btn-primary" type="button" data-modal-open="createModal">
            <i class="fa-solid fa-plus"></i>
            Add Record
        </button>
    </section>

    <section class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200">
                <thead class="bg-slate-50">
                <tr>
                    <?php foreach ($fields as $field): ?>
                        <th class="px-4 py-3 text-left text-xs font-black uppercase text-slate-500"><?= e($field['label']) ?></th>
                    <?php endforeach; ?>
                    <th class="px-4 py-3 text-right text-xs font-black uppercase text-slate-500">Actions</th>
                </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                <?php if ($rows === []): ?>
                    <tr>
                        <td class="px-4 py-8 text-center text-slate-500" colspan="<?= count($fields) + 1 ?>">No records yet. Create the first one.</td>
                    </tr>
                <?php endif; ?>
                <?php foreach ($rows as $row): ?>
                    <tr>
                        <?php foreach ($fields as $field): ?>
                            <td class="px-4 py-3 text-sm text-slate-700"><?= e($row[$field['name']] ?? '') ?></td>
                        <?php endforeach; ?>
                        <td class="px-4 py-3">
                            <div class="flex justify-end gap-2">
                                <button class="icon-btn" type="button" data-fill-modal='<?= e(json_encode($row, JSON_THROW_ON_ERROR)) ?>' data-modal-open="editModal" aria-label="Edit record"><i class="fa-solid fa-pen"></i></button>
                                <form method="post" onsubmit="return confirm('Delete this record?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= e($row['id'] ?? '') ?>">
                                    <button class="icon-btn danger" type="submit" aria-label="Delete record"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>

    <?php render_record_modal('createModal', 'Add ' . $title, 'create', $fields); ?>
    <?php render_record_modal('editModal', 'Edit ' . $title, 'update', $fields, true); ?>
    <?php render_app_shell_end();
}

function render_record_modal(string $id, string $title, string $action, array $fields, bool $includeId = false): void
{
    ?>
    <div id="<?= e($id) ?>" class="modal hidden" role="dialog" aria-modal="true" aria-labelledby="<?= e($id) ?>Title">
        <div class="modal-panel max-w-3xl">
            <div class="modal-header">
                <h2 id="<?= e($id) ?>Title" class="text-lg font-black"><?= e($title) ?></h2>
                <button class="icon-btn" type="button" data-modal-close aria-label="Close modal"><i class="fa-solid fa-xmark"></i></button>
            </div>
            <form method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="<?= e($action) ?>">
                <?php if ($includeId): ?><input type="hidden" name="id" data-field="id"><?php endif; ?>
                <div class="grid gap-4 p-5 md:grid-cols-2">
                    <?php foreach ($fields as $field): ?>
                        <?php render_field($field); ?>
                    <?php endforeach; ?>
                </div>
                <div class="modal-actions">
                    <button class="btn-secondary" type="button" data-modal-close>Cancel</button>
                    <button class="btn-primary" type="submit"><i class="fa-solid fa-floppy-disk"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
    <?php
}

function render_field(array $field): void
{
    $name = $field['name'];
    $type = $field['type'] ?? 'text';
    $span = ($field['wide'] ?? false) ? 'md:col-span-2' : '';
    $required = ($field['required'] ?? false) ? 'required' : '';
    ?>
    <label class="form-label <?= e($span) ?>" for="<?= e($name) ?>">
        <?= e($field['label']) ?>
        <?php if ($type === 'textarea'): ?>
            <textarea class="form-control min-h-28" id="<?= e($name) ?>" name="<?= e($name) ?>" data-field="<?= e($name) ?>" <?= $required ?>></textarea>
        <?php elseif ($type === 'select'): ?>
            <select class="form-control" id="<?= e($name) ?>" name="<?= e($name) ?>" data-field="<?= e($name) ?>" <?= $required ?>>
                <option value="">Select...</option>
                <?php foreach (($field['options'] ?? []) as $value => $label): ?>
                    <option value="<?= e((string) $value) ?>"><?= e($label) ?></option>
                <?php endforeach; ?>
            </select>
        <?php else: ?>
            <input class="form-control" id="<?= e($name) ?>" name="<?= e($name) ?>" data-field="<?= e($name) ?>" type="<?= e($type) ?>" <?= $required ?>>
        <?php endif; ?>
    </label>
    <?php
}
