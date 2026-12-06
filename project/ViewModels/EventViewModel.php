<?php
require_once __DIR__ . '/BaseViewModel.php';

class EventViewModel extends BaseViewModel {
    private EventModel $model;
    private KategoriModel $kategoriModel;

    public function __construct(EventModel $model, KategoriModel $kategoriModel) {
        $this->model = $model;
        $this->kategoriModel = $kategoriModel;
    }

    public function renderList(): string {
        $items = $this->model->getAll();
        $rows = '';

        if (empty($items)) {
            $rows = '<tr><td colspan="7" class="empty-state">Belum ada data event.</td></tr>';
        } else {
            $no = 1;
            foreach ($items as $item) {
                $id = (int)$item['id'];
                $harga = 'Rp ' . number_format((int)$item['harga_tiket'], 0, ',', '.');
                $rows .= '<tr>'
                    . '<td>' . $no++ . '</td>'
                    . '<td><strong>' . $this->escape($item['nama_event']) . '</strong><br><span class="badge">' . $this->escape($item['nama_kategori']) . '</span></td>'
                    . '<td>' . $this->escape($item['tanggal']) . '</td>'
                    . '<td>' . $this->escape($item['lokasi']) . '</td>'
                    . '<td>' . $this->escape($harga) . '</td>'
                    . '<td>' . $this->escape($item['kuota']) . ' kursi</td>'
                    . '<td class="actions">'
                    . '<a href="index.php?entity=event&action=edit&id=' . $id . '" class="btn btn-edit">Edit</a>'
                    . '<a href="index.php?entity=event&action=delete&id=' . $id . '" class="btn btn-delete" onclick="return confirm(\'Yakin ingin menghapus event ini?\')">Hapus</a>'
                    . '</td>'
                    . '</tr>';
            }
        }

        $template = $this->loadTemplate('event_list.html');
        $content = $this->bind($template, [
            '{{rows}}' => $rows,
            '{{total_data}}' => $this->escape(count($items)),
        ]);

        return $this->renderLayout('Daftar Event', 'event', $content);
    }

    public function renderForm(?int $id = null): string {
        $isEdit = $id !== null;
        $data = $isEdit ? $this->model->getById($id) : null;
        $kategoris = $this->kategoriModel->getAll();

        $kategoriOptions = '';
        $selectedKategori = (int)($data['id_kategori'] ?? 0);
        foreach ($kategoris as $kat) {
            $katId = (int)$kat['id'];
            $selected = ($katId === $selectedKategori) ? 'selected' : '';
            $kategoriOptions .= '<option value="' . $katId . '" ' . $selected . '>'
                . $this->escape($kat['nama_kategori'])
                . '</option>';
        }

        $template = $this->loadTemplate('event_form.html');
        $content = $this->bind($template, [
            '{{form_title}}' => $isEdit ? 'Edit Data Event' : 'Tambah Event Baru',
            '{{form_action}}' => $isEdit ? 'index.php?entity=event&action=update&id=' . (int)$id : 'index.php?entity=event&action=store',
            '{{kategori_options}}' => $kategoriOptions,
            '{{nama_event}}' => $this->escape($data['nama_event'] ?? ''),
            '{{tanggal}}' => $this->escape($data['tanggal'] ?? date('Y-m-d')),
            '{{lokasi}}' => $this->escape($data['lokasi'] ?? ''),
            '{{harga_tiket}}' => $this->escape($data['harga_tiket'] ?? '0'),
            '{{kuota}}' => $this->escape($data['kuota'] ?? '50'),
            '{{submit_label}}' => $isEdit ? 'Simpan Perubahan' : 'Tambah Event',
        ]);

        return $this->renderLayout($isEdit ? 'Edit Event' : 'Tambah Event', 'event', $content);
    }

    public function store(array $post): bool {
        $id_kategori = (int)($post['id_kategori'] ?? 0);
        $nama_event = trim($post['nama_event'] ?? '');
        $tanggal = trim($post['tanggal'] ?? '');
        $lokasi = trim($post['lokasi'] ?? '');
        $harga_tiket = (int)($post['harga_tiket'] ?? 0);
        $kuota = (int)($post['kuota'] ?? 0);

        if ($id_kategori <= 0 || $nama_event === '' || $tanggal === '' || $lokasi === '') {
            return false;
        }
        return $this->model->create($id_kategori, $nama_event, $tanggal, $lokasi, $harga_tiket, $kuota);
    }

    public function update(int $id, array $post): bool {
        $id_kategori = (int)($post['id_kategori'] ?? 0);
        $nama_event = trim($post['nama_event'] ?? '');
        $tanggal = trim($post['tanggal'] ?? '');
        $lokasi = trim($post['lokasi'] ?? '');
        $harga_tiket = (int)($post['harga_tiket'] ?? 0);
        $kuota = (int)($post['kuota'] ?? 0);

        if ($id_kategori <= 0 || $nama_event === '' || $tanggal === '' || $lokasi === '') {
            return false;
        }
        return $this->model->update($id, $id_kategori, $nama_event, $tanggal, $lokasi, $harga_tiket, $kuota);
    }

    public function delete(int $id): bool {
        return $this->model->delete($id);
    }
}
