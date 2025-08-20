<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Space;

class UpdateSpaceAvailabilityCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'spaces:update-availability';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update availability status for all spaces based on active bookings';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔄 Mise à jour de la disponibilité des espaces...');

        $spaces = Space::all();
        $updated = 0;
        $available = 0;
        $unavailable = 0;

        foreach ($spaces as $space) {
            $oldStatus = $space->available;
            $space->updateAvailability();
            $newStatus = $space->fresh()->available;

            if ($oldStatus !== $newStatus) {
                $updated++;
                $statusText = $newStatus ? 'DISPONIBLE' : 'INDISPONIBLE';
                $this->line("   📍 {$space->name} → {$statusText}");
            }

            if ($newStatus) {
                $available++;
            } else {
                $unavailable++;
            }
        }

        $this->info("\n📊 RÉSUMÉ:");
        $this->info("   Total espaces: " . $spaces->count());
        $this->info("   Mis à jour: {$updated}");
        $this->info("   Disponibles: {$available}");
        $this->info("   Indisponibles: {$unavailable}");

        if ($updated > 0) {
            $this->info("\n✅ Mise à jour terminée avec succès !");
        } else {
            $this->info("\n✅ Aucune mise à jour nécessaire.");
        }

        return 0;
    }
}
