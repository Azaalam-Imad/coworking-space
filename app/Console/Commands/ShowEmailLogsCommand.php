<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class ShowEmailLogsCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'email:show-logs {--lines=20}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Show recent email logs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $lines = $this->option('lines');
        $logFile = storage_path('logs/laravel.log');

        if (!file_exists($logFile)) {
            $this->error('Log file not found: ' . $logFile);
            return 1;
        }

        $this->info("📧 Derniers emails dans les logs (dernières {$lines} lignes):");
        $this->info(str_repeat('=', 60));

        // Lire les dernières lignes du fichier de log
        $command = "tail -n {$lines} " . escapeshellarg($logFile);
        $output = shell_exec($command);

        if ($output) {
            // Filtrer seulement les lignes contenant des emails
            $lines = explode("\n", $output);
            $emailLines = [];
            $inEmailBlock = false;

            foreach ($lines as $line) {
                if (strpos($line, 'Message-ID:') !== false || 
                    strpos($line, 'Subject:') !== false ||
                    strpos($line, 'To:') !== false ||
                    strpos($line, 'From:') !== false) {
                    $emailLines[] = $line;
                    $inEmailBlock = true;
                } elseif ($inEmailBlock && (strpos($line, 'Date:') !== false || 
                         strpos($line, 'Content-Type:') !== false)) {
                    $emailLines[] = $line;
                } elseif (strpos($line, 'local.INFO') !== false && strpos($line, 'mail') !== false) {
                    $emailLines[] = $line;
                    $inEmailBlock = false;
                }
            }

            if (empty($emailLines)) {
                $this->warn('Aucun email trouvé dans les logs récents.');
                $this->info('💡 Essayez d\'envoyer un email de test avec: php artisan email:test');
            } else {
                foreach ($emailLines as $line) {
                    if (strpos($line, 'Subject:') !== false) {
                        $this->line('<fg=yellow>' . trim($line) . '</>');
                    } elseif (strpos($line, 'To:') !== false) {
                        $this->line('<fg=green>' . trim($line) . '</>');
                    } elseif (strpos($line, 'From:') !== false) {
                        $this->line('<fg=blue>' . trim($line) . '</>');
                    } else {
                        $this->line(trim($line));
                    }
                }
            }
        } else {
            $this->error('Impossible de lire le fichier de log.');
        }

        $this->info(str_repeat('=', 60));
        $this->info('💡 Pour voir plus de détails: tail -f storage/logs/laravel.log');

        return 0;
    }
}
