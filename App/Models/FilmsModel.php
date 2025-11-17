<?php

namespace App\Models;

use App\Models\StudioModel;
use PDOException;

class FilmsModel extends Model
{
    public ?int $id = null;
    public ?string $title = null;
    public ?bool $subtitle = null;
    public ?string $age_restriction = null;
    public ?string $cover_url = null;
    public ?string $language = null;
    public ?int $release_year = null;
    public ?string $description = null;
    public ?int $star_1 = 0;
    public ?int $star_2 = 0;
    public ?int $star_3 = 0;
    public ?int $star_4 = 0;
    public ?int $star_5 = 0;

    protected static $table = 'film';

    public function __construct(
            ?int  $id = null,
            ?string $title = null,
            ?bool $subtitle = null,
            ?string $age_restriction = null,
            ?string $cover_url = null,
            ?string $language = null,
            ?int $release_year = null,
            ?string $description = null,)
    {
        parent::__construct();
        if ($id != null) {
            $this->id = $id;
        }
        if ($title != null) {
            $this->title = $title;
        }
        if ($subtitle != null) {
            $this->subtitle = $subtitle;
        }
        if ($age_restriction != null) {
            $this->age_restriction = $age_restriction;
        }
        if ($cover_url != null) {
            $this->cover_url = $cover_url;
        }
        if ($language != null) {
            $this->language = $language;
        }
        if ($release_year != null) {
            $this->release_year = $release_year;
        }
        if ($description != null) {
            $this->description = $description;
        }
    }

