<?php

namespace App\Console\Commands {

    use Illuminate\Console\Attributes\Description;
    use Illuminate\Console\Attributes\Signature;
    use Illuminate\Support\Facades\Artisan;
    use Illuminate\Support\Facades\Process;
    use Illuminate\Support\Facades\File;
    use Illuminate\Console\Command;

    #[Signature('app:install')]
    #[Description('Install and initialize the application.')]
    class InstallApplication extends Command
    {
        /**
         * Execute the console command.
         */
        public function handle()
        {
            // copy the environment file.
            $this->components->task('Copying the environment file', function () {
                return File::copy(base_path('.env.example'), base_path('.env'));
            });

            if (!File::exists(base_path('.env'))) {
                return self::FAILURE;
            }

            // generate application key.
            $this->components->task('Generating application key', function () {
                return Process::path(base_path())->run('php artisan key:generate')->successful();
            });

            // create storage symbolic link.
            $this->components->task('Creating storage link', function () {
                return Process::path(base_path())->run('php artisan storage:link')->successful();
            });

            // migrate the database.
            $this->components->task('Running the migrations', function () {
                Artisan::call('migrate:fresh');

                return Artisan::output();
            });

            // seed the database.
            $this->components->task('Seeding the database', function () {
                Artisan::call('db:seed');

                return Artisan::output();
            });

            return self::SUCCESS;
        }
    }
}
