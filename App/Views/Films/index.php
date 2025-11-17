<?php

use App\Models\DirectorModel;
use App\Models\CategoryModel;
use App\Models\StarModel;

$activeStar = $_GET['stars'] ?? [];
$activeDirector   = $_GET['directors'] ?? [];
$activeCategory    = $_GET['categories'] ?? [];
$activeLanguage  = strtoupper(trim($_GET['language'] ?? ''));

$starOption = "";
$starModel = new StarModel;
$allStars = $starModel->all();
foreach ($allStars as $star) {
    if (in_array($star->id, $activeStar)) {
        $starOption .= "<div class='checkbox-item'><input type='checkbox' id='a" . $star->id . "' name='stars[]' value='" . $star->id . "' checked><label for='a". $star->id ."'>". $star->name ."</label></div>";
    }
    else {
        $starOption .= "<div class='checkbox-item'><input type='checkbox' id='a" . $star->id . "' name='stars[]' value='" . $star->id . "'><label for='a" . $star->id . "'>" . $star->name . "</label></div>";
    }
}

$directorOption = "";
$directorModel = new DirectorModel;
$allDirectors = $directorModel->all();
foreach ($allDirectors as $director) {
    if (in_array($director->id, $activeDirector)) {
        $directorOption .= "<div class='checkbox-item'><input type='checkbox' id='a" . $director->id . "' name='directors[]' value='" . $director->id . "' checked><label for='a". $director->id ."'>". $director->first_name ." ". $director->last_name ."</label></div>";
    }
    else {
        $directorOption .= "<div class='checkbox-item'><input type='checkbox' id='a" . $director->id . "' name='directors[]' value='" . $director->id . "'><label for='a" . $director->id . "'>" . $director->first_name . " " . $director->last_name . "</label></div>";
    }
}

$categoryOptions = "";
$categoryModel = new CategoryModel();
$categories = $categoryModel->all();
foreach ($categories as $category) {
    if (in_array($category->id, $activeCategory)) {
        $categoryOptions .= "<div class='checkbox-item'><input type='checkbox' id='g" . $category->id . "' name='categories[]' value='" . $category->id . "' checked ><label for='g" . $category->id . "'>" . $category->name . "</label></div>";
    }
    else {
        $categoryOptions .= "<div class='checkbox-item'><input type='checkbox' id='g" . $category->id . "' name='categories[]' value='" . $category->id . "'><label for='g" . $category->id . "'>" . $category->name . "</label></div>";
    }
}

$tableBody = "";
foreach ($films as $film) {

    $stars = $film->getStarByFilmID();
    $directors = $film->getDirectorsByFilmID();
    $categories = $film->getCategoryByFilmID();
    $starsName = $stars[0]['name'] ?? '';
    $directorName = $directors[0]['name'] ?? '';
    $categoryName = $categories[0]['category'] ?? '';

    $ratingHtml = '';
    $avg = $film->getAverageRating();
    $voteCount = $film->getRatingVoteCount();
    $starsDisplay = '';
    $avgInt = is_null($avg) ? 0 : (int)round($avg);
    for ($i = 1; $i <= 5; $i++) {
        $starsDisplay .= ($i <= $avgInt) ? '★' : '☆';
    }
    $avgStr = is_null($avg) ? 'No rating' : number_format($avg, 1) . ' / 5' . ($voteCount > 0 ? " ($voteCount)" : '');
    // rating form: simple inline buttons with values 1-5
    $rateForm = '<form method="post" action="/films/rate" class="rate-bar" style="margin-bottom:0.7em;">'
      . '<input type="hidden" name="film_id" value="' . $film->id . '">';
    for ($i = 1; $i <= 5; $i++) {
      $rateForm .= '<button type="submit" name="rating" value="'.$i.'" style="border:none; background:transparent; font-size:1.25em; color:'.($i <= $avgInt?'#ffa100':'#bbb').'; cursor:pointer; padding:0 1px;">'.($i <= $avgInt?'★':'☆').'</button>';
    }
    $rateForm .= '</form>';
    $ratingHtml = '<li><strong>Rating:</strong> ' . $rateForm . ' <span style="margin-left:.5em; font-weight:500; color:#ffa100;">'.$avgStr.'</span></li>';

    $tableBody .=
        <<<HTML
    <div class="film-card">
        <img class="film-card-cover" src="{$film->cover_url}" alt="">
            <div class="film-card-info">
            <h2 class="film-card-title">{$film->title}</h2>
            <h5 class="film-card-directors">{$directorName}</h5>
            <ul class="film-card-meta">
                <li><strong>Category:</strong> {$categoryName}</li>
                <li><strong>Age restriction:</strong> {$film->age_restriction}</li>
                <li><strong>Language:</strong> {$film->language}</li>
                <li><strong>Subtitle:</strong> {$film->subtitle}</li>
                <li><strong>Release Year:</strong> {$film->release_year}</li>
                <li><strong>Director:</strong> {$directorName}</li>
                <li><strong>Stars:</strong> {$starsName}</li>
                $ratingHtml
                <li><strong>Description:</strong> {$film->description}</li>
            </ul>
        </div>
        <div class="film-card-actions">
        <form method="post" action="/films/edit">
          <input type="hidden" name="id" value="{$film->id}">
          <button type="submit" name="btn-edit" title="Edit">
            <i class="fa fa-edit"></i>
          </button>
        </form>
    
        <form method="post" action="/films">
          <input type="hidden" name="id" value="{$film->id}">
          <input type="hidden" name="_method" value="DELETE">
          <button type="submit" name="btn-del" title="Delete">
            <i class="fa fa-trash trash"></i>
          </button>
        </form>
      </div>
    </div>
HTML;
}

$html =
<<<HTML
    <h1>films</h1>
    %s
    <table>        
        <tbody>
        <div class="film-card-grid">
        %s
        </div>
        </tbody>
    </table>
HTML;

$filterForm = <<<HTML
<div class="table-header">
    <form method="post" action="/films/create">
        <button type="submit" name="btn-plus" title="New">+</button>
    </form>
</div>
<form method="GET" id="filter-form" action="/films">
    <div class="filter-group">
        <label>Stars: </label>
        <div class="checkbox-field">%s</div>
        <label for="language" style="margin-top:.7em;">Language:</label>
        <input type="text" name="language" id="language" maxlength="2" placeholder="EN/HU/..">
    </div>
    <div class="filter-group">
        <label>Directors: </label>
        <div class="checkbox-field">%s</div>
    </div>
    <div class="filter-group">
        <label>Categories: </label>
        <div class="checkbox-field">%s</div>
    </div>
    <div class="filter-actions">
        <input type="submit" value="Apply filters">
        <button type="button" class="clear-btn" onclick="window.location.href='/films'">Clear filters</button>
    </div>
</form>
HTML;

$noFilmFound = "<h2>No films found! :c</h2>";

$filterFormString = sprintf($filterForm, $starOption, $directorOption, $categoryOptions);

if ($films) {
    echo sprintf($html, $filterFormString, $tableBody);
}
else {
    echo sprintf($html, $filterFormString, $noFilmFound);
}