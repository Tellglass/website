<?= $this->include('partials/icons') ?>
<?php
$tellglassConfig = config('Tellglass');
$currentLocale   = current_locale();

$languageConfig = [
    'en' => ['label' => 'English', 'short' => 'EN'],
    'de' => ['label' => 'Deutsch', 'short' => 'DE'],
    'fr' => ['label' => 'Français', 'short' => 'FR'],
];

$flagSvg = static function (string $code): string {
    switch ($code) {
        case 'de':
            return '<svg class="w-5 h-5 rounded-sm" viewBox="0 0 640 480" aria-hidden="true"><title>Deutsch</title>'
                . '<path fill="#FFCE00" d="M0 320h640v160H0z"/><path fill="#000" d="M0 0h640v160H0z"/><path fill="#DD0000" d="M0 160h640v160H0z"/></svg>';
        case 'fr':
            return '<svg class="w-5 h-5 rounded-sm" viewBox="0 0 640 480" aria-hidden="true"><title>Français</title>'
                . '<path fill="#002654" d="M0 0h213.3v480H0z"/><path fill="#FFF" d="M213.3 0h213.4v480H213.3z"/><path fill="#CE1126" d="M426.7 0H640v480H426.7z"/></svg>';
        default:
            return '<svg class="w-5 h-5 rounded-sm" viewBox="0 0 640 480" aria-hidden="true"><title>English</title>'
                . '<path fill="#012169" d="M0 0h640v480H0z"/>'
                . '<path fill="#FFF" d="m75 0 244 181L562 0h78v62L400 241l240 178v61h-80L320 301 81 480H0v-60l239-178L0 64V0z"/>'
                . '<path fill="#C8102E" d="m424 281 216 159v40L369 281zm-184 20 6 35L54 480H0zM640 0v3L391 191l2-44L590 0zM0 0l239 176h-60L0 42z"/>'
                . '<path fill="#FFF" d="M241 0v480h160V0zM0 160v160h640V160z"/>'
                . '<path fill="#C8102E" d="M0 193v96h640v-96zM273 0v480h96V0z"/></svg>';
    }
};

$navLinks = [
    ['to' => '',             'label' => t('nav_home'),         'icon' => 'home'],
    ['to' => 'stats',        'label' => t('nav_statistics'),   'icon' => 'pie-chart'],
    ['to' => 'dataset',      'label' => t('nav_dataset'),      'icon' => 'database'],
    ['to' => 'learn',        'label' => t('nav_learn'),        'icon' => 'book-open'],
    ['to' => 'submit/email', 'label' => t('nav_submit_email'), 'icon' => 'upload'],
    ['to' => 'submit/sms',   'label' => t('nav_submit_sms'),   'icon' => 'upload'],
    ['to' => 'about',        'label' => t('nav_about'),        'icon' => 'book-open'],
];

// Current path without locale prefix (used to highlight the active mobile link)
$segments = service('uri')->getSegments();
if ($segments !== [] && in_array($segments[0], $tellglassConfig->supportedLocales, true)) {
    array_shift($segments);
}
$currentPath = implode('/', $segments);

$isActive = static function (string $to) use ($currentPath): bool {
    if ($to === '') {
        return $currentPath === '';
    }

    return $currentPath === $to || str_starts_with($currentPath, $to . '/');
};

$currentLang = $languageConfig[$currentLocale] ?? $languageConfig['en'];
?>
<header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-sm">
    <div class="container-custom">
        <div class="flex items-center justify-between h-16">
            <!-- Logo -->
            <a href="<?= locale_url('') ?>" class="flex items-center gap-3 hover:opacity-80 transition-opacity">
                <img
                    src="<?= cdn_url('img/tellglass-logo.webp') ?>"
                    alt="Tellglass Logo"
                    class="w-10 h-10 object-contain"
                >
                <div class="text-2xl font-bold text-slate-900">
                    <span class="lg:hidden">Tellglass</span>
                    <span class="hidden lg:inline">Tellglass</span>
                </div>
            </a>

            <!-- Desktop Navigation -->
            <nav class="hidden lg:flex items-center gap-8">
                <?php foreach ($navLinks as $link): ?>
                    <a
                        href="<?= locale_url($link['to']) ?>"
                        class="text-slate-700 hover:text-slate-900 font-medium transition-colors"
                    ><?= esc($link['label']) ?></a>
                <?php endforeach; ?>
            </nav>

            <!-- Language Selector and Mobile menu button -->
            <div class="flex items-center gap-2">
                <!-- Language Selector -->
                <div class="relative" data-lang-selector>
                    <button
                        type="button"
                        data-lang-toggle
                        class="flex items-center gap-2 px-3 py-2 rounded-lg hover:bg-slate-100 transition-colors border border-slate-200"
                        aria-label="Select language"
                        aria-expanded="false"
                        aria-haspopup="true"
                    >
                        <?= $flagSvg($currentLocale) ?>
                        <span class="text-sm font-medium text-slate-700 hidden sm:inline"><?= esc($currentLang['short']) ?></span>
                        <svg
                            data-lang-chevron
                            class="w-4 h-4 text-slate-500 transition-transform"
                            fill="none"
                            stroke="currentColor"
                            viewBox="0 0 24 24"
                            aria-hidden="true"
                        >
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <!-- Dropdown menu -->
                    <div
                        data-lang-menu
                        class="hidden absolute right-0 mt-2 w-40 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50"
                    >
                        <?php foreach ($tellglassConfig->supportedLocales as $locale): ?>
                            <?php
                            if (! isset($languageConfig[$locale])) {
                                continue;
                            }
                            $config   = $languageConfig[$locale];
                            $isActiveLocale = $locale === $currentLocale;
                            ?>
                            <a
                                href="<?= switch_locale_url($locale) ?>"
                                class="flex items-center gap-3 px-4 py-2 text-sm transition-colors <?= $isActiveLocale ? 'bg-amber-50 text-amber-900' : 'text-slate-700 hover:bg-slate-50' ?>"
                            >
                                <?= $flagSvg($locale) ?>
                                <span class="font-medium"><?= esc($config['label']) ?></span>
                                <?php if ($isActiveLocale): ?>
                                    <svg class="w-4 h-4 ml-auto text-amber-600" fill="currentColor" viewBox="0 0 20 20" aria-hidden="true">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                <?php endif; ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Mobile menu button -->
                <button
                    type="button"
                    data-mobile-menu-open
                    class="lg:hidden p-2 hover:bg-slate-100 rounded-lg transition-colors"
                    aria-label="Open menu"
                >
                    <?= tg_icon('menu', 'w-6 h-6 text-slate-700') ?>
                </button>
            </div>
        </div>
    </div>
