<?php

$directorCards = "";
foreach ($directors as $director) {
    $directorCards .= <<<HTML
    <div class="app-card">
        <div class="app-card-info">
            <h2 class="app-card-name">{$director->first_name} {$director->last_name}</h2>
            <p class="app-card-bio">{$director->bio}</p>
        </div>

        <div class="app-card-actions">
            <form method="post" action="/directors/edit">
                <input type="hidden" name="id" value="{$director->id}">
                <button type="submit" name="btn-edit" title="Edit"><i class="fa fa-edit"></i></button>
            </form>
            <form method="post" action="/directors">
                <input type="hidden" name="id" value="{$director->id}">
                <input type="hidden" name="_method" value="DELETE">
                <button type="submit" name="btn-del" title="Delete"><i class="fa fa-trash trash"></i></button>
            </form>
        </div>
    </div>
    HTML;
}

$html = <<<HTML
    <h1>Authors</h1>
    <div class="authors-header">
        <form class="table-header" method="post" action="/directors/create">
            <button type="submit" name="btn-plus" title="New">
                <i class="fa fa-plus plus"></i>
            </button>
        </form>
    </div>

    <div class="authors-grid">
        %s
    </div>
HTML;

echo sprintf($html, $directorCards);
