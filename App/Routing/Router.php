<?php

namespace App\Routing;

use App\Controllers\DirectorController;
use App\Controllers\CategoryController;
use App\Controllers\HomeController;
use App\Controllers\FilmController;
use App\Controllers\StudioController;
use App\Models\FilmsModel;
use App\Controllers\StarController;
use App\Models\StarModel;
use App\Views\Display;

class Router
{
    public function handle(): void {
        $method = $_SERVER['REQUEST_METHOD'];
        $requestUri = $_SERVER['REQUEST_URI'];

        // check override
        if ($method === 'POST' && isset($_POST["_method"])) {
            $method = $_POST["_method"];
        }

        // dispatch request
        $this->dispatch($method, $requestUri);
    }

    private function dispatch(string $method, string $requestUri): void
    {
        switch ($method) {
            case 'GET':
                $this->handleGetRequests($requestUri);
                break;
            case 'POST':
                $this->handlePostRequests($requestUri);
                break;
            case 'PATCH':
                $this->handlePatchRequests($requestUri);
                break;
            case 'DELETE':
                $this->handleDeleteRequests($requestUri);
                break;
            default:
                $this->methodNotAllowed();
        }
    }

    private function handleGetRequests(string $requestUri): void
    {
        switch (parse_url($requestUri, PHP_URL_PATH)) {
            case '/':
                HomeController::index();
                return;
            case '/films':
                $filmController = new FilmController;
                $filmController->filter();
                $_SESSION["sql"] = true;
                return;
            case '/directors':
                $directorController = new DirectorController;
                $directorController->index();
                return;
            case '/studios':
                $studioController = new StudioController;
                $studioController->index();
                return;
            case '/categories':
                $categoryController = new CategoryController;
                $categoryController->index();
                return;
            case '/stars':
                $starController = new StarController;
                $starController->index();
                return;

            default:
                $this->notFound();
        }
    }

    private function handlePostRequests(string $requestUri): void
    {
        $data = $this->filterPostData($_POST);
        $id = $data['id'] ?? null;

        switch ($requestUri) {
            case "/films":
                if (!empty($data)) {
                    $filmController = new FilmController;
                    $filmController->save($data);
                }
                break;
            case "/films/create":
                $filmController = new FilmController;
                $filmController->create();
                break;
            case "/films/edit":
                $filmController = new FilmController;
                $filmController->edit($id);
                break;
            case "/films/rate":
                $filmController = new FilmController;
                $filmController->rate();
                break;

            case "/studios":
                if (!empty($data)) {
                    $studioController = new StudioController;
                    $studioController->save($data);
                }
                break;
            case "/studios/create":
                $studioController = new StudioController;
                $studioController->create();
                break;
            case "/studios/edit":
                $studioController = new StudioController;
                $studioController->edit($id);
                break;

            case "/directors":
                if (!empty($data)) {
                    $directorController = new DirectorController;
                    $directorController->save($data);
                }
                break;
            case "/directors/create":
                $directorController = new DirectorController;
                $directorController->create();
                break;
            case "/directors/edit":
                $directorController = new DirectorController;
                $directorController->edit($id);
                break;

            case "/categories":
                if (!empty($data)) {
                    $categoryController = new CategoryController;
                    $categoryController->save($data);
                }
                break;
            case "/categories/create":
                $categoryController = new CategoryController;
                $categoryController->create();
                break;
            case "/categories/edit":
                $categoryController = new CategoryController;
                $categoryController->edit($id);
                break;

            case "/stars":
                if (!empty($data)) {
                    $starController = new StarController;
                    $starController->save($data);
                }
                break;
            case "/stars/create":
                $starController = new StarController;
                $starController->create();
                break;
            case "/stars/edit":
                $starController = new StarController;
                $starController->edit($id);
                break;

            default:
                $this->notFound();
                break;
        }
    }

    private function handlePatchRequests(string $requestUri): void
    {
        $data = $this->filterPostData($_POST);

        switch ($requestUri) {
            case "/films":
                $id = $data['id'] ?? null;
                $filmController = new FilmController;
                $filmController->update($id, $data);
                break;

            case "/studios":
                $id = $data['id'] ?? null;
                $studioController = new StudioController;
                $studioController->update($id, $data);
                break;

            case "/categories":
                $id = $data['id'] ?? null;
                $categoryController = new CategoryController;
                $categoryController->update($id, $data);
                break;

            case "/directors":
                $id = $data['id'] ?? null;
                $directorController = new DirectorController;
                $directorController->update($id, $data);
                break;

            case "/stars":
                $id = $data['id'] ?? null;
                $starController = new StarController;
                $starController->update($id, $data);
                break;

            default:
                $this->notFound();
                break;
        }
    }

    private function handleDeleteRequests(string $requestUri): void
    {
        $data = $this->filterPostData($_POST);

        switch ($requestUri) {
            case "/films":
                $bookController = new FilmController;
                $bookController->delete((int)$data['id']);
                break;

            case "/studios":
                $studiosController = new StudioController;
                $studiosController->delete((int)$data['id']);
                break;

            case "/categories":
                $categoryController = new CategoryController;
                $categoryController->delete((int)$data['id']);
                break;

            case "/directors":
                $authorController = new DirectorController;
                $authorController->delete((int)$data['id']);
                break;

            case "/stars":
                $starController = new StarController;
                $starController->delete((int)$data['id']);
                break;

            default:
                $this->notFound();
                break;
        }
    }

    private function methodNotAllowed(): void
    {
        header($_SERVER["SERVER_PROTOCOL"] . ' 405 Not Found');
        Display::message("405 Method not allowed", "error");
    }

    private function notFound(): void
    {
        header($_SERVER["SERVER_PROTOCOL"] . ' 404 Not Found');
        Display::message("404 Not found", "error");
    }

    private function filterPostData(array $data): array
    {
        // Remove unnecessary keys in a clean and simple way
        $filterKeys = ['_method', 'submit', 'btn-del', 'btn-save', 'btn-edit', 'btn-plus', 'btn-update'];
        return array_diff_key($data, array_flip($filterKeys));
    }
}