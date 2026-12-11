<?php

namespace App\Models;

use CodeIgniter\Model;

class NewsModel extends Model
{
    protected $table            = 'articles';
    protected $primaryKey       = 'id';
    protected $returnType       = 'array';
    protected $useTimestamps    = true;
    protected $allowedFields    = [
        'category_id', 'author_id', 'title', 'slug', 'summary',
        'content', 'image', 'status', 'is_featured', 'views', 'published_at',
    ];

    public function getPublished(?int $categoryId = null, ?string $search = null, int $perPage = 6): array
    {
        $b = $this->select("articles.*, categories.name AS category_name, categories.slug AS category_slug, CONCAT(users.first_name, ' ', users.last_name) AS author_name")
            ->join('categories', 'categories.id = articles.category_id')
            ->join('users', 'users.id = articles.author_id')
            ->where('articles.status', 'published');

        if ($categoryId !== null && $categoryId > 0) {
            $b->where('articles.category_id', $categoryId);
        }
        if ($search !== null && trim($search) !== '') {
            $q = trim($search);
            $b->groupStart()->like('articles.title', $q)->orLike('articles.content', $q)->orLike('categories.name', $q)->groupEnd();
        }

        return $b->orderBy('articles.published_at', 'DESC')->orderBy('articles.id', 'DESC')->paginate($perPage);
    }

    public function findPublishedBySlug(string $slug): ?array
    {
        return $this->select("articles.*, categories.name AS category_name, categories.slug AS category_slug, CONCAT(users.first_name, ' ', users.last_name) AS author_name")
            ->join('categories', 'categories.id = articles.category_id')
            ->join('users', 'users.id = articles.author_id')
            ->where('articles.slug', $slug)
            ->where('articles.status', 'published')
            ->first() ?: null;
    }

    public function getAdminArticles(?int $authorId = null, int $perPage = 10): array
    {
        $b = $this->select("articles.*, categories.name AS category_name, CONCAT(users.first_name, ' ', users.last_name) AS author_name")
            ->join('categories', 'categories.id = articles.category_id')
            ->join('users', 'users.id = articles.author_id');
        if ($authorId !== null) {
            $b->where('articles.author_id', $authorId);
        }

        return $b->orderBy('articles.created_at', 'DESC')->paginate($perPage);
    }

    public function getCategories(): array
    {
        return $this->db->table('categories')
            ->select('categories.*, COUNT(articles.id) AS article_count')
            ->join('articles', 'articles.category_id = categories.id', 'left')
            ->groupBy('categories.id')
            ->orderBy('categories.id', 'ASC')
            ->get()->getResultArray();
    }

    public function getUsers(): array
    {
        return $this->db->table('users')
            ->select('users.*, COUNT(articles.id) AS article_count')
            ->join('articles', 'articles.author_id = users.id', 'left')
            ->groupBy('users.id')
            ->orderBy('users.created_at', 'DESC')
            ->get()->getResultArray();
    }

    public function makeSlug(string $table, string $text, ?int $ignoreId = null): string
    {
        helper('text');
        $base = url_title(trim($text), '-', true) ?: 'item';
        $slug = $base;
        $i    = 1;
        while (true) {
            $b = $this->db->table($table)->where('slug', $slug);
            if ($ignoreId !== null) {
                $b->where('id !=', $ignoreId);
            }
            if ($b->countAllResults() === 0) {
                return $slug;
            }
            $slug = $base . '-' . $i++;
        }
    }
}
