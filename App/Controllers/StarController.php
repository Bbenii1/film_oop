<?php
namespace App\Controllers;

use App\Models\StarModel;

class StarController extends Controller {

    public function __construct()
    {
        $star = new StarModel();
        parent::__construct($star);
    }

    public function index(): void
    {
        $stars = $this->model->all(['order_by' => ['id'], 'direction' => ['ASC']]);
        $this->render('stars/index', ['stars' => $stars, 'title' => 'Kino - Stars']);
    }

    public function create(): void
    {
        $this->render('stars/create');
    }
    public function edit(int $id): void
    {
        $star = $this->model->find($id);
        if (!$star) {
            $_SESSION['warning_message'] = "Star with the id $id can not be found.";
            $this->redirect('/stars');
        }
        $this->render('stars/edit', ['star' => $star]);
    }

    public function save(array $data): void
    {
        if (empty($data['name']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/stars');
        }
        $this->model->name = $data['name'];

        $this->model->create();
        $this->redirect('/stars');
    }

    public function update(int $id, array $data): void
    {
        $star = $this->model->find($id);
        if (!$star || empty($data['name']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/stars');
        }

        $star->name = $data['name'];

        $star->update();
        $this->redirect('/stars');
    }

    function show(int $id): void
    {
        $star = $this->model->find($id);
        if (!$star) {
            $_SESSION['warning_message'] = "Star with the id $id cannot be found.";
            $this->redirect('/stars');
        }
        $this->render('stars/show', ['star' => $star]);
    }

    function delete(int $id): void
    {
        $star = $this->model->find($id);
        if ($star) {
            $result = $star->delete();
            echo $result;
            if ($result) {
                $_SESSION['success_message'] = 'Star deleted successfully.';
            }
        }

        $this->redirect('/stars');
    }

}
