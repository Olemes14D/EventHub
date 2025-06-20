<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Http\Kernel;

class DebugMiddleware extends Command
{
    protected $signature = 'debug:middleware {--alias=role}';
    protected $description = 'Vérifier si un middleware est enregistré';

    public function handle()
    {
        $kernel = app(Kernel::class);

        // Accéder aux middleware via réflection
        $reflection = new \ReflectionClass($kernel);
        $property = $reflection->getProperty('middlewareAliases');
        $property->setAccessible(true);
        $middlewareAliases = $property->getValue($kernel);

        $alias = $this->option('alias');

        $this->info("=== VÉRIFICATION DU MIDDLEWARE '$alias' ===");

        if (isset($middlewareAliases[$alias])) {
            $this->info("✅ Le middleware '$alias' est ENREGISTRÉ !");
            $this->line("📍 Classe: " . $middlewareAliases[$alias]);

            // Vérifier si le fichier existe
            $className = $middlewareAliases[$alias];
            if (class_exists($className)) {
                $this->info("✅ La classe existe et peut être chargée");
            } else {
                $this->error("❌ La classe n'existe pas ou ne peut pas être chargée");
            }
        } else {
            $this->error("❌ Le middleware '$alias' n'est PAS enregistré !");
            $this->warn("Middleware disponibles :");
            foreach ($middlewareAliases as $name => $class) {
                $this->line("  $name => $class");
            }
        }
    }
}
