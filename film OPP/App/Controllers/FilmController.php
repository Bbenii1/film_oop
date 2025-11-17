<?php
namespace App\Controllers;
use App\Models\FilmsModel;

class FilmController extends Controller {

    public function __construct()
    {
        $film = new FilmsModel;
        parent::__construct($film);
    }

    public function index(): void
    {
        $films = $this->model->all(['order_by' => ['title'], 'direction' => ['ASC']]);
        $this->render('films/index', ['films' => $films, 'title' => 'Kino - Films']);
    }

    public function filter(): void
    {
        $filters = [];

        if (!empty($_GET['stars']) && is_array($_GET['stars'])) {
            $stars = array_map('intval', $_GET['stars']);
            if (!empty($stars)) {
                $filters['star_id'] = $stars;
            }
        }

        if (!empty($_GET['directors']) && is_array($_GET['directors'])) {
            $directors = array_map('intval', $_GET['directors']);
            if (!empty($directors)) {
                $filters['director_id'] = $directors;
            }
        }

        if (!empty($_GET['categories']) && is_array($_GET['categories'])) {
            $categories = array_map('intval', $_GET['categories']);
            if (!empty($categories)) {
                $filters['category_id'] = $categories;
            }
        }

        if (!empty($_GET['language'])) {
            $filters['language'] = strtoupper(substr($_GET['language'], 0, 2));
        }

        $films = $this->model->filter($filters, ['order_by' => ['title'], 'direction' => ['ASC']]);
        $this->render('films/index', ['films' => $films, 'title' => 'Kino - Films']);
    }

    public function create(): void
    {
        $this->render('films/create');
    }
    public function edit(int $id): void
    {
        $film = $this->model->find($id);
        if (!$film) {
            $_SESSION['warning_message'] = "Film with the id $id can not be found.";
            $this->redirect('/films');
        }
        $this->render('films/edit', ['film' => $film]);
    }

    public function save(array $data): void
    {
        if (empty($data['title'])
            || empty($data['subtitle'])
            || empty($data['age_restriction'])
            || empty($data['cover_url'])
            || empty($data['language'])
            || empty($data['release_year'])
            || empty($data['description']))
        {
            $_SESSION['warning_message'] = "All fields are required.";
            $this->redirect('/films');
        }
        // Normalize multi-select inputs for categories and directors
        $categories = $data['categories'] ?? $data['category'] ?? [];
        $directors = $data['directors'] ?? $data['director'] ?? [];
        $stars = $data['stars'] ?? $data['star'] ?? [];

        if (!is_array($categories)) {
            $categories = $categories === '' || $categories === null ? [] : [(int)$categories];
        }
        if (!is_array($directors)) {
            $directors = $directors === '' || $directors === null ? [] : [(int)$directors];
        }
        if (!is_array($stars)) {
            $stars = $stars === '' || $stars === null ? [] : [(int)$stars];
        }
        $categories = array_values(array_filter(array_map('intval', $categories), fn($v) => $v > 0));
        $directors = array_values(array_filter(array_map('intval', $directors), fn($v) => $v > 0));
        $stars = array_values(array_filter(array_map('intval', $stars), fn($v) => $v > 0));
        $this->model->title = $data['title'];
        $this->model->subtitle = $data['subtitle'];
        $this->model->age_restriction = $data['age_restriction'];
        $this->model->cover_url = $data['cover_url'];
        $this->model->language = $data['language'];
        $this->model->release_year = $data['release_year'];
        $this->model->description = $data['description'];

        $filmID = $this->model->create();

        if (!empty($directors)) {
            $this->model->saveFilmDirector($filmID, $directors);
        }
        if (!empty($categories)) {
            $this->model->saveFilmCategory($filmID, $categories);
        }
        if (!empty($stars)) {
            $this->model->saveFilmStar($filmID, $stars);
        }

        $this->redirect('/films');
    }

    public function update(int $id, array $data): void
    {
        $film = $this->model->find($id);

        $film->title = $data['title'];
        $film->subtitle = $data['subtitle'];
        $film->age_restriction = $data['age_restriction'];
        $film->cover_url = $data['cover_url'];
        $film->language = $data['language'];
        $film->release_year = $data['release_year'];
        $film->description = $data['description'];

        // Normalize inputs for update as well
        $categories = $data['categories'] ?? $data['category'] ?? [];
        $directors = $data['directors'] ?? $data['director'] ?? [];
        $stars = $data['stars'] ?? $data['star'] ?? [];
        if (!is_array($categories)) {
            $categories = $categories === '' || $categories === null ? [] : [(int)$categories];
        }
        if (!is_array($directors)) {
            $directors = $directors === '' || $directors === null ? [] : [(int)$directors];
        }
        if (!is_array($stars)) {
            $stars = $stars === '' || $stars === null ? [] : [(int)$stars];
        }
        $categories = array_values(array_filter(array_map('intval', $categories), fn($v) => $v > 0));
        $directors = array_values(array_filter(array_map('intval', $directors), fn($v) => $v > 0));
        $stars = array_values(array_filter(array_map('intval', $stars), fn($v) => $v > 0));
        $film->editFilmDirector($id, $directors);
        $film->editFilmCategory($id, $categories);
        $film->editFilmStar($id, $stars);
        
        $film->update();
        $this->redirect('/films');
    }

    function show(int $id): void
    {
        $film = $this->model->find($id);
        if (!$film) {
            $_SESSION['warning_message'] = "Film with the id $id cannot be found.";
            $this->redirect('/films');
        }
        $this->render('films/show', ['film' => $film]);
    }

    function delete(int $id): void
    {
        $film = $this->model->find($id);
        if ($film) {
            $result = $film->delete();
            echo $result;
            if ($result) {
                $_SESSION['success_message'] = 'Film deleted successfully.';
            }
        }

        $this->redirect('/films');
    }

    public function rate(): void
    {
        $filmId = isset($_POST['film_id']) ? (int)$_POST['film_id'] : null;
        $rating = isset($_POST['rating']) ? (int)$_POST['rating'] : null;
        if ($filmId && $rating >= 1 && $rating <= 5) {
            $this->model->addStarRating($filmId, $rating);
        }
        $this->redirect('/films');
    }
}