</header>

<!-- Mobile sidebar -->
<aside
    id="mobile-sidebar"
    data-mobile-sidebar
    class="fixed top-0 left-0 h-full w-80 bg-white shadow-2xl z-50 transform transition-transform duration-300 ease-in-out flex flex-col -translate-x-full"
>
    <div class="flex items-center justify-between p-6 border-b border-slate-200">
        <div class="flex items-center gap-3">
            <img
                src="<?= cdn_url('img/tellglass-logo.webp') ?>"
                alt="Tellglass Logo"
                class="w-10 h-10 object-contain"
            >
            <h2 class="text-xl font-bold text-slate-900">Tellglass</h2>
        </div>
        <button
            type="button"
            data-mobile-menu-close
            class="p-2 hover:bg-slate-100 rounded-lg transition-colors"
            aria-label="Close menu"
        >
            <?= tg_icon('x', 'w-6 h-6 text-slate-700') ?>
        </button>
    </div>

    <nav class="flex-1 p-4 overflow-y-auto">
        <?php foreach ($navLinks as $link): ?>
            <a
                href="<?= locale_url($link['to']) ?>"
                data-mobile-menu-close
                class="<?= $isActive($link['to'])
                    ? 'flex items-center gap-3 p-3 rounded-lg bg-amber-100 text-amber-900 transition-colors mb-2'
                    : 'flex items-center gap-3 p-3 rounded-lg hover:bg-slate-100 transition-colors mb-2 text-slate-700 hover:text-slate-900' ?>"
            >
                <?= tg_icon($link['icon'], 'w-5 h-5') ?>
                <span class="font-medium"><?= esc($link['label']) ?></span>
            </a>
        <?php endforeach; ?>
    </nav>

    <!-- Mobile footer -->
    <div class="p-6 border-t border-slate-200 bg-slate-50">
        <p class="text-sm text-slate-600 text-center">
            Making digital deception obsolete
        </p>
    </div>
</aside>

<!-- Overlay -->
<button
    type="button"
    id="mobile-overlay"
    data-mobile-menu-close
    class="hidden fixed inset-0 bg-black/50 z-40 lg:hidden cursor-default"
    aria-label="Close menu overlay"
></button>

<script>
(function () {
    var sidebar = document.querySelector('[data-mobile-sidebar]');
    var overlay = document.getElementById('mobile-overlay');
    if (!sidebar || !overlay) return;

    function setMenu(open) {
        sidebar.classList.toggle('-translate-x-full', !open);
        sidebar.classList.toggle('translate-x-0', open);
        overlay.classList.toggle('hidden', !open);
    }

    document.querySelectorAll('[data-mobile-menu-open]').forEach(function (el) {
        el.addEventListener('click', function () { setMenu(true); });
    });
    document.querySelectorAll('[data-mobile-menu-close]').forEach(function (el) {
        el.addEventListener('click', function () { setMenu(false); });
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') setMenu(false);
    });

    // Language selector dropdown (sole owner — do not also bind in cdn/js/app.js)
    var langRoot = document.querySelector('[data-lang-selector]');
    if (langRoot && !langRoot.dataset.langBound) {
        langRoot.dataset.langBound = '1';
        var toggle = langRoot.querySelector('[data-lang-toggle]');
        var menu = langRoot.querySelector('[data-lang-menu]');
        var chevron = langRoot.querySelector('[data-lang-chevron]');
        var setLang = function (open) {
            menu.classList.toggle('hidden', !open);
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            if (chevron) chevron.classList.toggle('rotate-180', open);
        };
        toggle.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            setLang(menu.classList.contains('hidden'));
        });
        document.addEventListener('click', function (e) {
            if (!langRoot.contains(e.target)) setLang(false);
        });
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') setLang(false);
        });
    }
})();
</script>
