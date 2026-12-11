<?php

namespace App\Controllers;

use App\Models\NewsModel;
use CodeIgniter\Exceptions\PageNotFoundException;
use CodeIgniter\HTTP\RedirectResponse;
use CodeIgniter\HTTP\ResponseInterface;

class NewsController extends BaseController
{
    private const SEEDED_IMAGES = [
        'uploads/articles/ai-neural-chip.svg',
        'uploads/articles/cloud-developer-ops.svg',
        'uploads/articles/cyber-shield-datacenter.svg',
        'uploads/articles/robotics-automation.svg',
        'uploads/articles/science-quantum-lab.svg',
        'uploads/articles/tech-devices-studio.svg',
        'uploads/articles/space-observatory.svg',
    ];

    public function index(): string
    {
        $m = new NewsModel();
        return $this->render('app', [
            'page'       => 'home',
            'pageTitle'  => 'Latest News',
            'heading'    => 'Latest News',
            'isHome'     => true,
            'isSearch'   => false,
            'articles'   => $m->getPublished(null, null, 6),
            'categories' => $this->navCategories,
            'pager'      => null,
            'query'      => '',
            'selectedCat'=> 0,
        ]);
    }

    public function latest(): string
    {
        $m = new NewsModel();
        return $this->render('app', [
            'page'       => 'home',
            'pageTitle'  => 'Latest News',
            'heading'    => 'Latest News',
            'isHome'     => false,
            'isSearch'   => false,
            'articles'   => $m->getPublished(null, null, 6),
            'categories' => $this->navCategories,
            'pager'      => $m->pager,
            'query'      => '',
            'selectedCat'=> 0,
        ]);
    }

    public function category(string $slug): string
    {
        $cat = db_connect()->table('categories')->where('slug', $slug)->get()->getRowArray();
        if (! $cat) {
            throw PageNotFoundException::forPageNotFound('Category not found.');
        }

        $m = new NewsModel();
        return $this->render('app', [
            'page'       => 'home',
            'pageTitle'  => $cat['name'],
            'heading'    => $cat['name'],
            'isHome'     => false,
            'isSearch'   => false,
            'articles'   => $m->getPublished((int) $cat['id'], null, 6),
            'categories' => $this->navCategories,
            'pager'      => $m->pager,
            'query'      => '',
            'selectedCat'=> (int) $cat['id'],
        ]);
    }

    public function show(string $slug): string
    {
        $article = (new NewsModel())->findPublishedBySlug($slug);
        if (! $article) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }

