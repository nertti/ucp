<form action="/search/" method="get" role="search" aria-label="Поиск по сайту" data-site-search
      class="header__search" data-fls-dynamic=".header__search-mobile,1200, 1">
    <div class="header__search-input">
        <button type="submit" class="header__search-btn header__search-btn--search" aria-label="Найти">
            <span class="header__search-btn-icon"><?= ucpSiteIcon('lucide:search', '100%', '100%') ?></span>
        </button>
        <input type="text" name="q" placeholder="Поиск" aria-label="Поисковый запрос" maxlength="200" autocomplete="off" required>
        <button type="button" class="header__search-btn header__search-btn--clear" aria-label="Очистить запрос">
            <span class="header__search-btn-icon"><?= ucpSiteIcon('lucide:x', '100%', '100%') ?></span>
        </button>
    </div>
    <div class="header__search-content" data-search-preview>
        <ul class="header__search-list" aria-live="polite"></ul>
    </div>
</form>
