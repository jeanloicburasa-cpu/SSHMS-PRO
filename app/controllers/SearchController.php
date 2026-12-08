<?php

class SearchController extends Controller
{
    private $searchModel;

    public function __construct()
    {
        AuthMiddleware::check();

        $this->searchModel = new Search();
    }


    /*
     * =========================
     * FULL SEARCH PAGE
     * =========================
     */

    public function index()
    {
        $query = trim($_GET['q'] ?? '');

        $isAdmin =
            isset($_SESSION['user']['role']) &&
            $_SESSION['user']['role'] === 'Admin';


        $results = [];


        if ($query !== '') {

            $results =
                $this->searchModel->search(
                    $query,
                    $isAdmin
                );

        }


        $this->view(
            'search/index',
            [
                'page_title' => 'Search',
                'query' => $query,
                'results' => $results
            ]
        );
    }


    /*
     * =========================
     * LIVE SEARCH SUGGESTIONS
     * =========================
     */

    public function suggestions()
    {
        header('Content-Type: application/json; charset=utf-8');


        $query =
            trim($_GET['q'] ?? '');


        /*
         * Don't search for very short
         * queries.
         */

        if (strlen($query) < 2) {

            echo json_encode([
                'success' => true,
                'results' => []
            ]);

            exit;

        }


        /*
         * Check administrator role.
         */

        $isAdmin =
            isset($_SESSION['user']['role']) &&
            $_SESSION['user']['role'] === 'Admin';


        /*
         * Search database.
         */

        $results =
            $this->searchModel->search(
                $query,
                $isAdmin
            );


        /*
         * Limit live dropdown results.
         */

        $results =
            array_slice(
                $results,
                0,
                8
            );


        echo json_encode([
            'success' => true,
            'results' => $results
        ]);

        exit;
    }
}