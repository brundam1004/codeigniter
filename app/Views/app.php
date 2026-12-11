<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= esc($pageTitle ?? 'TechNews') ?> | TECHNEWS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= esc(base_url('assets/css/style.css')) ?>" rel="stylesheet">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand fw-bold" href="<?= esc(site_url('/')) ?>">TECHNEWS</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="nav">
            <div class="navbar-nav ms-auto align-items-lg-center">
                <a class="nav-link" href="<?= esc(site_url('/')) ?>">Home</a>
                <a class="nav-link" href="<?= esc(site_url('latest')) ?>">Latest</a>
                <a class="nav-link" href="<?= esc(site_url('search')) ?>">Search</a>
                <?php if (! empty($currentUser)): ?>
                    <a class="nav-link" href="<?= esc(site_url('profile')) ?>">Profile</a>
                    <?php if (in_array(strtolower((string) ($currentUser['role'] ?? '')), ['admin', 'editor', 'reporter'], true)): ?>
                        <a class="nav-link" href="<?= esc(site_url('admin')) ?>">Admin</a>
                    <?php endif; ?>
                    <form class="d-inline" action="<?= esc(site_url('logout')) ?>" method="post">
                        <?= csrf_field() ?>
                        <button type="submit" class="nav-link btn btn-link text-decoration-none">Logout</button>
                    </form>
                <?php else: ?>
                    <a class="nav-link" href="<?= esc(site_url('login')) ?>">Login</a>
                    <a class="nav-link" href="<?= esc(site_url('register')) ?>">Register</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    <?php if (session()->getFlashdata('success')): ?><div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div><?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?><div class="alert alert-danger"><?= esc((string) session()->getFlashdata('error')) ?></div><?php endif; ?>
    <?php if (is_array($errs = session()->getFlashdata('errors')) && $errs !== []): ?>
        <div class="alert alert-danger"><strong>Please fix the following errors:</strong><ul class="mb-0 mt-1"><?php foreach ($errs as $e): ?><li><?= esc((string) $e) ?></li><?php endforeach; ?></ul></div>
    <?php endif; ?>

    <?php if ($page === 'home'): ?>
        <?php if ($isHome): ?>
            <section class="hero mb-4"><h1 class="display-5 fw-bold">Technology, science and ideas.</h1><p class="lead mb-0">Read the latest stories from TECHNEWS.</p></section>
        <?php else: ?>
            <h1 class="mb-3"><?= esc($heading) ?></h1>
        <?php endif; ?>

        <?php if ($isSearch): ?>
            <form class="d-flex flex-wrap gap-2 mb-4" action="<?= esc(site_url('search')) ?>" method="get">
                <input class="form-control flex-grow-1" style="min-width:220px;" name="q" value="<?= esc($query) ?>" placeholder="Search news">
                <select name="category" class="form-select" style="max-width:220px;">
                    <option value="">All Categories</option>
                    <?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (int) $selectedCat === (int) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach; ?>
                </select>
                <button class="btn btn-primary" type="submit">Search</button>
            </form>
        <?php endif; ?>

        <div class="d-flex flex-wrap gap-2 mb-4">
            <a class="btn btn-sm <?= $selectedCat === 0 && ! $isSearch ? 'btn-dark' : 'btn-outline-secondary' ?>" href="<?= esc(site_url('latest')) ?>">All Latest</a>
            <?php foreach ($categories as $c): ?><a class="btn btn-sm <?= $selectedCat === (int) $c['id'] ? 'btn-dark' : 'btn-outline-secondary' ?>" href="<?= esc(site_url('category/' . $c['slug'])) ?>"><?= esc($c['name']) ?></a><?php endforeach; ?>
        </div>

        <?php if ($isHome): ?><div class="d-flex justify-content-between align-items-center mb-3"><h2 class="mb-0">Latest News</h2><a class="btn btn-outline-primary" href="<?= esc(site_url('search')) ?>">Search articles</a></div><?php endif; ?>

        <?php if ($articles === []): ?>
            <div class="alert alert-info"><?= $isSearch ? 'No matching articles found.' : 'No published articles yet.' ?></div>
        <?php else: ?>
            <div class="row g-4">
                <?php foreach ($articles as $a):
                    $img = ! empty($a['image']) && is_file(FCPATH . $a['image']) ? base_url($a['image']) : base_url('assets/images/placeholder-news.svg');
                    $ex  = trim((string) ($a['summary'] ?? '')) ?: mb_strimwidth(strip_tags((string) $a['content']), 0, 120, '...');
                ?>
                    <div class="col-md-6 col-lg-4">
                        <div class="card news-card shadow-sm h-100">
                            <img src="<?= esc($img) ?>" class="card-img-top" alt="<?= esc($a['title']) ?>">
                            <div class="card-body d-flex flex-column">
                                <span class="badge text-bg-primary align-self-start"><?= esc($a['category_name']) ?></span>
                                <h5 class="card-title news-card-title mt-2"><a class="text-decoration-none text-dark" href="<?= esc(site_url('article/' . $a['slug'])) ?>"><?= esc($a['title']) ?></a></h5>
                                <p class="text-muted small">By <?= esc($a['author_name']) ?> &middot; <?= esc(date('M j, Y', strtotime((string) ($a['published_at'] ?? $a['created_at'])))) ?></p>
                                <p class="card-text"><?= esc($ex) ?></p>
                                <a href="<?= esc(site_url('article/' . $a['slug'])) ?>" class="btn btn-primary mt-auto">Read article</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
            <?php if ($pager !== null): ?><div class="mt-4"><?= $pager->links() ?></div><?php endif; ?>
        <?php endif; ?>

    <?php elseif ($page === 'article'):
        $img = ! empty($article['image']) && is_file(FCPATH . $article['image']) ? base_url($article['image']) : base_url('assets/images/placeholder-news.svg');
    ?>
        <article class="mx-auto article">
            <span class="badge text-bg-primary"><?= esc($article['category_name']) ?></span>
            <h1 class="mt-3"><?= esc($article['title']) ?></h1>
            <p class="text-muted">By <?= esc($article['author_name']) ?> &middot; <?= esc(date('F j, Y', strtotime((string) ($article['published_at'] ?? $article['created_at'])))) ?></p>
            <img class="img-fluid rounded mb-4" src="<?= esc($img) ?>" alt="<?= esc($article['title']) ?>">
            <div class="article-content"><?= nl2br(esc((string) $article['content'])) ?></div>
            <a class="btn btn-outline-primary mt-4" href="<?= esc(site_url('/')) ?>">Back to home</a>
        </article>

    <?php elseif ($page === 'login'): ?>
        <h1 class="mb-3">Login</h1>
        <form method="post" action="<?= esc(site_url('login')) ?>" class="form-card">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= esc(old('email')) ?>" required></div>
            <div class="mb-3"><label class="form-label">Password</label><input class="form-control" type="password" name="password" required></div>
            <button class="btn btn-primary" type="submit">Login</button> <a class="btn btn-link" href="<?= esc(site_url('register')) ?>">Create account</a>
        </form>

    <?php elseif ($page === 'register'): ?>
        <h1 class="mb-3">Create account</h1>
        <form method="post" action="<?= esc(site_url('register')) ?>" class="form-card">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">First name</label><input class="form-control" name="first_name" value="<?= esc(old('first_name')) ?>" required></div>
            <div class="mb-3"><label class="form-label">Last name</label><input class="form-control" name="last_name" value="<?= esc(old('last_name')) ?>" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="<?= esc(old('email')) ?>" required></div>
            <div class="mb-3"><label class="form-label">Password (minimum 8 characters)</label><input class="form-control" type="password" name="password" minlength="8" required></div>
            <div class="mb-3"><label class="form-label">Confirm password</label><input class="form-control" type="password" name="password_confirm" minlength="8" required></div>
            <button class="btn btn-primary" type="submit">Register</button>
        </form>

    <?php elseif ($page === 'profile'): ?>
        <h1 class="mb-3">My Profile</h1>
        <div class="card p-4 mb-4"><p><strong>Name:</strong> <?= esc($user['first_name'] . ' ' . $user['last_name']) ?></p><p><strong>Email:</strong> <?= esc($user['email']) ?></p><p class="mb-0"><strong>Role:</strong> <?= esc(ucfirst($user['role'])) ?></p></div>
        <div class="row g-4">
            <div class="col-md-6"><form class="form-card" action="<?= esc(site_url('profile/update')) ?>" method="post"><?= csrf_field() ?><h4 class="mb-3">Update Profile</h4><div class="mb-3"><label class="form-label">First name</label><input class="form-control" name="first_name" value="<?= esc($user['first_name']) ?>" required></div><div class="mb-3"><label class="form-label">Last name</label><input class="form-control" name="last_name" value="<?= esc($user['last_name']) ?>" required></div><div class="mb-3"><label class="form-label">Bio</label><textarea class="form-control" name="bio" rows="2"><?= esc($user['bio'] ?? '') ?></textarea></div><button class="btn btn-primary" type="submit">Save</button></form></div>
            <div class="col-md-6"><form class="form-card" action="<?= esc(site_url('profile/password')) ?>" method="post"><?= csrf_field() ?><h4 class="mb-3">Change Password</h4><div class="mb-3"><label class="form-label">Current password</label><input class="form-control" type="password" name="current_password" required></div><div class="mb-3"><label class="form-label">New password</label><input class="form-control" type="password" name="new_password" minlength="8" required></div><div class="mb-3"><label class="form-label">Confirm password</label><input class="form-control" type="password" name="confirm_password" minlength="8" required></div><button class="btn btn-outline-primary" type="submit">Update password</button></form></div>
        </div>

    <?php elseif ($page === 'admin'): ?>
        <div class="d-flex flex-wrap gap-2 align-items-center mb-4 pb-3 border-bottom">
            <strong class="me-2">Admin (<?= esc(ucfirst((string) $currentUser['role'])) ?>):</strong>
            <a class="btn btn-sm <?= $tab === 'dashboard' ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= esc(site_url('admin')) ?>">Dashboard</a>
            <a class="btn btn-sm <?= $tab === 'articles' ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= esc(site_url('admin/articles')) ?>">Manage News</a>
            <a class="btn btn-sm btn-outline-primary" href="<?= esc(site_url('admin/articles/create')) ?>">+ Add article</a>
            <?php if (in_array(strtolower((string) $currentUser['role']), ['admin', 'editor'], true)): ?><a class="btn btn-sm <?= $tab === 'categories' ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= esc(site_url('admin/categories')) ?>">Categories</a><?php endif; ?>
            <?php if (strtolower((string) $currentUser['role']) === 'admin'): ?><a class="btn btn-sm <?= $tab === 'users' ? 'btn-dark' : 'btn-outline-dark' ?>" href="<?= esc(site_url('admin/users')) ?>">Users</a><?php endif; ?>
        </div>

        <?php if ($tab === 'dashboard'): ?>
            <div class="row g-3 mb-4">
                <div class="col-md-3 col-6"><div class="card p-3"><div class="text-muted small">Total Articles</div><div class="fs-3 fw-bold"><?= (int) $totalArticles ?></div></div></div>
                <div class="col-md-3 col-6"><div class="card p-3"><div class="text-muted small">Published</div><div class="fs-3 fw-bold"><?= (int) $publishedCount ?></div></div></div>
                <div class="col-md-3 col-6"><div class="card p-3"><div class="text-muted small">Total Categories</div><div class="fs-3 fw-bold"><?= (int) $totalCategories ?></div></div></div>
                <div class="col-md-3 col-6"><div class="card p-3"><div class="text-muted small">Total Users</div><div class="fs-3 fw-bold"><?= (int) $totalUsers ?></div></div></div>
            </div>
        <?php endif; ?>

        <?php if ($tab === 'dashboard' || $tab === 'articles'): ?>
            <div class="table-responsive"><table class="table table-striped bg-white"><thead><tr><th>Title</th><th>Category</th><th>Status</th><th>Actions</th></tr></thead><tbody>
                <?php foreach ($articles as $a): ?><tr><td><?= esc($a['title']) ?></td><td><?= esc($a['category_name']) ?></td><td><?= esc($a['status']) ?></td><td><a class="btn btn-sm btn-outline-primary" href="<?= esc(site_url('admin/articles/edit/' . (int) $a['id'])) ?>">Edit</a> <form class="d-inline" action="<?= esc(site_url('admin/articles/delete/' . (int) $a['id'])) ?>" method="post" onsubmit="return confirm('Delete this article?')"><?= csrf_field() ?><button type="submit" class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endforeach; ?>
            </tbody></table></div>
            <?php if ($pager !== null): ?><div class="mt-3"><?= $pager->links() ?></div><?php endif; ?>
        <?php elseif ($tab === 'categories'): ?>
            <div class="mb-3"><a class="btn btn-primary" href="<?= esc(site_url('admin/categories/create')) ?>">Add category</a></div>
            <div class="table-responsive"><table class="table table-striped bg-white"><thead><tr><th>Name</th><th>Slug</th><th>Articles</th><th>Actions</th></tr></thead><tbody>
                <?php foreach ($categories as $c): ?><tr><td><?= esc($c['name']) ?></td><td><?= esc($c['slug']) ?></td><td><?= (int) $c['article_count'] ?></td><td><a class="btn btn-sm btn-outline-primary" href="<?= esc(site_url('admin/categories/edit/' . (int) $c['id'])) ?>">Edit</a> <form class="d-inline" action="<?= esc(site_url('admin/categories/delete/' . (int) $c['id'])) ?>" method="post" onsubmit="return confirm('Delete this category?')"><?= csrf_field() ?><button type="submit" class="btn btn-sm btn-outline-danger">Delete</button></form></td></tr><?php endforeach; ?>
            </tbody></table></div>
        <?php elseif ($tab === 'users'): ?>
            <div class="table-responsive"><table class="table table-striped bg-white"><thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Change Role</th></tr></thead><tbody>
                <?php foreach ($users as $u): ?><tr><td><?= esc($u['first_name'] . ' ' . $u['last_name']) ?></td><td><?= esc($u['email']) ?></td><td><?= esc(ucfirst($u['role'])) ?></td><td><?php if ((int) $u['id'] === (int) $currentUser['id']): ?><span class="text-muted small">Current Admin</span><?php else: ?><form class="d-flex gap-2" action="<?= esc(site_url('admin/users/role/' . (int) $u['id'])) ?>" method="post"><?= csrf_field() ?><select name="role" class="form-select form-select-sm" style="width:120px;"><?php foreach ($roles as $r): ?><option value="<?= esc($r) ?>" <?= strtolower($u['role']) === $r ? 'selected' : '' ?>><?= esc(ucfirst($r)) ?></option><?php endforeach; ?></select><button class="btn btn-sm btn-outline-primary" type="submit">Save</button></form><?php endif; ?></td></tr><?php endforeach; ?>
            </tbody></table></div>
        <?php endif; ?>

    <?php elseif ($page === 'article_form'): ?>
        <h1 class="mb-3"><?= esc($pageTitle) ?></h1>
        <form method="post" action="<?= esc($isEdit ? site_url('admin/articles/update/' . (int) $item['id']) : site_url('admin/articles/store')) ?>" enctype="multipart/form-data" class="form-card">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title" value="<?= esc(old('title', $item['title'] ?? '')) ?>" required></div>
            <div class="mb-3"><label class="form-label">Slug (optional)</label><input class="form-control" name="slug" value="<?= esc(old('slug', $item['slug'] ?? '')) ?>"></div>
            <div class="mb-3"><label class="form-label">Category</label><select class="form-select" name="category_id" required><option value="">Select category</option><?php $sc = old('category_id', $item['category_id'] ?? ''); foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>" <?= (string) $sc === (string) $c['id'] ? 'selected' : '' ?>><?= esc($c['name']) ?></option><?php endforeach; ?></select></div>
            <div class="mb-3"><label class="form-label">Summary</label><textarea class="form-control" name="summary" rows="2"><?= esc(old('summary', $item['summary'] ?? '')) ?></textarea></div>
            <div class="mb-3"><label class="form-label">Content</label><textarea class="form-control" name="content" rows="8" required><?= esc(old('content', $item['content'] ?? '')) ?></textarea></div>
            <div class="mb-3"><label class="form-label">Featured Image</label><input class="form-control" type="file" name="image" accept="image/jpeg,image/png,image/webp"></div>
            <div class="mb-3"><label class="form-label">Status</label><?php $ss = old('status', $item['status'] ?? 'published'); ?><select class="form-select" name="status"><option value="published" <?= $ss === 'published' ? 'selected' : '' ?>>Published</option><option value="draft" <?= $ss === 'draft' ? 'selected' : '' ?>>Draft</option></select></div>
            <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Update article' : 'Save article' ?></button> <a class="btn btn-secondary" href="<?= esc(site_url('admin/articles')) ?>">Cancel</a>
        </form>

    <?php elseif ($page === 'category_form'): ?>
        <h1 class="mb-3"><?= esc($pageTitle) ?></h1>
        <form method="post" action="<?= esc($isEdit ? site_url('admin/categories/update/' . (int) $item['id']) : site_url('admin/categories/store')) ?>" class="form-card">
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" value="<?= esc(old('name', $item['name'] ?? '')) ?>" required></div>
            <div class="mb-3"><label class="form-label">Slug (optional)</label><input class="form-control" name="slug" value="<?= esc(old('slug', $item['slug'] ?? '')) ?>"></div>
            <div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="3"><?= esc(old('description', $item['description'] ?? '')) ?></textarea></div>
            <button class="btn btn-primary" type="submit"><?= $isEdit ? 'Update category' : 'Save category' ?></button> <a class="btn btn-secondary" href="<?= esc(site_url('admin/categories')) ?>">Cancel</a>
        </form>
    <?php endif; ?>
</main>

<footer class="bg-dark text-light text-center py-3 mt-5">TECHNEWS &mdash; Student News Portal</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
