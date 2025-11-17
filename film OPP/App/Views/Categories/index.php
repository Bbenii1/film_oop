<?php

$categoryCard = "";
foreach ($categories as $category) {
    $categoryCard .= <<<HTML
    <div class="app-card">
        <!-- Info -->
        <div class="app-card-info">
            <h2 class="app-card-name">{$category->name}</h2>
        </div>

        <!-- Actions -->
        <div class="app-card-actions">
            <form method="post" action="/categories/edit">
                <input type="hidden" name="id" value="{$category->id}">
                <button type="submit" name="btn-edit" title="Edit"><i class="fa fa-edit"></i></button>
            </form>
            <form method="post" action="/categories">
                <input type="hidden" name="id" value="{$category->id}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" name="btn-del" title="Delete"><i class="fa fa-trash trash"></i></button>
            </form>
        </div>
    </div>
    HTML;
}

$html = <<<HTML
    <h1>Categories</h1>
    <div class="authors-header">
        <form class="table-header" method="post" action="/categories/create">
            <button type="submit" name="btn-plus" title="New">
                <i class="fa fa-plus plus"></i>
            </button>
        </form>
    </div>

    <div class="authors-grid">
        %s
    </div>
HTML;

echo sprintf($html, $categoryCard);
