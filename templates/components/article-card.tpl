<article class="article-card">
    <a class="article-card__link" href="/articles/{$article->id}">
        <img
            class="article-card__image"
            src="{$article->imageUrl|default:'/placeholder.jpeg'}"
            alt="{$article->title}"
        >
        <h3>{$article->title}</h3>
        <p>{$article->description|default:''}</p>
        <p class="article-card__meta">Просмотры: {$article->views}</p>
        <p class="article-card__meta">Дата публикации: {$article->publishedAt}</p>
    </a>
</article>