    public function saveFilmDirector(int $filmID, array $directors) {
        $sql = "
            INSERT INTO film_director (film_id, director_id)
            VALUES (:film_id, :director_id)";

        try {
            foreach ($directors as $directorID) {
                $this->db->execSql($sql, [
                    ':film_id' => $filmID,
                    ':director_id' => $directorID
                ]);
            }
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }

    public function saveFilmStar(int $filmID, array $stars) {
        $sql = "
            INSERT INTO film_star (film_id, star_id)
            VALUES (:film_id, :star_id)";
        try {
            foreach ($stars as $starID) {
                $this->db->execSql($sql, [
                    ':film_id' => $filmID,
                    ':star_id' => $starID
                ]);
            }
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }
    public function saveFilmCategory(int $filmID, array $categories) {
        $sql = "
            INSERT INTO film_category (film_id, category_id)
            VALUES (:film_id, :category_id)";

        try {
            foreach ($categories as $categoryID) {
                $this->db->execSql($sql, [
                    ':film_id' => $filmID,
                    ':category_id' => $categoryID
                ]);
            }
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }

    public function editFilmCategory($id, $categories)
    {
        try {
            // remove old authors
            $this->db->execSql("
                DELETE FROM film_category WHERE film_id = :film_id",
                [':film_id' => $id]);

            // insert new authors
            if (!is_array($categories)) {
                $categories = $categories === '' || $categories === null ? [] : [(int)$categories];
            }
            $categories = array_values(array_filter(array_map('intval', $categories), fn($v) => $v > 0));
            if (!empty($categories)) {
                $this->saveFilmCategory($id, $categories);
            }
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }

    public function editFilmStar($id, $stars)
    {
        try {
            // remove old stars
            $this->db->execSql("
                DELETE FROM film_star WHERE film_id = :film_id",
                [':film_id' => $id]);

            // insert new stars
            if (!is_array($stars)) {
                $stars = $stars === '' || $stars === null ? [] : [(int)$stars];
            }
            $stars = array_values(array_filter(array_map('intval', $stars), fn($v) => $v > 0));
            if (!empty($stars)) {
                $this->saveFilmStar($id, $stars);
            }
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }

    public function editFilmDirector($id, $directors)
    {
        try {
            // remove old authors
            $this->db->execSql("
                DELETE FROM film_director WHERE film_id = :film_id",
                [':film_id' => $id]);

            // insert new authors
            $this->saveFilmDirector($id, $directors);
            return true;
        }
        catch (PDOException $e) {
            return false;
        }
    }

    public function allDirectors()
    {
        $sql = "
            SELECT director_id FROM film_director
            WHERE film_id = :film_id
        ";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return $qryResult;
    }

    public function allCategories()
    {
        $sql = "
            SELECT category_id FROM film_category
            WHERE film_id = :film_id
        ";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return $qryResult;
    }

    public function allStars()
    {
        $sql = "
            SELECT star_id FROM film_star
            WHERE film_id = :film_id
        ";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return $qryResult;
    }

    public function getDirectorsByFilmID() {

        $sql = "
            SELECT GROUP_CONCAT(CONCAT(d.first_name, ' ', d.last_name) SEPARATOR ', ') as name
            FROM film_director fd
            JOIN director d ON fd.director_id = d.id
            WHERE fd.film_id = :film_id";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return $qryResult;
    }

    public function getCategoryByFilmID() {

        $sql = "
            SELECT GROUP_CONCAT(CONCAT(c.name) SEPARATOR ', ') as category
            FROM film_category fc
            JOIN category c ON fc.category_id = c.id
            WHERE fc.film_id = :film_id";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return $qryResult;
    }

    public function getStarByFilmID() {

        $sql = "
            SELECT GROUP_CONCAT(CONCAT(s.name) SEPARATOR ', ') as name
            FROM film_star fs
            JOIN star s ON fs.star_id = s.id
            WHERE fs.film_id = :film_id";
        $qryResult = $this->db->execSql($sql, ['film_id' => $this->id]);
        return $qryResult;
    }

    public function addStarRating($filmId, $rating) {
        $column = null;
        if ($rating >= 1 && $rating <= 5) {
            $column = 'star_' . ((int)$rating);
        }
        if (!$column) return false;
        $sql = "UPDATE " . self::$table . " SET $column = $column + 1 WHERE id = :id";
        return $this->db->execSql($sql, ['id' => $filmId]);
    }

    /**
     * Returns the average user star rating (float); returns null if no votes
     */
    public function getAverageRating(): ?float {
        $counts = [$this->star_1, $this->star_2, $this->star_3, $this->star_4, $this->star_5];
        $total = 0;
        $sum = 0;
        foreach ($counts as $i => $c) {
            $v = (int)$c;
            $sum += $v * ($i+1);
            $total += $v;
        }
        return $total > 0 ? round($sum/$total, 1) : null;
    }

    /** Returns the user star vote count */
    public function getRatingVoteCount(): int {
        return (int)$this->star_1 + (int)$this->star_2 + (int)$this->star_3 + (int)$this->star_4 + (int)$this->star_5;
    }

    public function filter(array $filters = [], $orderBy = []): array
    {
        $sql = "SELECT DISTINCT b.* FROM `" . static::$table . "` b";
        $params = [];

        if (!empty($filters['director_id'])) {
            $sql .= " 
            INNER JOIN film_director fd ON fd.film_id = b.id
        ";
        }

        if (!empty($filters['category_id'])) {
            $sql .= " 
            INNER JOIN film_category fc ON fc.film_id = b.id
        ";
        }
        if (!empty($filters['star_id'])) {
            $sql .= " 
            INNER JOIN film_star fs ON fs.film_id = b.id
        ";
        }

        $whereClauses = [];

        

        // Language
        if (!empty($filters['language'])) {
            $whereClauses[] = "b.language = :language";
            $params['language'] = strtoupper($filters['language']);
        }

        // Author
        if (!empty($filters['director_id']) && is_array($filters['director_id'])) {
            $placeholders = [];
            foreach ($filters['director_id'] as $index => $directorID) {
                $paramName = "director_$index";
                $placeholders[] = ":$paramName";
                $params[$paramName] = (int)$directorID;
            }
            $whereClauses[] = "fd.director_id IN (" . implode(", ", $placeholders) . ")";
        }

        // Genre
        if (!empty($filters['category_id']) && is_array($filters['category_id'])) {
            $placeholders = [];
            foreach ($filters['category_id'] as $index => $categoryID) {
                $paramName = "category_$index";
                $placeholders[] = ":$paramName";
                $params[$paramName] = (int)$categoryID;
            }
            $whereClauses[] = "fc.category_id IN (" . implode(", ", $placeholders) . ")";
        }

        // Star
        if (!empty($filters['star_id']) && is_array($filters['star_id'])) {
            $placeholders = [];
            foreach ($filters['star_id'] as $index => $starID) {
                $paramName = "star_$index";
                $placeholders[] = ":$paramName";
                $params[$paramName] = (int)$starID;
            }
            $whereClauses[] = "fs.star_id IN (" . implode(", ", $placeholders) . ")";
        }
        
        if (!empty($whereClauses)) {
            $sql .= " WHERE " . implode(" AND ", $whereClauses);
        }

        $sql .= self::orderBy($orderBy);

        $qryResult = $this->db->execSql($sql, $params);

        if (empty($qryResult)) {
            return [];
        }

        $results = [];
        foreach ($qryResult as $row) {
            $results[] = $this->mapToModel($row);
        }

        return $results;
    }

}