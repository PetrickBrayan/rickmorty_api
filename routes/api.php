use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::get('/characters', function () {
    $response = Http::get('https://rickandmortyapi.com/api/character');

    return $response->json();
});