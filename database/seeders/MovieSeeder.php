<?php

namespace Database\Seeders;

use App\Models\Genre;
use App\Models\Movie;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        Movie::truncate();

        $sciFi  = Genre::where('name', 'Sci-Fi')->first();
        $action = Genre::where('name', 'Action')->first();
        $crime  = Genre::where('name', 'Crime')->first();

        $movies = [
            ['title' => 'Inception', 'director' => 'Christopher Nolan', 'year' => 2010, 'genre_id' => $sciFi->id, 'is_featured' => true, 'description' => 'A thief who steals corporate secrets through dream-sharing technology.'],
            ['title' => 'Interstellar', 'director' => 'Christopher Nolan', 'year' => 2014, 'genre_id' => $sciFi->id, 'is_featured' => true, 'description' => 'A team travels through a wormhole in space.'],
            ['title' => 'The Matrix', 'director' => 'Lana & Lilly Wachowski', 'year' => 1999, 'genre_id' => $sciFi->id, 'is_featured' => true, 'description' => 'A computer hacker learns the shocking truth.'],
            ['title' => 'Blade Runner', 'director' => 'Ridley Scott', 'year' => 1982, 'genre_id' => $sciFi->id, 'is_featured' => false, 'description' => 'A blade runner must pursue and terminate replicants.'],
            ['title' => 'Avatar', 'director' => 'James Cameron', 'year' => 2009, 'genre_id' => $sciFi->id, 'is_featured' => false, 'description' => 'A paraplegic marine on an alien moon.'],
            
            ['title' => 'The Dark Knight', 'director' => 'Christopher Nolan', 'year' => 2008, 'genre_id' => $action->id, 'is_featured' => true, 'description' => 'Batman faces his greatest challenge yet.'],
            ['title' => 'Avengers', 'director' => 'Joss Whedon', 'year' => 2012, 'genre_id' => $action->id, 'is_featured' => true, 'description' => 'Earth\'s mightiest heroes unite.'],
            ['title' => 'Inferno', 'director' => 'Ron Howard', 'year' => 2016, 'genre_id' => $action->id, 'is_featured' => false, 'description' => 'A symbologist races across Europe.'],
            ['title' => 'Mad Max', 'director' => 'George Miller', 'year' => 2015, 'genre_id' => $action->id, 'is_featured' => true, 'description' => 'A post-apocalyptic action film.'],
            ['title' => 'John Wick', 'director' => 'Chad Stahelski', 'year' => 2014, 'genre_id' => $action->id, 'is_featured' => false, 'description' => 'A retired hitman seeks vengeance.'],
            
            ['title' => 'The Godfather', 'director' => 'Francis Ford Coppola', 'year' => 1972, 'genre_id' => $crime->id, 'is_featured' => true, 'description' => 'The aging patriarch transfers control.'],
            ['title' => 'Pulp Fiction', 'director' => 'Quentin Tarantino', 'year' => 1994, 'genre_id' => $crime->id, 'is_featured' => true, 'description' => 'Lives of two mob hitmen intertwine.'],
            ['title' => 'Seven', 'director' => 'David Fincher', 'year' => 1995, 'genre_id' => $crime->id, 'is_featured' => false, 'description' => 'Two detectives hunt a serial killer.'],
            ['title' => 'The Departed', 'director' => 'Martin Scorsese', 'year' => 2006, 'genre_id' => $crime->id, 'is_featured' => true, 'description' => 'An undercover cop and a mole.'],
            ['title' => 'Fight Club', 'director' => 'David Fincher', 'year' => 1999, 'genre_id' => $crime->id, 'is_featured' => false, 'description' => 'An insomniac office worker forms an underground club.'],
            
            ['title' => 'Forrest Gump', 'director' => 'Robert Zemeckis', 'year' => 1994, 'genre_id' => null, 'is_featured' => false, 'description' => 'The presidencies of Kennedy and Johnson.'],
            ['title' => 'Titanic', 'director' => 'James Cameron', 'year' => 1997, 'genre_id' => null, 'is_featured' => false, 'description' => 'A love story aboard the ill-fated ship.'],
            ['title' => 'The Lion King', 'director' => 'Roger Allers', 'year' => 1994, 'genre_id' => null, 'is_featured' => false, 'description' => 'A young lion prince flees his kingdom.'],
            ['title' => 'Jurassic Park', 'director' => 'Steven Spielberg', 'year' => 1993, 'genre_id' => null, 'is_featured' => false, 'description' => 'A theme park suffers a major power breakdown.'],
            ['title' => 'Back to the Future', 'director' => 'Robert Zemeckis', 'year' => 1985, 'genre_id' => null, 'is_featured' => false, 'description' => 'A teen travels in a time machine.'],
        ];

        foreach ($movies as $movie) {
            if ($movie['genre_id'] !== null) {
                Movie::create($movie);
            }
        }
    }
}
