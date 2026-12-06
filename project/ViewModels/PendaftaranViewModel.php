<?php
require_once __DIR__ . '/BaseViewModel.php';

class PendaftaranViewModel extends BaseViewModel {
    private PendaftaranModel $model;
    private EventModel $eventModel;
    private PesertaModel $pesertaModel;

    public function __construct(PendaftaranModel $model, EventModel $eventModel, PesertaModel $pesertaModel) {
        $this->model = $model;
        $this->eventModel = $eventModel;
        $this->pesertaModel = $pesertaModel;
    }

    public function renderList(): string {
        $items = $this->model->getAll();
        $rows = '';

        if (empty($items)) {
            $rows = '<tr><td colspan="8" class="empty-state">Belum ada data pendaftaran tiket.</td></tr>';
        } else {
            $no = 1;
            foreach ($items as $item) {
                $id = (int)$item['id'];
                $totalBayar = 'Rp ' . number_format((int)$item['total_bayar'], 0, ',', '.');
                $status = $item['status_pembayaran'];
                $statusClass = match ($status) {
                    'Lunas' => 'status-lunas',
                    'Dibatalkan' => 'status-batal',
                    default => 'status-pending',
                };

                $rows .= '<tr>'
                    . '<td>' . $no++ . '</td>'
                    . '<td><strong>' . $this->escape($item['nama_peserta']) . '</strong><br><small>' . $this->escape($item['email']) . '</small></td>'
                    . '<td>' . $this->escape($item['nama_event']) . '</td>'
                    . '<td>' . $this->escape($item['jumlah_tiket']) . ' tiket</td>'
                    . '<td><strong>' . $this->escape($totalBayar) . '</strong></td>'
                    . '<td><span class="status ' . $statusClass . '">' . $this->escape($status) . '</span></td>'
                    . '<td>' . $this->escape($item['tanggal_daftar']) . '</td>'
                    . '<td class="actions">'
                    . '<a href="index.php?entity=pendaftaran&action=edit&id=' . $id . '" class="btn btn-edit">Edit</a>'
                    . '<a href="index.php?entity=pendaftaran&action=delete&id=' . $id . '" class="btn btn-delete" onclick="return confirm(\'Yakin ingin menghapus pendaftaran ini?\')">Hapus</a>'
                    . '</td>'
                    . '</tr>';
            }
        }

        $template = $this->loadTemplate('pendaftaran_list.html');
        $content = $this->bind($template, [
            '{{rows}}' => $rows,
            '{{total_data}}' => $this->escape(count($items)),
        ]);

        return $this->renderLayout('Daftar Pendaftaran Tiket', 'pendaftaran', $content);
    }

    public function renderForm(?int $id = null): string {
        $isEdit = $id !== null;
        $data = $isEdit ? $this->model->getById($id) : null;

        $events = $this->eventModel->getAll();
        $eventOptions = '';
        $selectedEvent = (int)($data['id_event'] ?? 0);
        foreach ($events as $ev) {
            $evId = (int)$ev['id'];
            $selected = ($evId === $selectedEvent) ? 'selected' : '';
            $harga = 'Rp ' . number_format((int)$ev['harga_tiket'], 0, ',', '.');
            $eventOptions .= '<option value="' . $evId . '" ' . $selected . '>'
                . $this->escape($ev['nama_event'] . ' (' . $harga . ')')
                . '</option>';
        }

        $pesertas = $this->pesertaModel->getAll();
        $pesertaOptions = '';
        $selectedPeserta = (int)($data['id_peserta'] ?? 0);
        foreach ($pesertas as $ps) {
            $psId = (int)$ps['id'];
            $selected = ($psId === $selectedPeserta) ? 'selected' : '';
            $pesertaOptions .= '<option value="' . $psId . '" ' . $selected . '>'
                . $this->escape($ps['nama_peserta'] . ' - ' . $ps['email'])
                . '</option>';
        }

        $statuses = ['Pending', 'Lunas', 'Dibatalkan'];
        $selectedStatus = $data['status_pembayaran'] ?? 'Pending';
        $statusOptions = '';
        foreach ($statuses as $st) {
            $selected = ($st === $selectedStatus) ? 'selected' : '';
            $statusOptions .= '<option value="' . $this->escape($st) . '" ' . $selected . '>' . $this->escape($st) . '</option>';
        }

        $template = $this->loadTemplate('pendaftaran_form.html');
        $content = $this->bind($template, [
            '{{form_title}}' => $isEdit ? 'Edit Pendaftaran Tiket' : 'Tambah Pendaftaran Tiket',
            '{{form_action}}' => $isEdit ? 'index.php?entity=pendaftaran&action=update&id=' . (int)$id : 'index.php?entity=pendaftaran&action=store',
            '{{event_options}}' => $eventOptions,
            '{{peserta_options}}' => $pesertaOptions,
            '{{jumlah_tiket}}' => $this->escape($data['jumlah_tiket'] ?? '1'),
            '{{status_options}}' => $statusOptions,
            '{{tanggal_daftar}}' => $this->escape($data['tanggal_daftar'] ?? date('Y-m-d')),
            '{{submit_label}}' => $isEdit ? 'Simpan Perubahan' : 'Daftarkan Tiket',
        ]);

        return $this->renderLayout($isEdit ? 'Edit Pendaftaran' : 'Tambah Pendaftaran', 'pendaftaran', $content);
    }

    public function store(array $post): bool {
        $id_event = (int)($post['id_event'] ?? 0);
        $id_peserta = (int)($post['id_peserta'] ?? 0);
        $jumlah_tiket = (int)($post['jumlah_tiket'] ?? 1);
        $status = $post['status_pembayaran'] ?? 'Pending';
        $tanggal = trim($post['tanggal_daftar'] ?? date('Y-m-d'));

        if ($id_event <= 0 || $id_peserta <= 0 || $jumlah_tiket <= 0) {
            return false;
        }
        return $this->model->create($id_event, $id_peserta, $jumlah_tiket, $status, $tanggal);
    }

    public function update(int $id, array $post): bool {
        $id_event = (int)($post['id_event'] ?? 0);
        $id_peserta = (int)($post['id_peserta'] ?? 0);
        $jumlah_tiket = (int)($post['jumlah_tiket'] ?? 1);
        $status = $post['status_pembayaran'] ?? 'Pending';
        $tanggal = trim($post['tanggal_daftar'] ?? date('Y-m-d'));

        if ($id_event <= 0 || $id_peserta <= 0 || $jumlah_tiket <= 0) {
            return false;
        }
        return $this->model->update($id, $id_event, $id_peserta, $jumlah_tiket, $status, $tanggal);
    }

    public function delete(int $id): bool {
        return $this->model->delete($id);
    }
}
