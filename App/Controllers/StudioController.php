<?php
namespace App\Controllers;

use App\Models\PublisherModel;
use App\Models\StudioModel;
use App\Views\Display;

class StudioController extends Controller {

    public function __construct()
    {
        $studio = new StudioModel();
        parent::__construct($studio);
    }

    public function index(): void
    {
        $studios = $this->model->all(['order_by' => ['id'], 'direction' => ['ASC']]);
        $this->render('studios/index', ['studios' => $studios, 'title' => 'Kino - Studios']);
    }

    public function create(): void
    {
        $this->render('studios/create');
    }
    public function edit(int $id): void
    {
        $studio = $this->model->find($id);
        if (!$studio) {
            $_SESSION['warning_message'] = "Studio with the id $id can not be found.";
            $this->redirect('/studios');
        }
        $this->render('studios/edit', ['studio' => $studio]);
    }

    public function save(array $data): void
    {
        if (empty($data['name']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/studios');
        }
        $this->model->name = $data['name'];

        $this->model->create();
        $this->redirect('/studios');
    }

    public function update(int $id, array $data): void
    {
        $studio = $this->model->find($id);
        if (!$studio || empty($data['name']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/studios');
        }
        
        $studio->name = $data['name'];

        $studio->update();
        $this->redirect('/studios');
    }

    function show(int $id): void
    {
        $studio = $this->model->find($id);
        if (!$studio) {
            $_SESSION['warning_message'] = "Studio with the id $id cannot be found.";
            $this->redirect('/studios');
        }
        $this->render('studios/show', ['studio' => $studio]);
    }

    function delete(int $id): void
    {
        $studio = $this->model->find($id);
        if ($studio) {
            $result = $studio->delete();
            echo $result;
            if ($result) {
                $_SESSION['success_message'] = 'Studio deleted successfully.';
            }
        }

        $this->redirect('/studios');
    }
}