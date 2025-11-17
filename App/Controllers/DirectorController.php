<?php
namespace App\Controllers;
use App\Models\DirectorModel;
use App\Views\Display;

class DirectorController extends Controller {

    public function __construct()
    {
        $director = new DirectorModel();
        parent::__construct($director);
    }

    public function index(): void
    {
        $directors = $this->model->all(['order_by' => ['first_name'], 'direction' => ['ASC']]);
        $this->render('directors/index', ['directors' => $directors, 'title' => 'Kino - Directors']);
    }

    public function create(): void
    {
        $this->render('directors/create');
    }
    public function edit(int $id): void
    {
        $director = $this->model->find($id);
        if (!$director) {
            $_SESSION['warning_message'] = "Director with the id $id can not be found.";
            $this->redirect('/directors');
        }
        $this->render('directors/edit', ['director' => $director]);
    }

    public function save(array $data): void
    {
        if (empty($data['first_name'])
            || empty($data['last_name'])
            || empty($data['bio']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/directors');
        }
        $this->model->first_name = $data['first_name'];
        $this->model->last_name = $data['last_name'];
        $this->model->bio = $data['bio'];

        $this->model->create();
        $this->redirect('/directors');
    }

    public function update(int $id, array $data): void
    {

        $director = $this->model->find($id);
        if (!$director
            || empty($data['first_name'])
            || empty($data['last_name'])
            || empty($data['bio']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/directors');
        }
        $director->first_name = $data['first_name'];
        $director->last_name = $data['last_name'];
        $director->bio = $data['bio'];

        $director->update();
        $this->redirect('/directors');
    }

    function show(int $id): void
    {
        $director = $this->model->find($id);
        if (!$director) {
            $_SESSION['warning_message'] = "Director with the id $id cannot be found.";
            $this->redirect('/directors');
        }
        $this->render('directors/show', ['director' => $director]);
    }

    function delete(int $id): void
    {
        $director = $this->model->find($id);
        if ($director) {
            $result = $director->delete();
            echo $result;
            if ($result) {
                $_SESSION['success_message'] = 'Director deleted successfully.';
            }
        }

        $this->redirect('/directors');
    }
}