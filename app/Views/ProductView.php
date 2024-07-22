<?php

namespace App\Views;

class ProductView
{
    /** @var array<mixed> $data */
    private array $data;
    private string $view;

    /**
     * @param array<mixed> $data
     */
    public function __construct(string $view, array $data = [])
    {
        $this->view = $view;
        $this->data = $data;

        $this->renderView($this->view, $this->data);
    }

    /**
     * @param array<mixed> $data
     */
    private function renderView(string $view, array $data): void
    {
        switch ($view) {
            case 'home':
                require_once $_ENV['APP_VIEWS_PATH'] . '/layouts/home.php' ;
                break;
            case 'cart':
                require_once $_ENV['APP_VIEWS_PATH'] . '/layouts/cart.php' ;
                break;
            case 'checkout':
                require_once $_ENV['APP_VIEWS_PATH'] . '/layouts/checkout.php' ;
                break;
            default:
                require_once $_ENV['APP_VIEWS_PATH'] . '/layouts/home.php' ;
                break;
        }
    }
}
