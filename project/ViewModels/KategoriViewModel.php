<?php
require_once __DIR__ . '/BaseViewModel.php';

class KategoriViewModel extends BaseViewModel {
    private KategoriModel $model;

    public function __construct(KategoriModel $model) {
        $this->model = $model;
    }

    public function renderList(): string {
        $items = $this->model->getAll();
        $rows = '';

        if (empty($items)) {
            $rows = '<tr><td colspan="4" class="empty-state">Belum ada data kategori event.</td></tr>';
        } else {
            $no = 1;
            foreach ($items as $item) {
                $id = (int)$item['id'];
                $rows .= '<tr>'
                    . '<td>' . $no++ . '</td>'
                    . '<td><strong>' . $this->escape($item['nama_kategori']) . '</strong></td>'
                    . '<td>' . $this->escape($item['deskripsi']) . '</td>'
                    . '<td class="actions">'
                    . '<a href="index.php?entity=kategori&action=edit&id=' . $id . '" class="btn btn-edit">Edit</a>'
                    . '<a href="index.php?entity=kategori&action=delete&id=' . $id . '" class="btn btn-delete" onclick="return confirm(\'Yakin ingin menghapus kategori ini? Semua event terkait juga akan terhapus.\')">Hapus</a>'
                    . '</td>'
                    . '</tr>';
            }
        }

        $template = $this->loadTemplate('kategori_list.html');
        $content = $this->bind($template, [
            '{{rows}}' => $rows,
            '{{total_data}}' => $this->escape(count($items)),
        ]);

        return $this->renderLayout('Daftar Kategori Event', 'kategori', $content);
    }

    public function renderForm(?int $id = null): string {
        $isEdit = $id !== null;
        $data = $isEdit ? $this->model->getById($id) : null;

        $template = $this->loadTemplate('kategori_form.html');
        $content = $this->bind($template, [
            '{{form_title}}' => $isEdit ? 'Edit Kategori Event' : 'Tambah Kategori Event',
            '{{form_action}}' => $isEdit ? 'index.php?entity=kategori&action=update&id=' . (int)$id : 'index.php?entity=kategori&action=store',
            '{{nama_kategori}}' => $this->escape($data['nama_kategori'] ?? ''),
            '{{deskripsi}}' => $this->escape($data['deskripsi'] ?? ''),
            '{{submit_label}}' => $isEdit ? 'Simpan Perubahan' : 'Tambah Kategori',
        ]);

        return $this->renderLayout($isEdit ? 'Edit Kategori' : 'Tambah Kategori', 'kategori', $content);
    }

    public function store(array $post): bool {
        $nama = trim($post['nama_kategori'] ?? '');
        $deskripsi = trim($post['deskripsi'] ?? '');
        if ($nama === '' || $deskripsi === '') {
            return false;
        }
        return $this->model->create($nama, $deskripsi);
    }

    public function update(int $id, array $post): bool {
        $nama = trim($post['nama_kategori'] ?? '');
        $deskripsi = trim($post['deskripsi'] ?? '');
        if ($nama === '' || $deskripsi === '') {
            return false;
        }
        return $this->model->update($id, $nama, $deskripsi);
    }

    public function delete(int $id): bool {
        return $this->model->delete($id);
    }
}
