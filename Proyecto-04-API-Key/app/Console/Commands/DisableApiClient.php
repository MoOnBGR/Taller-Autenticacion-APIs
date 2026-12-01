<?php

namespace App\Console\Commands;

use App\Models\ApiClient;
use Illuminate\Console\Command;

class DisableApiClient extends Command
{
protected $signature = 'apiclient:disable {id} {--enable : Reactivar en lugar de desactivar}';
protected $description = 'Desactiva (o reactiva) una API Key';

public function handle(): int
{
    $client = ApiClient::find($this->argument('id'));

    if (! $client) {
        $this->error('Consumidor no encontrado.');
        return self::FAILURE;
    }

    $client->update(['activo' => $this->option('enable')]);
    $this->info("'{$client->nombre}' ahora está ".($client->activo ? 'ACTIVA' : 'INACTIVA').'.');

    return self::SUCCESS;
}
}
