<?php
namespace App\Controllers;

use App\Models\CategoryModel;
use App\Models\GenreModel;
use App\Views\Display;

class CategoryController extends Controller {

    public function __construct()
    {
        $category = new CategoryModel();
        parent::__construct($category);
    }

    public function index(): void
    {
        $categories = $this->model->all(['order_by' => ['id'], 'direction' => ['ASC']]);
        $this->render('categories/index', ['categories' => $categories, 'title' => 'Kino - Categories']);
    }

    public function create(): void
    {
        $this->render('categories/create');
    }
    public function edit(int $id): void
    {
        $category = $this->model->find($id);
        if (!$category) {
            $_SESSION['warning_message'] = "Category with the id $id can not be found.";
            $this->redirect('/categories');
        }
        $this->render('categories/edit', ['category' => $category]);
    }

    public function save(array $data): void
    {
        if (empty($data['name']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/categories');
        }
        $this->model->name = $data['name'];

        $this->model->create();
        $this->redirect('/categories');
    }

    public function update(int $id, array $data): void
    {
        $category = $this->model->find($id);
        if (!$category || empty($data['name']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/categories');
        }

        $category->name = $data['name'];

        $category->update();
        $this->redirect('/categories');
    }

    function show(int $id): void
    {
        $category = $this->model->find($id);
        if (!$category) {
            $_SESSION['warning_message'] = "Category with the id $id cannot be found.";
            $this->redirect('/categories');
        }
        $this->render('categories/show', ['category' => $category]);
    }

    function delete(int $id): void
    {
        $category = $this->model->find($id);
        if ($category) {
            $result = $category->delete();
            echo $result;
            if ($result) {
                $_SESSION['success_message'] = 'Category deleted successfully.';
            }
        }

        $this->redirect('/categories');
    }

}
