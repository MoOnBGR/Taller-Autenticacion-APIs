<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\ApiClient;
use Illuminate\Support\Str;

class CreateApiClient extends Command
{
protected $signature = 'apiclient:create {nombre : Nombre de la aplicación consumidora}';
protected $description = 'Crea un consumidor y muestra su API Key una sola vez';

public function handle(): int
{
    $nombre = $this->argument('nombre');

    if (ApiClient::where('nombre', $nombre)->exists()) {
        $this->error("Ya existe un consumidor llamado '{$nombre}'.");
        return self::FAILURE;
    }

    $key = Str::random(64);
    $client = ApiClient::create([
        'nombre' => $nombre,
        'api_key' => hash('sha256', $key),   // solo se guarda el hash
        'activo' => true,
    ]);

    $this->info("Consumidor creado (id {$client->id}).");
    $this->warn('Guarde esta API Key ahora. No se volverá a mostrar:');
    $this->line($key);

    return self::SUCCESS;
}
}
