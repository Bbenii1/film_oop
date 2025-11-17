<?php

use App\Models\CategoryModel;
use App\Models\DirectorModel;
use App\Models\StarModel;

$html = <<<HTML
<div class="form-container">
    <h2>Add a New Film</h2>
    <form method='post' action='/films' class="edit-form">
        <div class="form-group">
            <label for="title">Title</label>
            <input type="text" name="title" id="title">
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="age_restriction">Age Restriction</label>
                <input type="text" min="1" name="age_restriction" id="age_restriction">
            </div>
            <div class="form-group">
                <label for="release_year">Release Year</label>
                <input type="number" name="release_year" id="release_year">
            </div>
        </div>
        
        <div class="form-row">
            <div class="form-group">
                <label for="subtitle">Subtitle</label>
                <input type="text" name="subtitle" id="subtitle">
            </div>
            
            <div class="form-group">
                <label for="language">Language</label>
                <input type="text" name="language" id="language">
            </div>
        </div>
        
        
        <div class="form-row">
            <div class="form-group">
                <label for="star">Stars</label>
                <div class="checkbox-container" name="star" id="star" >%s</div>
            </div>
        </div>
        
        <div class="form-group">
            <label for="cover_url">Cover URL</label>
            <input type="url" name="cover_url" id="cover_url">
        </div>

        <div class="form-group">
            <label for="description">Description</label>
            <input type="text" name="description" id="description">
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

$starOptions = "";
$starModel = new StarModel;
$stars = $starModel->all();
foreach ($stars as $star) {
    $starOptions .= "<div class='checkbox-item'><input type='checkbox' id='a". $star->id ."' name='stars[]' value='". $star->id ."'><label for='a". $star->id ."'>". $star->name ."</label></div>";
}

$directorOptions = "";
$directorModel = new DirectorModel;
$directors = $directorModel->all();
foreach ($directors as $director) {
    $directorOptions .= "<div class='checkbox-item'><input type='checkbox' id='a". $director->id ."' name='directors[]' value='". $director->id ."'><label for='a". $director->id ."'>". $director->first_name ." ". $director->last_name ."</label></div>";
}

$categoryOptions = "";
$categoryModel = new CategoryModel;
$categories = $categoryModel->all();
foreach ($categories as $category) {
    $categoryOptions .= "<div class='checkbox-item'><input type='checkbox' id='g". $category->id ."' name='categories[]' value='". $category->id ."'><label for='g". $category->id ."'>". $category->name ."</label></div>";
}

printf($html, $starOptions, $directorOptions, $categoryOptions);
?>

<!-- simplified: rely on global styles -->