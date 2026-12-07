const mix = require('laravel-mix');

mix.setPublicPath('public');
mix.js('resources/js/conference.js', 'public/js');
mix.styles([
    'node_modules/bootstrap/dist/css/bootstrap.min.css',
    'resources/css/conference.css'
], 'public/css/conference.css');
