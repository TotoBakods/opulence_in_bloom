<?php
namespace App\Controllers;

use App\Models\FlowerModel;
use App\Core\Auth;
use App\Core\Controller;

class FlowerController extends Controller {
    private $model;

    public function __construct() {
        $this->model = new FlowerModel();
    }

    public function index() {
        $flowers = $this->model->getAll();
        $success = $_SESSION['flash_success'] ?? '';
        $error   = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->render('views/layout/flowers.php', [
            'flowers' => $flowers,
            'success' => $success,
            'error'   => $error
        ]);
    }

    public function records() {
        $flowers = $this->model->getAll();
        $success = $_SESSION['flash_success'] ?? '';
        $error   = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->render('views/flowers/records.php', [
            'flowers' => $flowers,
            'success' => $success,
            'error'   => $error
        ]);
    }

    public function view() {
        $id = (int)($_GET['id'] ?? 0);
        $flower = $this->model->getById($id);
        if (!$flower) {
            $_SESSION['flash_error'] = 'Flower not found.';
            header('Location: index.php?page=flowers');
            exit;
        }

        $this->render('views/flowers/view.php', [
            'flower' => $flower
        ]);
    }

    public function addForm() {
        $old = $_SESSION['old_input'] ?? [];
        $success = $_SESSION['flash_success'] ?? '';
        $error   = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_success'], $_SESSION['flash_error'], $_SESSION['old_input']);

        $this->render('views/flowers/add.php', [
            'old'     => $old,
            'success' => $success,
            'error'   => $error
        ]);
    }

    public function insert() {
        $data = [
            'name'        => trim($_POST['name'] ?? ''),
            'scientific'  => trim($_POST['scientific'] ?? ''),
            'type'        => trim($_POST['type'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'origin'      => trim($_POST['origin'] ?? ''),
            'climate'     => trim($_POST['climate'] ?? ''),
            'color'       => trim($_POST['color'] ?? ''),
            'alt'         => trim($_POST['alt'] ?? ''),
            'fact'        => trim($_POST['fact'] ?? ''),
            'image'       => 'uploads/preview.jpg',
        ];

        if (empty($data['name']) || empty($data['scientific'])) {
            $_SESSION['flash_error'] = 'Flower name and scientific name are required.';
            $_SESSION['old_input'] = $data;
            header('Location: index.php?page=addFlower');
            exit;
        }

        if (isset($_FILES['flowerImage']) && $_FILES['flowerImage']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->handleUpload($_FILES['flowerImage']);
            if ($uploadResult['success']) {
                $data['image'] = $uploadResult['path'];
            } else {
                $_SESSION['flash_error'] = $uploadResult['error'];
                $_SESSION['old_input'] = $data;
                header('Location: index.php?page=addFlower');
                exit;
            }
        }

        if ($this->model->create($data)) {
            $_SESSION['flash_success'] = "Flower \"{$data['name']}\" added successfully!";
            header('Location: index.php?page=records');
        } else {
            $_SESSION['flash_error'] = 'Failed to add flower.';
            $_SESSION['old_input'] = $data;
            header('Location: index.php?page=addFlower');
        }
        exit;
    }
    public function editForm() {
        $id = (int)($_GET['id'] ?? 0);
        $flower = $this->model->getById($id);
        if (!$flower) {
            $_SESSION['flash_error'] = 'Flower not found.';
            header('Location: index.php?page=records');
            exit;
        }

        $success = $_SESSION['flash_success'] ?? '';
        $error   = $_SESSION['flash_error'] ?? '';
        unset($_SESSION['flash_success'], $_SESSION['flash_error']);

        $this->render('views/flowers/edit.php', [
            'flower'  => $flower,
            'success' => $success,
            'error'   => $error
        ]);
    }

    public function update() {
        $id = (int)($_POST['id'] ?? 0);
        $flower = $this->model->getById($id);
        if (!$flower) {
            $_SESSION['flash_error'] = 'Flower not found.';
            header('Location: index.php?page=records');
            exit;
        }

        $data = [
            'id'          => $id,
            'name'        => trim($_POST['name'] ?? ''),
            'scientific'  => trim($_POST['scientific'] ?? ''),
            'type'        => trim($_POST['type'] ?? ''),
            'description' => trim($_POST['description'] ?? ''),
            'origin'      => trim($_POST['origin'] ?? ''),
            'climate'     => trim($_POST['climate'] ?? ''),
            'color'       => trim($_POST['color'] ?? ''),
            'alt'         => trim($_POST['alt'] ?? ''),
            'fact'        => trim($_POST['fact'] ?? ''),
            'image'       => $flower->image, 
        ];

        if (empty($data['name']) || empty($data['scientific'])) {
            $_SESSION['flash_error'] = 'Flower name and scientific name are required.';
            header("Location: index.php?page=editFlower&id={$id}");
            exit;
        }

        if (isset($_FILES['flowerImage']) && $_FILES['flowerImage']['error'] === UPLOAD_ERR_OK) {
            $uploadResult = $this->handleUpload($_FILES['flowerImage']);
            if ($uploadResult['success']) {
                if ($flower->image !== 'uploads/preview.jpg' && file_exists($flower->image)) {
                    unlink($flower->image);
                }
                $data['image'] = $uploadResult['path'];
            } else {
                $_SESSION['flash_error'] = $uploadResult['error'];
                header("Location: index.php?page=editFlower&id={$id}");
                exit;
            }
        }

        if ($this->model->update($data)) {
            $_SESSION['flash_success'] = "Flower \"{$data['name']}\" updated successfully!";
            header('Location: index.php?page=records');
        } else {
            $_SESSION['flash_error'] = 'Failed to update flower.';
            header("Location: index.php?page=editFlower&id={$id}");
        }
        exit;
    }

    public function confirmDelete() {
        $id = (int)($_GET['id'] ?? 0);
        $flower = $this->model->getById($id);
        if (!$flower) {
            $_SESSION['flash_error'] = 'Flower not found.';
            header('Location: index.php?page=records');
            exit;
        }

        $this->render('views/flowers/delete.php', [
            'flower' => $flower
        ]);
    }

public function delete() {
    $id = (int)($_POST['id'] ?? 0);  
    $flower = $this->model->getById($id);
    if (!$flower) {
        $_SESSION['flash_error'] = 'Flower not found.';
        header('Location: index.php?page=records');
        exit;
    }

    if ($flower->image !== 'uploads/preview.jpg' && file_exists($flower->image)) {
        unlink($flower->image);
    }

    if ($this->model->delete($id)) {
        $_SESSION['flash_success'] = "Flower \"{$flower->name}\" deleted successfully!";
    } else {
        $_SESSION['flash_error'] = 'Failed to delete flower.';
    }

    header('Location: index.php?page=records');
    exit;
}

private function handleUpload(array $file): array {
    $allowed = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
    $maxSize = 5 * 1024 * 1024;

    $mimeType = mime_content_type($file['tmp_name']);
    if (!$mimeType || !in_array($mimeType, $allowed)) {
        return ['success' => false, 'error' => 'Invalid file type. Only JPG, PNG, GIF, WEBP allowed.'];
    }

    if ($file['size'] > $maxSize) {
        return ['success' => false, 'error' => 'File too large. Maximum 5MB.'];
    }

    if (!is_dir('uploads')) {
        mkdir('uploads', 0755, true);
    }

    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = 'flower_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
    $path = 'uploads/' . $filename;

    if (move_uploaded_file($file['tmp_name'], $path)) {
        return ['success' => true, 'path' => $path];
    }

    return ['success' => false, 'error' => 'Failed to upload image.'];
}
}
?>
