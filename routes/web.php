<?php

declare(strict_types=1);

use App\Enums\BookStatus;
use App\Models\Book;
use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/test', function () {
    // Aula 04.1
    /*$post = new Post;
    $post->title = 'Hello World';
    $post->headline = 'teste';
    $post->save();
    dump($post);*/

    // Aula 04.3
    /*$user = new User;
    $user->name = 'teste2';
    $user->email = 'adsf2@gmail.com';
    $user->password = '1234';
    $user->save();
    dump($user);*/

    /*$users = User::all()->pluck(['email']);
    dump($users);

    $users = User::all(['email']);
    dump($users);*/

    /*foreach ($users as $user) {
        dump($user->email);
    }*/

    // Aula 04.4
    /*$post = new Post;
    $post->title = 'Hello World';
    $post->headline = 'teste';
    $post->save();
    dump($post);*/

    $post = Post::where('id', '019d213d-ffca-7008-829b-a7c13c2e87ce')->first();
    $post->update([
        'headline' => 'uma nova Headline',
    ]);
});
// Aula 04.5
Route::get('/casting', function () {
    $book = Book::query()->first();
    $bookInArray = $book->toArray();
    $bookInJson = $book->toPrettyJson();
    dump($book, $bookInArray, $bookInJson, $book->status, BookStatus::tryFrom((int) json_encode($book->status))->name);

    echo "O Código do Livro é $book->code";
});
// Aula 04.6
Route::get('/attributes', function () {
    /*$book = new Book;
    $book->code = '000321';
    $book->save();*/
    $book = new Book;
    $book->code = 999;
    dump($book);
});
// Aula 04.7
Route::get('/read', function () {
    // Collection
    /*$books = Book::all();
    dump($books);

    if ($books->count()) {
        foreach ($books as $book) {
            //        dump($book);
            echo "O Código do livro é $book->code ";
        }
    } else {
        echo 'Não Há Livros';
    }*/

    // Collection
    /*$books = Book::query()
        ->where('price', '>=', 13990)
        ->where('id', 4)
        ->get();
    dump($books);*/

    // Book
    /*$book = Book::query()->find(10);

    dump($book);

    if ($book) {
        echo "<p>O Código do Livro é $book->code</p>";
    } else {
        echo '<p>O Livro não foi encontrado!</p>';
    }*/

    // Book
    //    $book = Book::query()->findOrFail(10);

    // Book
    /*$book = Book::query()->findOrNew(10);
    $book->code = 999;*/

    // Collection
    //    $books = Book::query()->findMany([3, 4]);

    // Book
    /*$book = Book::query()->where('id', '>', 0)
        ->first();
    dump($book);*/

    // Book
    /*$book = Book::query()->where('id', '>', 1000)
        ->firstOrFail();
    dump($book);*/

    // Book
    /*$book = Book::query()->where('id', '>', 1000)
        ->firstOrNew();
    dump($book);*/

    // Book
    //    $book = Book::query()->firstOrCreate(['code' => 1234]);

    // Book
    $book = Book::query()->firstWhere(['id' => 3]);
    dump($book);
});
// Aula 04.8
Route::get('aggregates', function () {
    // SELECT * FROM books WHERE type = 1 AND price > 100
    /*$books = Book::query()
        ->where('type', '1')
        ->where('price', '>', '100')
        ->get();*/

    // SELECT * FROM books WHERE type = 1 OR price > 100
    /*$books = Book::query()
        ->where('type', '1')
        ->orWhere('price', '>', '100')
        ->whereIn('type', [1, 2]) // WHERE type IN (1, 2)
        ->get();*/

    // COUNT - SUM - MIN - MAX - AVG
    //    $books = Book::all();
    //    dump($books, $books->count()); // Isso é o PHP que conta

    $booksCount = Book::query()->where('id', '>', 1)->count(); // Isso o DB conta, mais performático
    $booksSum = Book::query()->where('id', '>', 1)->sum('price');
    $booksMax = Book::query()->where('id', '>', 1)->max('price');
    $booksMin = Book::query()->where('id', '>', 1)->min('price');
    $booksAvg = Book::query()->where('id', '>', 1)->avg('price');
    dump($booksCount, $booksSum, $booksMax, $booksMin, $booksAvg);
});

// Aula 04.9
Route::get('/no-chunk', function () {
    /*ini_set('max_execution_time', 5);
    for ($i = 0; $i < 100000000; $i++) {
        // asdf
        echo 'teste quebrar';
    }
    dump('test');*/
    $books = Book::query()
        ->where('books.id', '>=', 1)
        ->get();

    foreach ($books as $book) {
        dump($book);
    }
});
Route::get('/chunk', function () {
    Book::query()
        ->where('id', '>=', 1)
        ->chunk(20, function ($books) {
            foreach ($books as $book) {
                dump($book);
            }
        });
});
// Aula 4.10
Route::get('/create', function () {
    // Object Prop Save
    /*$book = new Book;
    $book->code = 1000;
    $book->published_at = date('d/m/y');
    $book->status = 3;
    $book->price = 100;
    $book->is_available = true;
    $book->save();
    dump($book);*/

    $bookData = [
        'code' => 654,
        'published_at' => date('d/m/y'),
        'status' => BookStatus::DRAFT,
        'price' => 200,
        'is_available' => true,
    ];
    $book = Book::query()->create($bookData);
    dump($book);
});

// Aula 4.11
Route::get('/register', function () {
    return view('add-user');
});
Route::post('/register', function (Request $request) {
    $validate = $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'email', 'unique:users,email'],
        'password' => ['required', 'string', 'max:255'],
    ]);
    $user = User::query()->create($validate);
    dump($user);
})->name('user.store');