        return $this->render('app', ['page' => 'article', 'pageTitle' => $article['title'], 'article' => $article]);
    }

    public function search(): string
    {
        $q     = trim((string) $this->request->getGet('q'));
        $catId = (int) $this->request->getGet('category');
        $m     = new NewsModel();

        $articles = ($q !== '' || $catId > 0) ? $m->getPublished($catId > 0 ? $catId : null, $q !== '' ? $q : null, 6) : [];

        return $this->render('app', [
            'page'       => 'home',
            'pageTitle'  => 'Search',
            'heading'    => 'Search articles',
            'isHome'     => false,
            'isSearch'   => true,
            'articles'   => $articles,
            'categories' => $this->navCategories,
            'pager'      => $articles !== [] ? $m->pager : null,
            'query'      => $q,
            'selectedCat'=> $catId,
        ]);
    }

    public function register(): string|RedirectResponse
    {
        return $this->currentUser ? redirect()->to(site_url('profile')) : $this->render('app', ['page' => 'register', 'pageTitle' => 'Register']);
    }

    public function attemptRegister(): RedirectResponse
    {
        $rules = [
            'first_name' => 'required|min_length[2]', 'last_name' => 'required|min_length[2]',
            'email' => 'required|valid_email|is_unique[users.email]',
            'password' => 'required|min_length[8]', 'password_confirm' => 'required|matches[password]',
        ];
        if (! $this->validate($rules, ['email' => ['is_unique' => 'An account with this email address already exists.']])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        db_connect()->table('users')->insert([
            'first_name' => trim((string) $this->request->getPost('first_name')),
            'last_name'  => trim((string) $this->request->getPost('last_name')),
            'email'      => strtolower(trim((string) $this->request->getPost('email'))),
            'password'   => password_hash((string) $this->request->getPost('password'), PASSWORD_DEFAULT),
            'role'       => 'reader',
            'created_at' => date('Y-m-d H:i:s'),
        ]);

        return redirect()->to(site_url('login'))->with('success', 'Registration successful. Please log in.');
    }

    public function login(): string|RedirectResponse
    {
        return $this->currentUser ? redirect()->to(site_url('profile')) : $this->render('app', ['page' => 'login', 'pageTitle' => 'Login']);
    }

    public function attemptLogin(): RedirectResponse
    {
        if (! $this->validate(['email' => 'required|valid_email', 'password' => 'required'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $email = strtolower(trim((string) $this->request->getPost('email')));
        $user  = db_connect()->table('users')->where('email', $email)->get()->getRowArray();
        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Invalid email address or password.');
        }

        $this->session->regenerate(true);
        $this->session->set('isLoggedIn', true);
        $this->session->set('user', [
            'id' => (int) $user['id'], 'first_name' => $user['first_name'], 'last_name' => $user['last_name'],
            'email' => $user['email'], 'role' => strtolower($user['role']), 'bio' => $user['bio'] ?? '',
        ]);

        return redirect()->to(site_url(in_array(strtolower($user['role']), ['admin', 'editor', 'reporter'], true) ? 'admin' : '/'))
            ->with('success', 'Welcome back, ' . $user['first_name'] . '!');
    }

    public function logout(): RedirectResponse
    {
        $this->session->remove(['user', 'isLoggedIn']);
        $this->session->regenerate(true);
        return redirect()->to(site_url('login'))->with('success', 'Logged out successfully.');
    }

    public function profile(): string|RedirectResponse
    {
        $user = db_connect()->table('users')->where('id', (int) $this->currentUser['id'])->get()->getRowArray();
        return $user ? $this->render('app', ['page' => 'profile', 'pageTitle' => 'My Profile', 'user' => $user]) : redirect()->to(site_url('login'));
    }

    public function updateProfile(): RedirectResponse
    {
        if (! $this->validate(['first_name' => 'required|min_length[2]', 'last_name' => 'required|min_length[2]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $fn = trim((string) $this->request->getPost('first_name'));
        $ln = trim((string) $this->request->getPost('last_name'));
        $bio = trim((string) $this->request->getPost('bio'));
        db_connect()->table('users')->where('id', (int) $this->currentUser['id'])->update(['first_name' => $fn, 'last_name' => $ln, 'bio' => $bio]);
        $u = $this->session->get('user');
        $u['first_name'] = $fn; $u['last_name'] = $ln; $u['bio'] = $bio;
        $this->session->set('user', $u);
        return redirect()->to(site_url('profile'))->with('success', 'Profile updated.');
    }

    public function updatePassword(): RedirectResponse
    {
        if (! $this->validate(['current_password' => 'required', 'new_password' => 'required|min_length[8]', 'confirm_password' => 'required|matches[new_password]'])) {
            return redirect()->back()->with('errors', $this->validator->getErrors());
        }
        $db   = db_connect();
        $user = $db->table('users')->where('id', (int) $this->currentUser['id'])->get()->getRowArray();
        if (! $user || ! password_verify((string) $this->request->getPost('current_password'), $user['password'])) {
            return redirect()->back()->with('error', 'Current password is incorrect.');
        }
        $db->table('users')->where('id', (int) $user['id'])->update(['password' => password_hash((string) $this->request->getPost('new_password'), PASSWORD_DEFAULT)]);
        return redirect()->to(site_url('profile'))->with('success', 'Password updated.');
    }

    public function admin(): string
    {
        $m  = new NewsModel();
        $db = db_connect();
        $isRep = strtolower((string) $this->currentUser['role']) === 'reporter';

        return $this->render('app', [
            'page'            => 'admin',
            'tab'             => 'dashboard',
            'pageTitle'       => 'Dashboard',
            'totalArticles'   => $db->table('articles')->countAllResults(),
            'publishedCount'  => $db->table('articles')->where('status', 'published')->countAllResults(),
            'totalCategories' => $db->table('categories')->countAllResults(),
            'totalUsers'      => $db->table('users')->countAllResults(),
            'articles'        => $m->getAdminArticles($isRep ? (int) $this->currentUser['id'] : null, 6),
            'pager'           => null,
        ]);
    }

    public function adminArticles(): string
    {
        $m     = new NewsModel();
        $isRep = strtolower((string) $this->currentUser['role']) === 'reporter';

        return $this->render('app', [
            'page'      => 'admin',
            'tab'       => 'articles',
            'pageTitle' => 'Manage News',
            'articles'  => $m->getAdminArticles($isRep ? (int) $this->currentUser['id'] : null, 10),
            'pager'     => $m->pager,
        ]);
    }

    public function createArticle(): string
    {
        return $this->render('app', ['page' => 'article_form', 'pageTitle' => 'Add article', 'isEdit' => false, 'item' => null, 'categories' => $this->navCategories]);
    }

    public function storeArticle(): RedirectResponse
    {
        $rules = ['title' => 'required|min_length[5]', 'category_id' => 'required|integer|is_not_unique[categories.id]', 'content' => 'required|min_length[20]', 'status' => 'required|in_list[draft,published]'];
        $file  = $this->request->getFile('image');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = 'uploaded[image]|is_image[image]|max_size[image,2048]|ext_in[image,jpg,jpeg,png,webp]';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $m      = new NewsModel();
        $title  = trim((string) $this->request->getPost('title'));
        $slug   = trim((string) $this->request->getPost('slug'));
        $status = (string) $this->request->getPost('status');
        $img    = null;

        if ($file !== null && $file->isValid() && ! $file->hasMoved()) {
            $dir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'articles';
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $name = $file->getRandomName();
            $file->move($dir, $name);
            $img = 'uploads/articles/' . $name;
        }

        $m->insert([
            'category_id' => (int) $this->request->getPost('category_id'), 'author_id' => (int) $this->currentUser['id'],
            'title' => $title, 'slug' => $m->makeSlug('articles', $slug !== '' ? $slug : $title),
            'summary' => trim((string) $this->request->getPost('summary')), 'content' => trim((string) $this->request->getPost('content')),
            'image' => $img, 'status' => $status, 'published_at' => $status === 'published' ? date('Y-m-d H:i:s') : null,
        ]);

        return redirect()->to(site_url('admin/articles'))->with('success', 'Article saved.');
    }

    public function editArticle(int $id): string|ResponseInterface
    {
        $item = (new NewsModel())->find($id);
        if (! $item) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }
        if (! $this->canManage($item)) {
            return $this->forbidden();
        }
        return $this->render('app', ['page' => 'article_form', 'pageTitle' => 'Edit article', 'isEdit' => true, 'item' => $item, 'categories' => $this->navCategories]);
    }

    public function updateArticle(int $id): RedirectResponse|ResponseInterface
    {
        $m    = new NewsModel();
        $item = $m->find($id);
        if (! $item) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }
        if (! $this->canManage($item)) {
            return $this->forbidden();
        }

        $rules = ['title' => 'required|min_length[5]', 'category_id' => 'required|integer|is_not_unique[categories.id]', 'content' => 'required|min_length[20]', 'status' => 'required|in_list[draft,published]'];
        $file  = $this->request->getFile('image');
        if ($file !== null && $file->getError() !== UPLOAD_ERR_NO_FILE) {
            $rules['image'] = 'uploaded[image]|is_image[image]|max_size[image,2048]|ext_in[image,jpg,jpeg,png,webp]';
        }
        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $title  = trim((string) $this->request->getPost('title'));
        $slug   = trim((string) $this->request->getPost('slug'));
        $status = (string) $this->request->getPost('status');
        $img    = $item['image'];

        if ($file !== null && $file->isValid() && ! $file->hasMoved()) {
            $dir = FCPATH . 'uploads' . DIRECTORY_SEPARATOR . 'articles';
            if (! is_dir($dir)) {
                mkdir($dir, 0755, true);
            }
            $name = $file->getRandomName();
            $file->move($dir, $name);
            $this->deleteUnusedImage($m, $item['image'], $id);
            $img = 'uploads/articles/' . $name;
        }

        $m->update($id, [
            'category_id' => (int) $this->request->getPost('category_id'), 'title' => $title,
            'slug' => $m->makeSlug('articles', $slug !== '' ? $slug : $title, $id),
            'summary' => trim((string) $this->request->getPost('summary')), 'content' => trim((string) $this->request->getPost('content')),
            'image' => $img, 'status' => $status, 'published_at' => $status === 'published' ? ($item['published_at'] ?: date('Y-m-d H:i:s')) : null,
        ]);

        return redirect()->to(site_url('admin/articles'))->with('success', 'Article updated.');
    }

    public function deleteArticle(int $id): RedirectResponse|ResponseInterface
    {
        $m    = new NewsModel();
        $item = $m->find($id);
        if (! $item) {
            throw PageNotFoundException::forPageNotFound('Article not found.');
        }
        if (! $this->canManage($item)) {
            return $this->forbidden();
        }
        $old = $item['image'];
        $m->delete($id);
        $this->deleteUnusedImage($m, $old, $id);
        return redirect()->to(site_url('admin/articles'))->with('success', 'Article deleted.');
    }

    public function adminCategories(): string
    {
        return $this->render('app', ['page' => 'admin', 'tab' => 'categories', 'pageTitle' => 'Manage Categories', 'categories' => (new NewsModel())->getCategories()]);
    }

    public function createCategory(): string
    {
        return $this->render('app', ['page' => 'category_form', 'pageTitle' => 'Add category', 'isEdit' => false, 'item' => null]);
    }

    public function storeCategory(): RedirectResponse
    {
        if (! $this->validate(['name' => 'required|min_length[2]|is_unique[categories.name]'])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $name = trim((string) $this->request->getPost('name'));
        $slug = trim((string) $this->request->getPost('slug'));
        db_connect()->table('categories')->insert([
            'name' => $name, 'slug' => (new NewsModel())->makeSlug('categories', $slug !== '' ? $slug : $name),
            'description' => trim((string) $this->request->getPost('description')), 'created_at' => date('Y-m-d H:i:s'),
        ]);
        return redirect()->to(site_url('admin/categories'))->with('success', 'Category created.');
    }

    public function editCategory(int $id): string
    {
        $cat = db_connect()->table('categories')->where('id', $id)->get()->getRowArray();
        if (! $cat) {
            throw PageNotFoundException::forPageNotFound('Category not found.');
        }
        return $this->render('app', ['page' => 'category_form', 'pageTitle' => 'Edit category', 'isEdit' => true, 'item' => $cat]);
    }

    public function updateCategory(int $id): RedirectResponse
    {
        if (! $this->validate(['name' => "required|min_length[2]|is_unique[categories.name,id,{$id}]"])) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }
        $name = trim((string) $this->request->getPost('name'));
        $slug = trim((string) $this->request->getPost('slug'));
        db_connect()->table('categories')->where('id', $id)->update([
            'name' => $name, 'slug' => (new NewsModel())->makeSlug('categories', $slug !== '' ? $slug : $name, $id),
            'description' => trim((string) $this->request->getPost('description')),
        ]);
        return redirect()->to(site_url('admin/categories'))->with('success', 'Category updated.');
    }

    public function deleteCategory(int $id): RedirectResponse
    {
        $db = db_connect();
        if ($db->table('articles')->where('category_id', $id)->countAllResults() > 0) {
            return redirect()->to(site_url('admin/categories'))->with('error', 'Cannot delete a category that still has articles.');
        }
        $db->table('categories')->where('id', $id)->delete();
        return redirect()->to(site_url('admin/categories'))->with('success', 'Category deleted.');
    }

    public function adminUsers(): string
    {
        return $this->render('app', ['page' => 'admin', 'tab' => 'users', 'pageTitle' => 'Manage Users', 'users' => (new NewsModel())->getUsers(), 'roles' => ['reader', 'reporter', 'editor', 'admin']]);
    }

    public function updateUserRole(int $id): RedirectResponse
    {
        if ($id === (int) $this->currentUser['id']) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Cannot change your own role.');
        }
        if (! $this->validate(['role' => 'required|in_list[reader,reporter,editor,admin]'])) {
            return redirect()->to(site_url('admin/users'))->with('error', 'Invalid role.');
        }
        db_connect()->table('users')->where('id', $id)->update(['role' => strtolower((string) $this->request->getPost('role'))]);
        return redirect()->to(site_url('admin/users'))->with('success', 'User role updated.');
    }

    public function notFound(): ResponseInterface
    {
        return $this->response->setStatusCode(404)->setBody(
            '<div style="font-family:Arial;padding:40px;text-align:center;"><h2>Page Not Found (404)</h2><p>The requested page was not found.</p><a href="' . site_url('/') . '">Back to home</a></div>'
        );
    }

    private function canManage(array $article): bool
    {
        $role = strtolower((string) $this->currentUser['role']);
        return in_array($role, ['admin', 'editor'], true) || ($role === 'reporter' && (int) $article['author_id'] === (int) $this->currentUser['id']);
    }

    private function deleteUnusedImage(NewsModel $m, ?string $path, int $excludeId): void
    {
        if (! $path) {
            return;
        }
        $norm = ltrim(str_replace('\\', '/', trim($path)), '/');
        if (! in_array($norm, self::SEEDED_IMAGES, true) && $m->where('image', $path)->where('id !=', $excludeId)->countAllResults() === 0 && is_file(FCPATH . $norm)) {
            @unlink(FCPATH . $norm);
        }
    }

    private function forbidden(): ResponseInterface
    {
        return $this->response->setStatusCode(403)->setBody(
            '<div style="font-family:Arial;padding:40px;text-align:center;"><h2>Access Denied (403)</h2><p>You can only edit or delete your own articles.</p><a href="' . site_url('admin/articles') . '">Back to Manage News</a></div>'
        );
    }
}
