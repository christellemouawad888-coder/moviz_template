<?php
function getMovies() {
    $movies = [
        ["title" => "Inception", "summary" => "Un voyage dans les rêves.", "release_date" => "2010"],
        ["title" => "Interstellar", "summary" => "Un voyage dans l'espace.", "release_date" => "2014"],
        ["title" => "Titanic", "summary" => "Une histoire d'amour sur un bateau.", "release_date" => "1997"]
    ];
    return $movies;
}
function getMovieByIndex($index) {
    $movies = getMovies();
    return $movies[$index];
}
?>