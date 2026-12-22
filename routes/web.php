use App\Http\Controllers\FormationController;

Route::get('/formations', [FormationController::class, 'index']);

Route::post('/formations', [FormationController::class, 'store']);

Route::put('/formations/{id}', [FormationController::class, 'update']);

Route::delete('/formations/{id}', [FormationController::class, 'destroy']);

Route::get('/rechercher', [FormationController::class, 'search']);