<?php
require_once __DIR__ . '/config/database.php';

require_once __DIR__ . '/Models/KategoriModel.php';
require_once __DIR__ . '/Models/EventModel.php';
require_once __DIR__ . '/Models/PesertaModel.php';
require_once __DIR__ . '/Models/PendaftaranModel.php';

require_once __DIR__ . '/ViewModels/KategoriViewModel.php';
require_once __DIR__ . '/ViewModels/EventViewModel.php';
require_once __DIR__ . '/ViewModels/PesertaViewModel.php';
require_once __DIR__ . '/ViewModels/PendaftaranViewModel.php';

$database = new Database();
$db = $database->getConnection();

$kategoriModel = new KategoriModel($db);
$eventModel = new EventModel($db);
$pesertaModel = new PesertaModel($db);
$pendaftaranModel = new PendaftaranModel($db);

$entity = $_GET['entity'] ?? 'pendaftaran';
$action = $_GET['action'] ?? 'list';
$id = isset($_GET['id']) ? (int)$_GET['id'] : null;

$viewModel = match ($entity) {
    'kategori' => new KategoriViewModel($kategoriModel),
    'event' => new EventViewModel($eventModel, $kategoriModel),
    'peserta' => new PesertaViewModel($pesertaModel),
    default => new PendaftaranViewModel($pendaftaranModel, $eventModel, $pesertaModel),
};

$targetEntity = in_array($entity, ['kategori', 'event', 'peserta', 'pendaftaran'], true)
    ? $entity
    : 'pendaftaran';

switch ($action) {
    case 'create':
        echo $viewModel->renderForm();
        break;

    case 'store':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $viewModel->store($_POST);
        }
        header("Location: index.php?entity={$targetEntity}");
        exit;

    case 'edit':
        if ($id !== null) {
            echo $viewModel->renderForm($id);
        } else {
            header("Location: index.php?entity={$targetEntity}");
        }
        break;

    case 'update':
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && $id !== null) {
            $viewModel->update($id, $_POST);
        }
        header("Location: index.php?entity={$targetEntity}");
        exit;

    case 'delete':
        if ($id !== null) {
            $viewModel->delete($id);
        }
        header("Location: index.php?entity={$targetEntity}");
        exit;

    case 'list':
    default:
        echo $viewModel->renderList();
        break;
}
