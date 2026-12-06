<?php
require_once __DIR__ . '/BaseViewModel.php';

class PesertaViewModel extends BaseViewModel {
    private PesertaModel $model;

    public function __construct(PesertaModel $model) {
        $this->model = $model;
    }

    public function renderList(): string {
        $items = $this->model->getAll();
        $rows = '';

        if (empty($items)) {
            $rows = '<tr><td colspan="5" class="empty-state">Belum ada data peserta.</td></tr>';
        } else {
            $no = 1;
            foreach ($items as $item) {
                $id = (int)$item['id'];
                $rows .= '<tr>'
                    . '<td>' . $no++ . '</td>'
                    . '<td><strong>' . $this->escape($item['nama_peserta']) . '</strong></td>'
                    . '<td>' . $this->escape($item['email']) . '</td>'
                    . '<td>' . $this->escape($item['no_telepon']) . '</td>'
                    . '<td class="actions">'
                    . '<a href="index.php?entity=peserta&action=edit&id=' . $id . '" class="btn btn-edit">Edit</a>'
                    . '<a href="index.php?entity=peserta&action=delete&id=' . $id . '" class="btn btn-delete" onclick="return confirm(\'Yakin ingin menghapus peserta ini?\')">Hapus</a>'
                    . '</td>'
                    . '</tr>';
            }
        }

        $template = $this->loadTemplate('peserta_list.html');
        $content = $this->bind($template, [
            '{{rows}}' => $rows,
            '{{total_data}}' => $this->escape(count($items)),
        ]);

        return $this->renderLayout('Daftar Peserta', 'peserta', $content);
    }

    public function renderForm(?int $id = null): string {
        $isEdit = $id !== null;
        $data = $isEdit ? $this->model->getById($id) : null;

        $template = $this->loadTemplate('peserta_form.html');
        $content = $this->bind($template, [
            '{{form_title}}' => $isEdit ? 'Edit Data Peserta' : 'Tambah Peserta Baru',
            '{{form_action}}' => $isEdit ? 'index.php?entity=peserta&action=update&id=' . (int)$id : 'index.php?entity=peserta&action=store',
            '{{nama_peserta}}' => $this->escape($data['nama_peserta'] ?? ''),
            '{{email}}' => $this->escape($data['email'] ?? ''),
            '{{no_telepon}}' => $this->escape($data['no_telepon'] ?? ''),
            '{{submit_label}}' => $isEdit ? 'Simpan Perubahan' : 'Tambah Peserta',
        ]);

        return $this->renderLayout($isEdit ? 'Edit Peserta' : 'Tambah Peserta', 'peserta', $content);
    }

    public function store(array $post): bool {
        $nama = trim($post['nama_peserta'] ?? '');
        $email = trim($post['email'] ?? '');
        $telepon = trim($post['no_telepon'] ?? '');
        if ($nama === '' || $email === '' || $telepon === '') {
            return false;
        }
        return $this->model->create($nama, $email, $telepon);
    }

    public function update(int $id, array $post): bool {
        $nama = trim($post['nama_peserta'] ?? '');
        $email = trim($post['email'] ?? '');
        $telepon = trim($post['no_telepon'] ?? '');
        if ($nama === '' || $email === '' || $telepon === '') {
            return false;
        }
        return $this->model->update($id, $nama, $email, $telepon);
    }

    public function delete(int $id): bool {
        return $this->model->delete($id);
    }
}
