<?php

use App\Models\StarModel;
use App\Models\DirectorModel;
use App\Models\CategoryModel;

$html = <<<HTML
<div class="form-container">
    <h2>Edit film</h2>
    <form method='post' action='/films' class="edit-form">
        <input type="hidden" name="_method" value="PATCH">
        <input type="hidden" name="id" value="{$film->id}">
        
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title" value="{$film->title}">
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="age_restriction">Age Restriction</label>
                <input type="text" min="1" name="age_restriction" id="age_restriction" value="{$film->age_restriction}">
            </div>
            <div class="form-group">
                <label for="release_year">Release Year</label>
                <input type="number" name="release_year" id="release_year" value="{$film->release_year}">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="subtitle">Subtitle</label>
                <input type="text" name="subtitle" id="subtitle" value="{$film->subtitle}">
            </div>
            
            <div class="form-group">
                <label for="language">Language</label>
                <input type="text" name="language" id="language" value="{$film->language}">
            </div>
        </div>
        
        
        <div class="form-row">
            <div class="form-group">
                <label for="stars">Stars</label>
                <div class="checkbox-container" name="stars" id="stars" >%s</div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="cover_url">Cover URL</label>
            <input type="url" name="cover_url" id="cover_url" value="{$film->cover_url}">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <input type="text" name="description" id="description" value="{$film->description}">
        </div>
        
        <div class="checkbox-group">
            <label for="director">Directors:</label>
            <div class="checkbox-container" name="director" id="director" >%s</div>
        </div>
        
        <div class="checkbox-group">
            <label for="category">Categories:</label>
            <div class="checkbox-container" name="category" id="category" >%s</div>
        </div>
        
        <div class="form-actions">
            <button type="submit" name="btn-update" class="btn-save"><i class="fa fa-save"></i>&nbsp;Save</button>
        </div>
    </form>
    <form method="post" action="/films">
        <div class="form-actions-back">
        <input type="hidden" name="_method" value="GET">
            <button type="submit" name="btn-cancel" class="btn-cancel"><i class="fa fa-undo"></i>&nbsp;Back</button>
        </div>
    </form>
</div>
HTML;

$activeStar = [];
$activeDirector = [];
$activeCategory = [];
// Load existing relations for pre-selects
$directorIds = $film->allDirectors();
if (is_array($directorIds)) {
    foreach ($directorIds as $row) {
        if (isset($row['director_id'])) {
            $activeDirector[] = (int)$row['director_id'];
        }
    }
}
$categoryIds = $film->allCategories();
if (is_array($categoryIds)) {
    foreach ($categoryIds as $row) {
        if (isset($row['category_id'])) {
            $activeCategory[] = (int)$row['category_id'];
        }
    }
}
$starIds = $film->allStars();
if (is_array($starIds)) {
    foreach ($starIds as $row) {
        if (isset($row['star_id'])) {
            $activeStar[] = (int)$row['star_id'];
        }
    }
}

$directorOptions = "";
$directorModel = new DirectorModel;
$allDirectors = $directorModel->all();
foreach ($allDirectors as $director) {
    if (in_array($director->id, $activeDirector)) {
        $directorOptions .= "<div class='checkbox-item'><input type='checkbox' id='a" . $director->id . "' name='directors[]' value='" . $director->id . "' checked><label for='a". $director->id ."'>". $director->first_name ." ". $director->last_name ."</label></div>";
    }
    else {
        $directorOptions .= "<div class='checkbox-item'><input type='checkbox' id='a" . $director->id . "' name='directors[]' value='" . $director->id . "'><label for='a" . $director->id . "'>" . $director->first_name . " " . $director->last_name . "</label></div>";
    }
}

$starOptions = "";
$starModel = new StarModel;
$stars = $starModel->all();
foreach ($stars as $star) {
    if (in_array($star->id, $activeStar)) {
        $starOptions .= "<div class='checkbox-item'><input type='checkbox' id='a" . $star->id . "' name='stars[]' value='" . $star->id . "' checked><label for='a". $star->id ."'>". $star->name ."</label></div>";
    }
    else {
        $starOptions .= "<div class='checkbox-item'><input type='checkbox' id='a" . $star->id . "' name='stars[]' value='" . $star->id . "'><label for='a" . $star->id . "'>" . $star->name . "</label></div>";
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
printf($html, $starOptions, $directorOptions, $categoryOptions);
?>

<!-- simplified: rely on global styles -->