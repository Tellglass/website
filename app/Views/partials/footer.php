<?= $this->include('partials/icons') ?>
<?php
$sections = [
    [
        'title' => t('footer_section_get_started'),
        'links' => [
            ['label' => t('footer_link_submit_email'), 'href' => locale_url('submit/email')],
            ['label' => t('footer_link_submit_sms'), 'href' => locale_url('submit/sms')],
            ['label' => t('footer_link_how_it_works'), 'href' => locale_url('') . '#how-it-works'],
            ['label' => t('footer_link_learn_threats'), 'href' => locale_url('learn')],
        ],
    ],
    [
        'title' => t('footer_section_research'),
        'links' => [
            ['label' => t('footer_link_dataset'), 'href' => locale_url('dataset')],
            ['label' => t('footer_link_api_docs'), 'href' => locale_url('research/api-docs')],
            ['label' => t('footer_link_statistics'), 'href' => locale_url('stats')],
        ],
    ],
    [
        'title' => t('footer_section_about'),
        'links' => [
            ['label' => t('footer_link_mission'), 'href' => locale_url('about')],
            //['label' => t('footer_link_partners'), 'href' => locale_url('partners')],
        ],
    ],
    [
        'title' => t('footer_section_legal'),
        'links' => [
            ['label' => t('footer_link_privacy'), 'href' => locale_url('privacy')],
            ['label' => t('footer_link_terms'), 'href' => locale_url('terms')],
            ['label' => t('footer_link_license'), 'href' => locale_url('license')],
            ['label' => t('footer_link_contact'), 'href' => locale_url('contact')],
        ],
    ],
];

$contactEmails = [
    ['label' => t('footer_contact_research'), 'email' => 'research@tellglass.org'],
    // ['label' => t('footer_contact_partners'), 'email' => 'partners@tellglass.org'],
    ['label' => t('footer_contact_press'), 'email' => 'press@tellglass.org'],
    ['label' => t('footer_contact_general'), 'email' => 'info@tellglass.org'],
];
?>
<footer class="bg-slate-900 text-slate-300 border-t border-slate-800">
    <div class="container-custom py-16">
        <!-- Main footer content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-12 mb-12">
            <!-- Brand section -->
            <div class="lg:col-span-2">
                <div class="flex items-center gap-3 mb-4">
                    <img
                        src="<?= cdn_url('img/tellglass-logo.webp') ?>"
                        alt="Tellglass Logo"
                        class="w-12 h-12 object-contain bg-white rounded-lg p-1"
                    >
                    <div class="text-2xl font-bold text-white">Tellglass</div>
                </div>
                <p class="text-slate-400 mb-6 leading-relaxed">
                    <?= esc(t('footer_tagline')) ?>
                </p>
                <!--
                <div class="flex items-center gap-4">
                    <a
                        href="#"
                        class="text-slate-400 hover:text-white transition-colors"
                        aria-label="GitHub"
                    >
                        <?= tg_icon('github', 'w-6 h-6') ?>
                    </a>
                    <a
                        href="#"
                        class="text-slate-400 hover:text-white transition-colors"
                        aria-label="Twitter"
                    >
                        <?= tg_icon('twitter', 'w-6 h-6') ?>
                    </a>
                    <a
                        href="#"
                        class="text-slate-400 hover:text-white transition-colors"
                        aria-label="LinkedIn"
                    >
                        <?= tg_icon('linkedin', 'w-6 h-6') ?>
                    </a>
                </div>
                -->
            </div>

            <!-- Link sections -->
            <?php foreach ($sections as $section): ?>
                <div>
                    <h3 class="font-bold text-white mb-4"><?= esc($section['title']) ?></h3>
                    <ul class="space-y-2">
                        <?php foreach ($section['links'] as $link): ?>
                            <li>
                                <a
                                    href="<?= esc($link['href'], 'attr') ?>"
                                    class="text-slate-400 hover:text-white transition-colors inline-flex items-center gap-1 group"
                                >
                                    <?= esc($link['label']) ?>
                                    <?php if (str_starts_with($link['href'], 'http') && ! str_starts_with($link['href'], base_url())): ?>
                                        <?= tg_icon('external-link', 'w-3 h-3 opacity-0 group-hover:opacity-100 transition-opacity') ?>
                                    <?php endif; ?>
                                </a>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Contact section -->
        <!--
        <div class="border-t border-slate-800 pt-12 mb-12">
            <h3 class="font-bold text-white mb-6 text-center"><?= esc(t('footer_contact_title')) ?></h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 max-w-5xl mx-auto">
                <?php foreach ($contactEmails as $contact): ?>
                    <a
                        href="mailto:<?= esc($contact['email'], 'attr') ?>"
                        class="bg-slate-800 hover:bg-slate-700 rounded-lg p-4 transition-all duration-200 group"
                    >
                        <div class="flex items-start gap-3">
                            <?= tg_icon('mail', 'w-5 h-5 text-amber-500 shrink-0 mt-0.5') ?>
                            <div>
                                <div class="text-sm font-semibold text-white mb-1">
                                    <?= esc($contact['label']) ?>
                                </div>
                                <div class="text-xs text-slate-400 group-hover:text-amber-400 transition-colors">
                                    <?= esc($contact['email']) ?>
                                </div>
                            </div>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
        -->

        <!-- Bottom bar -->
        <div class="border-t border-slate-800 pt-8">
            <div class="flex flex-col md:flex-row justify-between items-center gap-4 text-sm text-slate-500">
                <div class="text-center md:text-left">
                    &copy; <?= date('Y') ?> <?= esc(t('footer_copyright')) ?>
                    <a href="<?= locale_url('license') ?>" class="text-emerald-400 hover:text-emerald-300 transition-colors">
                        <?= esc(t('footer_link_license')) ?>
                    </a>
                </div>
                <div class="flex items-center gap-6">
                    <a href="<?= locale_url('privacy') ?>" class="hover:text-slate-300 transition-colors">
                        <?= esc(t('footer_link_privacy')) ?>
                    </a>
                    <a href="<?= locale_url('terms') ?>" class="hover:text-slate-300 transition-colors">
                        <?= esc(t('footer_link_terms')) ?>
                    </a>
                    <a href="<?= locale_url('security') ?>" class="hover:text-slate-300 transition-colors">
                        <?= esc(t('footer_link_security')) ?>
                    </a>
                </div>
            </div>
        </div>

        <!-- Hosting banner -->
        <!--
        <div class="mt-8 pt-6 border-t border-slate-800">
            <div class="text-center">
                <a
                    href="https://upsun.com"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-slate-300 transition-colors group"
                >
                    <span><?= esc(t('footer_hosted_with')) ?></span>
                    <span class="text-purple-400 group-hover:scale-110 transition-transform inline-block">💜</span>
                    <span><?= esc(t('footer_hosted_by')) ?> <span class="font-semibold text-slate-300">Upsun</span></span>
                </a>
            </div>
        </div>
        -->
    </div>
</footer>
