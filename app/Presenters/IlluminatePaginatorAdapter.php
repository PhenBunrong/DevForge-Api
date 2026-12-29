<?php

/**
 * This is a custom implementation of League\Fractal\Pagination\IlluminatePaginatorAdapter.
 *
 * As of March 2019 Fractal doesn't have a paginator for Laravel simplePaginate()
 */

namespace App\Presenters;

use Illuminate\Contracts\Pagination\Paginator;
use League\Fractal\Pagination\PaginatorInterface;

/**
 * A paginator adapter for illuminate/pagination.
 *
 * @author Chantouch Sek <chantouchsek.cs83@gmail.com>
 */
class IlluminatePaginatorAdapter implements PaginatorInterface
{
    /**
     * The paginator instance.
     */
    protected Paginator $paginator;

    /**
     * Create a new illuminate pagination adapter.
     *
     * @return void
     */
    public function __construct(Paginator $paginator)
    {
        $this->paginator = $paginator;
    }

    /**
     * Get the current page.
     */
    public function getCurrentPage(): int
    {
        return $this->paginator->currentPage();
    }

    /**
     * Get the last page.
     */
    public function getLastPage(): int
    {
        return $this->paginator->hasMorePages() ? $this->getCurrentPage() + 1 : $this->getCurrentPage();
    }

    /**
     * Get the total.
     */
    public function getTotal(): int
    {
        return 0;
    }

    /**
     * Get the count.
     */
    public function getCount(): int
    {
        return $this->paginator->count();
    }

    /**
     * Get the number per page.
     */
    public function getPerPage(): int
    {
        return $this->paginator->perPage();
    }

    /**
     * Get the url for the given page.
     */
    public function getUrl(int $page): string
    {
        return $this->paginator->url($page);
    }

    /**
     * Get the paginator instance.
     */
    public function getPaginator(): Paginator
    {
        return $this->paginator;
    }
}
