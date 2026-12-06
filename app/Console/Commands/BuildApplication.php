<?php

namespace App\Console\Commands {

    use Illuminate\Console\Attributes\Description;
    use Illuminate\Console\Attributes\Signature;
    use Illuminate\Support\Facades\Artisan;
    use Symfony\Component\Process\Process;
    use Illuminate\Console\Command;

    #[Signature('app:build')]
    #[Description('Rebuilds the application by running migrations, seeds and clearing all caches')]
    class BuildApplication extends Command
    {
        /**
         * Execute the console command.
         */
        public function handle()
        {
            $production = $this->confirm(
                'Is this a production build?'
            );

            $environment = $production ? 'production' : 'development';
            if (!$this->confirm("This will build the application for a $environment environment and reset all database tables. Do you wish to continue?", 'yes')) {
                $this->components->warn('Operation cancelled.');

                return self::SUCCESS;
            }

            $this->components->info('Refreshing database...');

            if ($this->call('migrate:fresh', ['--seed' => true]) !== self::SUCCESS) {
                $this->components->error('Database refresh failed.');

                return self::FAILURE;
            }

            $this->components->info('Optimizing application...');

            if ($this->call('optimize:all') !== self::SUCCESS) {
                $this->components->error('Application optimization failed.');

                return self::FAILURE;
            }

            if ($production) {
                $this->components->info('Building production assets...');

                $process = new Process(['npm', 'run', 'build'], base_path());

                $process->setTimeout(null);
                $process->run(fn($type, $buffer) => $this->output->write($buffer));

                if (!$process->isSuccessful()) {
                    $this->components->error('Production asset build failed.');

                    return self::FAILURE;
                }
            }

            $this->components->info('Application refreshed successfully!');

            return self::SUCCESS;
        }
    }
}
