<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('sitemap.xml', 'Sitemap::index');

$registerSiteRoutes = static function (RouteCollection $routes): void {
    $routes->get('/', 'Home::index');

    $routes->get('about', 'Pages::about');
    $routes->get('contact', 'Pages::contact');
    $routes->post('contact', 'Pages::contactPost');
    // $routes->get('partners', 'Pages::partners');
    $routes->get('dataset', 'Pages::dataset');
    $routes->get('license', 'Pages::license');
    $routes->get('privacy', 'Pages::privacy');
    $routes->get('terms', 'Pages::terms');
    $routes->get('security', 'Pages::security');

    $routes->get('stats', 'Stats::index');

    $routes->get('research', 'Research::index');
    $routes->get('research/api-docs', 'Research::apiDocs');

    $routes->get('submit/email', 'Submit::email');
    $routes->post('submit/email', 'Submit::emailPost');
    $routes->get('submit/sms', 'Submit::sms');
    $routes->post('submit/sms', 'Submit::smsPost');

    $routes->get('learn', 'Learn::index');
    $routes->get('learn/individuals', 'Learn::individuals');
    $routes->get('learn/professionals', 'Learn::professionals');
    $routes->get('learn/individuals/(:segment)', 'Learn::individualsChapter/$1');
    $routes->get('learn/professionals/(:segment)', 'Learn::professionalsChapter/$1');
};

$registerSiteRoutes($routes);

foreach (['de', 'fr'] as $locale) {
    $routes->group($locale, static function (RouteCollection $routes) use ($registerSiteRoutes): void {
        $registerSiteRoutes($routes);
    });
}
