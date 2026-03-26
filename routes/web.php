<?php

declare(strict_types=1);

use App\Enums\BookStatus;
use App\Http\Resources\BookCollection;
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
// Aula 04.10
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

// Aula 04.11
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

// Aula 04.12
Route::get('/update', function () {
    // Object Prop Save
    /*$user = User::query()->where('id', 1)->first();
    $user->name = 'sdfaqwesdfrwesdfw';
    $user->save();
    $user->fresh();
    $user->refresh();*/

    // Se o usuário não existir, ele faz um merge dos dois arrays e cria
    /*$user = User::query()
        ->updateOrCreate([
            'name' => 'test2',
            'email' => 'test@example.com',
        ], [
            'is_admin' => true,
        ]);*/

    $users = User::query()
        ->where('users.is_admin', true)
        ->update([
            'is_admin' => false,
        ]);
    dump($users);
});

// Aula 04.13
Route::get('/delete', function () {
    /*$users = User::query()->where('users.id', '>=', 6)->get();
    foreach ($users as $user) {
        dump($user); // User
        echo "<p>O Usuário: $user->name foi deletado</p>";
        dump($user->delete()); // true quando sucesso e caso contrário null
    }
    dump($users);*/

    /*$users = User::destroy([3, 4]);
    dump($users);*/

    User::query()->truncate();
});

// Aula 04.14
Route::get('/soft-deletes', function () {
    // users -> deleted_at
    // model User -> importar trait
    //    $users = User::query()->where('users.id', '>=', 6)->delete();

    // Para Restaurar
    /* $user = User::withTrashed()->where('users.id', 6)->first();
     dump($user);
     $user->restore();
     $users = User::all();
     dump($users);*/

    $users = User::onlyTrashed()->get();

    foreach ($users as $user) {
        if ($user->id === 7 || $user->id === 8) {
            $user->restore();
        } else {
            $user->forceDelete();
        }
    }

    // Listar os que estão na lixeira
    echo 'Registros na Lixeira: ';
    dump(User::onlyTrashed()->get());
});

// Aula 04.15
Route::get('/scopes', function () {
    echo 'Listagem de Admins que estão disponíveis';
    $admins = User::query()
        ->scopes('IsAdmin')
        ->get();
    dump($admins);

    echo 'Listagem de Clientes que estão disponíveis';
    $clients = User::query()
        ->scopes('IsClient')
        ->get();
    dump($clients);

    echo 'Listagem de Usuários sem Escopos Globais';
    $users = User::query()
        ->withoutGlobalScopes()
        ->get();
    dump($users);

    echo 'Listagem com Escopo Dinamico';
    $users = User::query()
        ->withoutGlobalScopes()
        ->scopes(['Type' => 'user'])
        ->get();
    dump($users);
});

// Aula 04.16
Route::get('/serialization', function () {
    //    $books = Book::all();
    //    $books->makeHidden(['price', 'is_available']);

    $book = Book::query()->find(9);
    $book->setHidden(['price', 'is_available']);
    dump($book->toArray(), $book->toPrettyJson());

    //    dump($books->toArray(), $books->toPrettyJson());
});
Route::get('/serialization-2', function () {
    $books = Book::all();
    dump($books->toArray(), $books->toPrettyJson());
});

// Aula 04.17
Route::get('/accessors-and-mutators', function () {
    $user = User::query()->first();

    echo "O cpf do Usuário é: $user->cpf";

    $user->cpf = '222.333.444-56';
    $user->save();
    dump($user);
});

// Aula 04.18
Route::get('api-resources', function () {
    $books = Book::query()->limit(10)->with('authorRelationship')->get();
    //    dump($books);
    //    $book = Book::query()->find(1);
    //    dump($book);

    // Retorno trabalhando com coleção em uma resource normal (tem menos opções de manipulação)
    //    return BookResource::collection($books);

    // Return de um registro só passando um API Resource normal.
    /*return (new BookResource($books))
        ->response()
        ->setStatusCode(200);*/

    // Return de uma collection em uma API Resource de collection
    return (new BookCollection($books))
        ->response()
        ->setStatusCode(200);
});

// Aula 04.19
Route::get('/paginate', function () {
    $books = Book::query()->where('id', '>=', 1)
        ->paginate(5); // Default é 15

    /*return (new BookCollection($books))
        ->response()
        ->setStatusCode(200);*/
    return view('books.list-books', ['books' => $books]);
});
