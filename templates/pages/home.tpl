<!doctype html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Каталог</title>
    <link rel="stylesheet" href="/assets/main.css">
</head>
<body>
<main class="home">
    <h1>Каталог</h1>
    {foreach $categories as $category}
        <section class="category" aria-labelledby="category-{$category->id}">
            <header class="category__header">
                <h2 id="category-{$category->id}">{$category->name}</h2>
                <a class="category__all-link" href="/categories/{$category->id}">Все статьи</a>
            </header>
            <div class="article-grid">
                {foreach $category->articles as $article}
                    {include file='components/article-card.tpl' article=$article}
                {/foreach}
            </div>
        </section>
    {/foreach}
</main>
</body>
</html>
