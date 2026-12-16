<?php
class Router {
    private $route;
    public function __construct(array $route) { $this->route = $route; }

    // Cocokkan URL dengan routes.php. Hasil: [Controller, method, parameter] atau null.
    public function cari($uri) {
        $uri = trim($uri, '/');
        if ($uri === '') return [...$this->route['default_controller'], []];
        foreach ($this->route as $pola => $tujuan) {
            if ($pola === 'default_controller') continue;
            $regex = str_replace('(:any)', '([^/]+)', $pola);
            if (preg_match('#\A' . $regex . '\z#', $uri, $m)) return [...$tujuan, array_slice($m, 1)];
        }
        return null;
    }
}
